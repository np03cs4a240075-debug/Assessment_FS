<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';

if ($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE username=?"
    );
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['username'];
            header("Location: home.php");
            exit;
        }
    }

    $error = "Invalid username or password";
}
?>

<div class="container">
    <form method="post" class="auth-form">

        <h2 class="page-title">Admin Login</h2>

        <?php if (!empty($error)): ?>
            <p style="color:red"><?= $error ?></p>
        <?php endif; ?>

        <?php
        if (isset($_GET['signup']) && $_GET['signup'] == 'success') {
            echo "<p style='color:green; text-align:center;'>Admin created successfully. Please login.</p>";
        }
        ?>

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button>Login</button>

        <p style="text-align:center;margin-top:15px;">
            First time? <a href="signup.php">Create Admin</a>
        </p>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
