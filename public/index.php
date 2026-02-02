<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (isset($_SESSION['user'])) {
    header("Location: home.php");
    exit;
}
require_once __DIR__ . '/../includes/header.php';
?>

<div class="landing">
    <h1>Welcome to My Blogging Post</h1>
    <p>Please login or signup to continue</p>

    <div class="landing-links">
        <a href="login.php" class="btn">Login</a>
        <a href="signup.php" class="btn outline">Signup</a>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
