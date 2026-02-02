<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
  <h2 class="page-title">All Blog Posts</h2>

  <div id="posts" class="page-wrap"></div>
  <button id="load">Load More</button>
</div>

<script>
let offset = 0;

function loadPosts() {
    fetch("ajax_load.php?offset=" + offset)
        .then(res => res.text())
        .then(data => {
            document.getElementById("posts").innerHTML += data;
            offset += 3;
        });
}

loadPosts();
document.getElementById("load").onclick = loadPosts;
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
