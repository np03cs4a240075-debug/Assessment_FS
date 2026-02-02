<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/header.php';

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($post_id <= 0) { die("Invalid Post ID"); }

// Fetch post
$stmt = $conn->prepare("
    SELECT p.*, c.name AS category_name 
    FROM posts p 
    LEFT JOIN categories c ON p.category_id=c.id 
    WHERE p.id=?
");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();
if (!$post) { die("Post not found."); }

// Handle comment submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }

    $cstmt = $conn->prepare(
        "INSERT INTO comments (post_id, name, comment) VALUES (?, ?, ?)"
    );
    $cstmt->bind_param(
        "iss",
        $post_id,
        $_POST['name'],
        $_POST['comment']
    );
    $cstmt->execute();

    header("Location: post.php?id=".$post_id);
    exit;
}

// Fetch comments (IMPORTANT FIX)
$cstmt = $conn->prepare(
    "SELECT * FROM comments WHERE post_id=? ORDER BY id DESC"
);
$cstmt->bind_param("i", $post_id);
$cstmt->execute();
$comments = $cstmt->get_result();
?>

<div class="container">
    <div class="single-post">
        <h1><?= htmlspecialchars($post['title']) ?></h1>
        <p><?= htmlspecialchars($post['content']) ?></p>
        <small>
            By <?= htmlspecialchars($post['author']) ?> |
            Category: <?= htmlspecialchars($post['category_name']) ?>
        </small>
    </div>

    <!-- ADD COMMENT -->
    <?php if (isset($_SESSION['user'])): ?>
        <div class="comment-box">
            <h3 class="page-title">Add Comment</h3>
            <form method="post" class="add-post-form">
                <label>Name</label>
                <input type="text" name="name" required>

                <label>Comment</label>
                <textarea name="comment" required></textarea>

                <button type="submit">Add Comment</button>
            </form>
        </div>
    <?php else: ?>
        <div class="login-notice">
            🔒 <a href="login.php">Login</a> to add a comment.
        </div>
    <?php endif; ?>

    <hr>

    <!-- COMMENTS LIST -->
    <h3>Comments</h3>

    <?php if ($comments->num_rows > 0): ?>
        <?php while ($c = $comments->fetch_assoc()): ?>
            <div class="comment">
                <strong><?= htmlspecialchars($c['name']) ?>:</strong>
                <?= htmlspecialchars($c['comment']) ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No comments yet.</p>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
