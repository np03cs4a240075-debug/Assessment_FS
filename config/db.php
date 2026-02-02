<?php
/* ===============================
   Error Handling (Enable for Debugging)
   =============================== */
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Custom error handler to catch all errors
set_error_handler(function($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

// Exception handler for uncaught exceptions
set_exception_handler(function($e) {
    echo "<div style='background:#ffdddd;border:2px solid red;padding:20px;margin:20px;font-family:monospace;'>";
    echo "<h2 style='color:red;'>⚠️ Error Caught</h2>";
    echo "<p><strong>Message:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>File:</strong> " . htmlspecialchars($e->getFile()) . "</p>";
    echo "<p><strong>Line:</strong> " . $e->getLine() . "</p>";
    echo "<h3>Stack Trace:</h3>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    echo "</div>";
    exit;
});

/* ===============================
   Database Configuration
   =============================== */

$host = "localhost";
$user = "root";
$pass = "";
$db   = "blog_cms";

/* ===============================
   Create Connection (MySQLi)
   =============================== */

$conn = new mysqli($host, $user, $pass, $db);

/* ===============================
   Check Connection
   =============================== */
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

/* ===============================
   Auto-Create Tables If Not Exist
   =============================== */

// Check if users table exists, if not create all tables
$tableCheck = $conn->query("SHOW TABLES LIKE 'users'");
if ($tableCheck->num_rows == 0) {
    
    // Create users table
    $conn->query("
        CREATE TABLE IF NOT EXISTS `users` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `username` varchar(50) DEFAULT NULL,
            `password` varchar(255) NOT NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");

    // Create categories table
    $conn->query("
        CREATE TABLE IF NOT EXISTS `categories` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `name` varchar(100) DEFAULT NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");

    // Insert default categories
    $conn->query("
        INSERT INTO `categories` (`id`, `name`) VALUES
        (1, 'Technology'),
        (3, 'Travel'),
        (4, 'Food'),
        (5, 'Health'),
        (6, 'Education')
    ");

    // Create tags table
    $conn->query("
        CREATE TABLE IF NOT EXISTS `tags` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `name` varchar(50) DEFAULT NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");

    // Insert default tags
    $conn->query("
        INSERT INTO `tags` (`id`, `name`) VALUES
        (2, 'PHP'),
        (3, 'MySQL'),
        (4, 'CSS'),
        (5, 'JavaScript'),
        (6, 'Tutorial'
        (7, 'Others')
    ");

    // Create posts table
    $conn->query("
        CREATE TABLE IF NOT EXISTS `posts` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `title` varchar(255) DEFAULT NULL,
            `content` text DEFAULT NULL,
            `author` varchar(100) DEFAULT NULL,
            `category_id` int(11) DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");

    // Create comments table
    $conn->query("
        CREATE TABLE IF NOT EXISTS `comments` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `post_id` int(11) DEFAULT NULL,
            `name` varchar(100) DEFAULT NULL,
            `comment` text DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");

    // Create post_tags table
    $conn->query("
        CREATE TABLE IF NOT EXISTS `post_tags` (
            `post_id` int(11) NOT NULL,
            `tag_id` int(11) NOT NULL,
            PRIMARY KEY (`post_id`, `tag_id`),
            KEY `tag_id` (`tag_id`),
            CONSTRAINT `post_tags_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
            CONSTRAINT `post_tags_ibfk_2` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");

    // Log that tables were created
    error_log("Blog CMS: All tables created successfully!");
}

/* ===============================
   Start Session
   =============================== */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
