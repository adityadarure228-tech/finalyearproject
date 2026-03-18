<?php

require_once __DIR__ . '/auth.php';

function fetch_movies(?string $category = null, ?string $sort = null, ?string $search = null): array
{
    if (!db_ready()) {
        return [];
    }

    $sql = "SELECT m.*, COALESCE(AVG(r.rating), 0) AS average_rating, COUNT(r.id) AS ratings_count
            FROM movies m
            LEFT JOIN ratings r ON r.movie_id = m.id
            WHERE 1=1";
    $params = [];

    if ($category) {
        $sql .= ' AND m.category = :category';
        $params['category'] = $category;
    }

    if ($search) {
        $sql .= ' AND (m.title LIKE :search OR m.description LIKE :search OR m.tagline LIKE :search)';
        $params['search'] = '%' . $search . '%';
    }

    $sql .= ' GROUP BY m.id';

    switch ($sort) {
        case 'new':
            $sql .= ' ORDER BY m.release_year DESC';
            break;
        case 'top':
            $sql .= ' ORDER BY average_rating DESC, m.release_year DESC';
            break;
        default:
            $sql .= ' ORDER BY m.is_featured DESC, m.release_year DESC';
            break;
    }

    $statement = db()->prepare($sql);
    $statement->execute($params);

    return $statement->fetchAll();
}

function fetch_featured_movies(): array
{
    return array_slice(fetch_movies(), 0, 6);
}

function fetch_movie(int $movieId): ?array
{
    if (!db_ready()) {
        return null;
    }

    $statement = db()->prepare(
        "SELECT m.*, COALESCE(AVG(r.rating), 0) AS average_rating, COUNT(r.id) AS ratings_count
         FROM movies m
         LEFT JOIN ratings r ON r.movie_id = m.id
         WHERE m.id = :id
         GROUP BY m.id"
    );
    $statement->execute(['id' => $movieId]);
    $movie = $statement->fetch();

    return $movie ?: null;
}

function fetch_movie_reviews(int $movieId): array
{
    if (!db_ready()) {
        return [];
    }

    $statement = db()->prepare(
        'SELECT r.rating, r.review, r.created_at, u.name FROM ratings r JOIN users u ON u.id = r.user_id WHERE movie_id = :movie_id ORDER BY r.created_at DESC'
    );
    $statement->execute(['movie_id' => $movieId]);

    return $statement->fetchAll();
}

function fetch_recommendations(?int $userId = null): array
{
    if (!db_ready()) {
        return [];
    }

    if ($userId) {
        $statement = db()->prepare(
            "SELECT m.*, COALESCE(AVG(r2.rating), 0) AS average_rating
             FROM movies m
             LEFT JOIN ratings r2 ON r2.movie_id = m.id
             WHERE m.category IN (
                 SELECT m2.category
                 FROM ratings r
                 JOIN movies m2 ON m2.id = r.movie_id
                 WHERE r.user_id = :user_id
                 GROUP BY m2.category
                 ORDER BY AVG(r.rating) DESC
                 LIMIT 2
             )
             GROUP BY m.id
             ORDER BY average_rating DESC, m.is_featured DESC
             LIMIT 4"
        );
        $statement->execute(['user_id' => $userId]);
        $recommendations = $statement->fetchAll();
        if ($recommendations) {
            return $recommendations;
        }
    }

    return array_slice(fetch_movies(null, 'top'), 0, 4);
}

function user_rating_for_movie(int $userId, int $movieId): ?array
{
    if (!db_ready()) {
        return null;
    }

    $statement = db()->prepare('SELECT * FROM ratings WHERE user_id = :user_id AND movie_id = :movie_id LIMIT 1');
    $statement->execute(['user_id' => $userId, 'movie_id' => $movieId]);
    $rating = $statement->fetch();

    return $rating ?: null;
}

