<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_POST) {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO users(username, password) VALUES (?, ?)"
    );

    if ($stmt && $stmt->bind_param("ss", $username, $password) && $stmt->execute()) {
        // Auto redirect to login page with flash message
        header("Location: login.php?signup=success");
        exit;
    } else {
        $error = "Username already exists!";
    }
}
?>

<div class="container">
    <form method="post" class="auth-form">

        <h2 class="page-title" style="text-align:center;margin-bottom:20px;">Create Admin</h2>

        <?php if (!empty($error)): ?>
            <p style="color:red; text-align:center;"><?= $error ?></p>
        <?php endif; ?>

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Create Admin</button>

        <p style="text-align:center;margin-top:15px;">
            Already have admin? <a href="login.php">Login here</a>
        </p>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
