<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

/* Get post id */
$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($post_id <= 0) die("Invalid Post ID");

/* Fetch post */
$stmt = $conn->prepare("SELECT * FROM posts WHERE id=?");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$res = $stmt->get_result();
$post = $res->fetch_assoc();

/* Fetch categories & tags */
$cats = $conn->query("SELECT * FROM categories");
$tags = $conn->query("SELECT * FROM tags");

/* Handle update */
if ($_POST) {
    $stmt = $conn->prepare("UPDATE posts SET title=?, content=?, author=?, category_id=? WHERE id=?");
    $stmt->bind_param("sssii", $_POST['title'], $_POST['content'], $_POST['author'], $_POST['category'], $post_id);
    $stmt->execute();

    $conn->query("DELETE FROM post_tags WHERE post_id=$post_id");
    if (!empty($_POST['tags'])) {
        foreach ($_POST['tags'] as $tag_id) {
            $conn->query("INSERT INTO post_tags(post_id, tag_id) VALUES ($post_id, $tag_id)");
        }
    }

    echo "<p style='color:green;font-weight:bold;'>Post updated successfully!</p>";

    /* Refresh post data */
    $res = $conn->query("SELECT * FROM posts WHERE id=$post_id");
    $post = $res->fetch_assoc();
}
?>


  <div class="container">
    <h1 class="page-title">Edit Post</h1>


    <form method="post" class="add-post-form">

    <label>Title</label>
    <input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>" required>

    <label>Content</label>
    <textarea name="content" required><?= htmlspecialchars($post['content']) ?></textarea>

    <label>Author</label>
    <input type="text" name="author" value="<?= htmlspecialchars($post['author']) ?>" required>

    <label>Category</label>
    <select name="category" required>
        <option value="">-- Select Category --</option>
        <?php while ($c = $cats->fetch_assoc()): ?>
            <option value="<?= $c['id'] ?>" <?= $c['id']==$post['category_id']?'selected':'' ?>><?= htmlspecialchars($c['name']) ?></option>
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
    <button type="submit">Update Post</button>
</form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
