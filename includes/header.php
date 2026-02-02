<?php
require_once __DIR__ . '/../config/db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Blogging</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header class="site-header">
    <h2 class="site-title">My Blogging</h2>

    <nav class="site-nav">
        <div class="nav-links">
            <a href="index.php">Home</a>

            <?php if(isset($_SESSION['user'])): ?>
                
                <a href="add_post.php">Add Post</a>
                <a href="search.php">Search</a>
                
                <!-- Logout with popup -->
                <a href="logout.php" 
                   onclick="return confirm('Are you sure you want to logout?')">
                   Logout
                </a>

            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="signup.php">Signup</a>
            <?php endif; ?>
        </div>
    </nav>
</header>