<?php
require_once __DIR__ . '/includes/data.php';

$movieId = (int) ($_GET['id'] ?? 0);
$movie = fetch_movie($movieId);

if (!$movie) {
    flash('error', 'Movie not found.');
    redirect('/movies.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rating'])) {
    require_login();
    $rating = max(1, min(5, (int) $_POST['rating']));
    $review = trim($_POST['review'] ?? '');
    upsert_rating((int) current_user()['id'], $movieId, $rating, $review);
    flash('success', 'Thanks! Your rating has been saved.');
    redirect('/movie.php?id=' . $movieId);
}

$pageTitle = $movie['title'];
require_once __DIR__ . '/includes/header.php';

$reviews = fetch_movie_reviews($movieId);
$userRating = $user ? user_rating_for_movie((int) $user['id'], $movieId) : null;
?>
<section class="movie-detail glass-panel">
    <div class="movie-detail-poster-wrap">
        <img class="movie-detail-poster" src="<?= htmlspecialchars($movie['poster_url']) ?>" alt="<?= htmlspecialchars($movie['title']) ?> poster">
    </div>
    <div class="movie-detail-content">
        <span class="eyebrow"><?= htmlspecialchars($movie['category']) ?> • <?= (int) $movie['release_year'] ?></span>
        <h1><?= htmlspecialchars($movie['title']) ?></h1>
        <p class="lead"><?= htmlspecialchars($movie['description']) ?></p>
        <div class="metric-row">
            <div class="metric-box"><strong><?= number_format((float) $movie['average_rating'], 1) ?></strong><span>Average rating</span></div>
            <div class="metric-box"><strong><?= (int) $movie['ratings_count'] ?></strong><span>Audience reviews</span></div>
            <div class="metric-box"><strong><?= htmlspecialchars($movie['duration']) ?></strong><span>Runtime</span></div>
        </div>
        <div class="hero-actions">
            <a class="btn btn-primary" href="/booking.php?id=<?= (int) $movie['id'] ?>">Book Tickets</a>
            <a class="btn btn-secondary" href="<?= htmlspecialchars($movie['trailer_url']) ?>" target="_blank" rel="noopener">Open Trailer</a>
        </div>
    </div>
</section>

<section class="trailer-panel glass-panel">
    <div class="section-header compact">
        <div>
            <span class="eyebrow">Opening clip</span>
            <h2>Auto-playing preview capped to the first 10 minutes.</h2>
        </div>
    </div>
    <div class="video-shell" data-clip-container>
        <iframe
            data-clip-frame
            src="<?= htmlspecialchars($movie['trailer_url']) ?>"
            title="<?= htmlspecialchars($movie['title']) ?> opening clip"
            allow="autoplay; encrypted-media; picture-in-picture"
            allowfullscreen></iframe>
    </div>
    <p class="helper-text">The page starts the preview automatically and fades it out after 10 minutes to keep the experience lightweight.</p>
</section>

<section class="detail-grid">
    <article class="glass-panel">
        <div class="section-header compact">
            <div>
                <span class="eyebrow">Rate this movie</span>
                <h2>Share your review</h2>
            </div>
        </div>
        <?php if ($user && $user['role'] === 'user'): ?>
            <form method="post" class="review-form">
                <label for="rating">Rating</label>
                <select name="rating" id="rating">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <option value="<?= $i ?>" <?= (int) ($userRating['rating'] ?? 0) === $i ? 'selected' : '' ?>><?= $i ?> star<?= $i > 1 ? 's' : '' ?></option>
                    <?php endfor; ?>
                </select>
                <label for="review">Review</label>
                <textarea name="review" id="review" rows="5" placeholder="Tell other viewers what stood out..."><?= htmlspecialchars($userRating['review'] ?? '') ?></textarea>
                <button class="btn btn-primary" type="submit">Save Rating</button>
            </form>
        <?php else: ?>
            <p class="helper-text">Please <a href="/login.php">log in</a> with a user account to submit ratings and reviews.</p>
        <?php endif; ?>
    </article>
    <article class="glass-panel">
        <div class="section-header compact">
            <div>
                <span class="eyebrow">Audience reactions</span>
                <h2>Latest reviews</h2>
            </div>
        </div>
        <div class="review-list">
            <?php if (!$reviews): ?>
                <p class="helper-text">No reviews yet. Be the first to rate this title.</p>
            <?php endif; ?>
            <?php foreach ($reviews as $review): ?>
                <article class="review-card">
                    <div class="review-header">
                        <strong><?= htmlspecialchars($review['name']) ?></strong>
                        <span>⭐ <?= (int) $review['rating'] ?>/5</span>
                    </div>
                    <p><?= htmlspecialchars($review['review']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </article>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
