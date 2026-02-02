<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/header.php';

/* Get search query */
$q = isset($_GET['q']) ? trim($_GET['q']) : '';

?>

<div class="container">
    <div class="single-post">

<h2 class="page-title">Search Posts</h2>

<form method="get" class="add-post-form">
    <input type="text" name="q" placeholder="Search by title or author" value="<?= htmlspecialchars($q) ?>" required>
    <button type="submit">Search</button>
</form>

<?php
if ($q !== '') {

    $search_q = "%$q%";

    $stmt = $conn->prepare(
        "SELECT p.id, p.title, p.content, p.author, c.name
         FROM posts p
         LEFT JOIN categories c ON p.category_id = c.id
         WHERE p.title LIKE ? OR p.author LIKE ?
         ORDER BY p.id DESC"
    );

    $stmt->bind_param("ss", $search_q, $search_q);
    $stmt->execute();
    $stmt->bind_result($id, $title, $content, $author, $category);

    // First, collect all results into an array
    $posts = [];
    while ($stmt->fetch()) {
        $posts[] = [
            'id' => $id,
            'title' => $title,
            'content' => $content,
            'author' => $author,
            'category' => $category
        ];
    }
    
    // Close the statement before running new queries
    $stmt->close();

    if (count($posts) > 0) {
        // Now loop through collected posts and fetch tags
        foreach ($posts as $post) {
            /* Fetch tags */
            $tags_res = $conn->query(
                "SELECT t.name FROM tags t
                 JOIN post_tags pt ON t.id = pt.tag_id
                 WHERE pt.post_id = " . (int)$post['id']
            );

            $tags = [];
            if ($tags_res) {
                while ($t = $tags_res->fetch_assoc()) {
                    $tags[] = htmlspecialchars($t['name']);
                }
                $tags_res->free();
            }

            echo "<div class='post-card'>";
            echo "<h3><a href='post.php?id=" . $post['id'] . "'>" . htmlspecialchars($post['title']) . "</a></h3>";
            echo "<p>" . htmlspecialchars($post['content']) . "</p>";
            echo "<small>By " . htmlspecialchars($post['author']) . "</small><br>";
            echo "<small>Category: " . htmlspecialchars($post['category']) . "</small><br>";
            if ($tags) echo "<small>Tags: " . implode(", ", $tags) . "</small>";
            echo "</div>";
        }
    } else {
        echo "<p class='no-result'>No results found for <strong>" . htmlspecialchars($q) . "</strong></p>";
    }
}


?>

    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
