<?php
require_once __DIR__ . '/includes/data.php';
require_login();

$movieId = (int) ($_GET['id'] ?? $_POST['movie_id'] ?? 0);
$movie = fetch_movie($movieId);
if (!$movie) {
    flash('error', 'Please choose a valid movie before booking.');
    redirect('/movies.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookingDate = $_POST['booking_date'] ?? '';
    $seatLabel = trim($_POST['seat_label'] ?? '');
    $tickets = max(1, min(8, (int) ($_POST['tickets'] ?? 1)));

    if ($bookingDate && $seatLabel) {
        create_booking((int) current_user()['id'], $movieId, $bookingDate, $seatLabel, $tickets);
        flash('success', 'Booking confirmed! See your reservation in the user hub.');
        redirect('/user.php');
    }

    flash('error', 'Please complete all booking fields.');
}

$pageTitle = 'Book ' . $movie['title'];
require_once __DIR__ . '/includes/header.php';
?>
<section class="split-panel glass-panel">
    <div>
        <span class="eyebrow">Movie booking system</span>
        <h1>Reserve seats for <?= htmlspecialchars($movie['title']) ?></h1>
        <p>Pick your date, seat lane, and number of tickets. Every booking is recorded in MySQL for both users and admins to review.</p>
        <div class="metric-row compact-metrics">
            <div class="metric-box"><strong>$14.50</strong><span>Per ticket</span></div>
            <div class="metric-box"><strong><?= htmlspecialchars($movie['duration']) ?></strong><span>Runtime</span></div>
        </div>
    </div>
    <form method="post" class="booking-form">
        <input type="hidden" name="movie_id" value="<?= (int) $movie['id'] ?>">
        <label for="booking_date">Show date</label>
        <input type="datetime-local" id="booking_date" name="booking_date" min="<?= date('Y-m-d\TH:i') ?>" required>
        <label for="seat_label">Seat lane</label>
        <input type="text" id="seat_label" name="seat_label" placeholder="Example: C12" required>
        <label for="tickets">Tickets</label>
        <input type="number" id="tickets" name="tickets" value="2" min="1" max="8" required>
        <button class="btn btn-primary" type="submit">Confirm Booking</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
