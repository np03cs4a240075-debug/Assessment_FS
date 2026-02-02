<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

/* Fetch categories & tags */
$cats = $conn->query("SELECT * FROM categories");
$tags = $conn->query("SELECT * FROM tags");

if (!$cats) die("Categories query failed: " . $conn->error);
if (!$tags) die("Tags query failed: " . $conn->error);

/* Handle form submission */
if ($_POST) {
    $stmt = $conn->prepare(
        "INSERT INTO posts(title, content, author, category_id) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param(
        "sssi",
        $_POST['title'],
        $_POST['content'],
        $_POST['author'],
        $_POST['category']
    );
    $stmt->execute();

    $post_id = $conn->insert_id;

    // Insert selected tags
    if (!empty($_POST['tags'])) {
        foreach ($_POST['tags'] as $tag_id) {
            $ts = $conn->prepare(
                "INSERT INTO post_tags(post_id, tag_id) VALUES (?, ?)"
            );
            $ts->bind_param("ii", $post_id, $tag_id);
            $ts->execute();
        }
    }

    echo "<p style='color:green; font-weight:bold; margin-bottom:15px;'>Post added successfully!</p>";
}
?>


<div class="container">
<h1 class="page-title">Add New Post</h1>


<form method="post" class="add-post-form">

    <label>Title</label>
    <input type="text" name="title" required>

    <label>Content</label>
    <textarea name="content" required></textarea>

    <label>Author</label>
    <input type="text" name="author" required>

    <label>Category</label>
    <select name="category" required>
        <option value="">-- Select Category --</option>
        <?php while ($c = $cats->fetch_assoc()): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
            
        <?php endwhile; ?>
    </select>

<label>Tags</label>
<div class="tags-group">
    <?php
    $tags->data_seek(0);
    while ($t = $tags->fetch_assoc()): ?>
        <label class="tag-item">
            <input type="checkbox" name="tags[]" value="<?= $t['id'] ?>">
            <?= htmlspecialchars($t['name']) ?>
        </label>
    <?php endwhile; ?>
</div>


    <button type="submit">Add Post</button>
</form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
