<?php
require_once __DIR__ . '/../includes/data.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $authUser = authenticate($email, $password, 'admin');
    if ($authUser) {
        login_user($authUser);
        flash('success', 'Admin session started.');
        redirect('/admin/index.php');
    }

    flash('error', 'Invalid admin credentials.');
}

$pageTitle = 'Admin Login';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="auth-shell glass-panel">
    <div>
        <span class="eyebrow">Admin login</span>
        <h1>Manage movies, users, reviews, and bookings.</h1>
        <p>This protected portal gives admins a clean dashboard for the recommendation website backend.</p>
    </div>
    <form method="post" class="auth-form">
        <label for="email">Admin email</label>
        <input type="email" id="email" name="email" required>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        <button class="btn btn-primary" type="submit">Admin Login</button>
    </form>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