function upsert_rating(int $userId, int $movieId, int $rating, string $review): void
{
    $existing = user_rating_for_movie($userId, $movieId);

    if ($existing) {
        $statement = db()->prepare('UPDATE ratings SET rating = :rating, review = :review, created_at = NOW() WHERE id = :id');
        $statement->execute(['rating' => $rating, 'review' => $review, 'id' => $existing['id']]);
        return;
    }

    $statement = db()->prepare('INSERT INTO ratings (user_id, movie_id, rating, review) VALUES (:user_id, :movie_id, :rating, :review)');
    $statement->execute([
        'user_id' => $userId,
        'movie_id' => $movieId,
        'rating' => $rating,
        'review' => $review,
    ]);
}

function create_booking(int $userId, int $movieId, string $bookingDate, string $seatLabel, int $tickets): void
{
    $statement = db()->prepare(
        'INSERT INTO bookings (user_id, movie_id, booking_date, seat_label, tickets, total_price) VALUES (:user_id, :movie_id, :booking_date, :seat_label, :tickets, :total_price)'
    );
    $statement->execute([
        'user_id' => $userId,
        'movie_id' => $movieId,
        'booking_date' => $bookingDate,
        'seat_label' => $seatLabel,
        'tickets' => $tickets,
        'total_price' => $tickets * 14.5,
    ]);
}

function register_user(string $name, string $email, string $password, string $role = 'user'): bool
{
    if (!db_ready()) {
        return false;
    }

    $statement = db()->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
    $statement->execute(['email' => $email]);
    if ($statement->fetch()) {
        return false;
    }

    $insert = db()->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (:name, :email, :password_hash, :role)');
    return $insert->execute([
        'name' => $name,
        'email' => $email,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'role' => $role,
    ]);
}

function authenticate(string $email, string $password, ?string $requiredRole = null): ?array
{
    if (!db_ready()) {
        return null;
    }

    $statement = db()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $statement->execute(['email' => $email]);
    $user = $statement->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        return null;
    }

    if ($requiredRole && $user['role'] !== $requiredRole) {
        return null;
    }

    return $user;
}

function fetch_user_dashboard(int $userId): array
{
    if (!db_ready()) {
        return ['bookings' => [], 'ratings' => []];
    }

    $bookings = db()->prepare(
        'SELECT b.*, m.title, m.poster_url FROM bookings b JOIN movies m ON m.id = b.movie_id WHERE b.user_id = :user_id ORDER BY b.booking_date DESC'
    );
    $bookings->execute(['user_id' => $userId]);

    $ratings = db()->prepare(
        'SELECT r.*, m.title FROM ratings r JOIN movies m ON m.id = r.movie_id WHERE r.user_id = :user_id ORDER BY r.created_at DESC'
    );
    $ratings->execute(['user_id' => $userId]);

    return [
        'bookings' => $bookings->fetchAll(),
        'ratings' => $ratings->fetchAll(),
    ];
}

function fetch_admin_stats(): array
{
    if (!db_ready()) {
        return ['movies' => 0, 'users' => 0, 'bookings' => 0, 'ratings' => 0];
    }

    return [
        'movies' => (int) db()->query('SELECT COUNT(*) FROM movies')->fetchColumn(),
        'users' => (int) db()->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn(),
        'bookings' => (int) db()->query('SELECT COUNT(*) FROM bookings')->fetchColumn(),
        'ratings' => (int) db()->query('SELECT COUNT(*) FROM ratings')->fetchColumn(),
    ];
}

function fetch_recent_bookings(): array
{
    if (!db_ready()) {
        return [];
    }

    return db()->query(
        'SELECT b.*, u.name, m.title FROM bookings b JOIN users u ON u.id = b.user_id JOIN movies m ON m.id = b.movie_id ORDER BY b.created_at DESC LIMIT 8'
    )->fetchAll();
}

function fetch_users(): array
{
    if (!db_ready()) {
        return [];
    }

    return db()->query('SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC')->fetchAll();
}
