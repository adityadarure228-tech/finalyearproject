<?php
require_once __DIR__ . '/includes/data.php';
require_login();

$pageTitle = 'User Hub';
require_once __DIR__ . '/includes/header.php';
$dashboard = fetch_user_dashboard((int) current_user()['id']);
$recommendations = fetch_recommendations((int) current_user()['id']);
?>
<section class="section-header compact">
    <div>
        <span class="eyebrow">User home</span>
        <h1>Your ratings, reservations, and fresh recommendations.</h1>
    </div>
</section>

<section class="dashboard-grid">
    <article class="glass-panel">
        <div class="section-header compact">
            <div>
                <span class="eyebrow">Upcoming bookings</span>
                <h2>Reserved seats</h2>
            </div>
        </div>
        <?php if (!$dashboard['bookings']): ?>
            <p class="helper-text">No bookings yet. Head to the movies page and reserve a showtime.</p>
        <?php endif; ?>
        <?php foreach ($dashboard['bookings'] as $booking): ?>
            <article class="list-card">
                <div>
                    <strong><?= htmlspecialchars($booking['title']) ?></strong>
                    <p><?= date('M d, Y H:i', strtotime($booking['booking_date'])) ?> • Seat <?= htmlspecialchars($booking['seat_label']) ?></p>
                </div>
                <span>$<?= number_format((float) $booking['total_price'], 2) ?></span>
            </article>
        <?php endforeach; ?>
    </article>

    <article class="glass-panel">
        <div class="section-header compact">
            <div>
                <span class="eyebrow">Your ratings</span>
                <h2>Recent reviews</h2>
            </div>
        </div>
        <?php if (!$dashboard['ratings']): ?>
            <p class="helper-text">No ratings yet. Open a movie to leave your first review.</p>
        <?php endif; ?>
        <?php foreach ($dashboard['ratings'] as $rating): ?>
            <article class="list-card vertical">
                <strong><?= htmlspecialchars($rating['title']) ?></strong>
                <span>⭐ <?= (int) $rating['rating'] ?>/5</span>
                <p><?= htmlspecialchars($rating['review']) ?></p>
            </article>
        <?php endforeach; ?>
    </article>
</section>

<section class="section-header compact">
    <div>
        <span class="eyebrow">Recommended for you</span>
        <h2>Based on your favorite genres</h2>
    </div>
</section>
<section class="movie-grid">
    <?php foreach ($recommendations as $movie): ?>
        <?php include __DIR__ . '/includes/movie-card.php'; ?>
    <?php endforeach; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
