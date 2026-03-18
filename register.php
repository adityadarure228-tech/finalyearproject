<?php
require_once __DIR__ . '/includes/data.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($password !== $confirmPassword) {
        flash('error', 'Passwords do not match.');
    } elseif (register_user($name, $email, $password)) {
        flash('success', 'Registration complete. Please log in.');
        redirect('/login.php');
    } else {
        flash('error', 'Unable to register. That email may already exist or the database is unavailable.');
    }
}

$pageTitle = 'Register';
require_once __DIR__ . '/includes/header.php';
?>
<section class="auth-shell glass-panel">
    <div>
        <span class="eyebrow">Create account</span>
        <h1>Join the community and unlock personalized movie picks.</h1>
        <p>Register as a viewer to book seats, save ratings, and get recommendations based on your favorite categories.</p>
    </div>
    <form method="post" class="auth-form">
        <label for="name">Full name</label>
        <input type="text" id="name" name="name" required>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" minlength="6" required>
        <label for="confirm_password">Confirm password</label>
        <input type="password" id="confirm_password" name="confirm_password" minlength="6" required>
        <button class="btn btn-primary" type="submit">Register</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
