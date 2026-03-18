<?php
require_once __DIR__ . '/../includes/data.php';
require_admin();

$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../includes/header.php';
$stats = fetch_admin_stats();
$recentBookings = fetch_recent_bookings();
$users = fetch_users();
$movies = fetch_movies();
?>
<section class="section-header compact">
    <div>
        <span class="eyebrow">Admin home</span>
        <h1>Command center for the movie recommendation platform.</h1>
    </div>
</section>
<section class="stat-grid">
    <article class="glass-panel stat-card"><strong><?= $stats['movies'] ?></strong><span>Movies</span></article>
    <article class="glass-panel stat-card"><strong><?= $stats['users'] ?></strong><span>Users</span></article>
    <article class="glass-panel stat-card"><strong><?= $stats['bookings'] ?></strong><span>Bookings</span></article>
    <article class="glass-panel stat-card"><strong><?= $stats['ratings'] ?></strong><span>Ratings</span></article>
</section>

<section class="dashboard-grid admin-grid">
    <article class="glass-panel">
        <div class="section-header compact">
            <div>
                <span class="eyebrow">Movie catalog</span>
                <h2>Featured inventory</h2>
            </div>
        </div>
        <?php foreach (array_slice($movies, 0, 6) as $movie): ?>
            <article class="list-card">
                <div>
                    <strong><?= htmlspecialchars($movie['title']) ?></strong>
                    <p><?= htmlspecialchars($movie['category']) ?> • <?= (int) $movie['release_year'] ?></p>
                </div>
                <span>⭐ <?= number_format((float) $movie['average_rating'], 1) ?></span>
            </article>
        <?php endforeach; ?>
    </article>

    <article class="glass-panel">
        <div class="section-header compact">
            <div>
                <span class="eyebrow">Recent bookings</span>
                <h2>Live reservations</h2>
            </div>
        </div>
        <?php foreach ($recentBookings as $booking): ?>
            <article class="list-card vertical">
                <strong><?= htmlspecialchars($booking['name']) ?></strong>
                <span><?= htmlspecialchars($booking['title']) ?></span>
                <p><?= date('M d, Y H:i', strtotime($booking['booking_date'])) ?> • <?= htmlspecialchars($booking['seat_label']) ?> • $<?= number_format((float) $booking['total_price'], 2) ?></p>
            </article>
        <?php endforeach; ?>
    </article>
</section>

<section class="glass-panel">
    <div class="section-header compact">
        <div>
            <span class="eyebrow">Registered accounts</span>
            <h2>User and admin logins</h2>
        </div>
    </div>
    <div class="table-shell">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Created</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['role']) ?></td>
                        <td><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
