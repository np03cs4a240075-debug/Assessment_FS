<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();


$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($post_id <= 0) die("Invalid Post ID");

/* Delete post + cascade delete post_tags, comments (if foreign keys set) */
$conn->query("DELETE FROM posts WHERE id=$post_id");

header("Location: home.php"); // back to home
exit;
