<?php
require_once __DIR__ . '/../config/db.php';

$offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;

$stmt = $conn->prepare(
    "SELECT p.*, c.name AS category_name
     FROM posts p
     LEFT JOIN categories c ON p.category_id = c.id
     ORDER BY p.id DESC
     LIMIT 3 OFFSET ?"
);
$stmt->bind_param("i", $offset);
$stmt->execute();
$res = $stmt->get_result();
if (!$res) die("Query failed: ".$conn->error);

while($p=$res->fetch_assoc()){
    // Fetch tags
    $tags_res = $conn->query("SELECT t.name FROM tags t JOIN post_tags pt ON t.id=pt.tag_id WHERE pt.post_id=".$p['id']);
    $tags = [];
    if($tags_res && $tags_res->num_rows>0){
        while($t=$tags_res->fetch_assoc()) $tags[] = htmlspecialchars($t['name']);
    }
    
    echo "<div class='post'>";
    echo "<h3><a href='post.php?id={$p['id']}'>".htmlspecialchars($p['title'])."</a></h3>";
    echo "<p>".htmlspecialchars($p['content'])."</p>";
    echo "<small>By ".htmlspecialchars($p['author'])."</small><br>";
    echo "<small>Category: ".htmlspecialchars($p['category_name'])."</small><br>";
    if($tags) echo "<small>Tags: ".implode(", ", $tags)."</small><br>";

    // Edit/Delete buttons for each post
    echo "<div class='post-actions'>";

    echo "<a href='edit_post.php?id={$p['id']}' class='action-btn-edit'>Edit</a>";
    echo "<a href='delete_post.php?id={$p['id']}' class='action-btn-delete' onclick='return confirm(\"Are you sure?\");'>Delete</a>";
    
    echo "</div>";


    echo "</div>";
}
