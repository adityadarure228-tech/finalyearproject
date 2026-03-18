<?php
require_once __DIR__ . '/includes/data.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $authUser = authenticate($email, $password, 'user');
    if ($authUser) {
        login_user($authUser);
        flash('success', 'Welcome back!');
        redirect('/user.php');
    }

    flash('error', 'Invalid user credentials.');
}

$pageTitle = 'Login';
require_once __DIR__ . '/includes/header.php';
?>
<section class="auth-shell glass-panel">
    <div>
        <span class="eyebrow">User login</span>
        <h1>Sign in to rate movies and manage bookings.</h1>
        <p>Use the demo account from the SQL seed or create your own account below.</p>
    </div>
    <form method="post" class="auth-form">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        <button class="btn btn-primary" type="submit">Login</button>
        <p class="helper-text">Need an account? <a href="/register.php">Register here</a>.</p>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
