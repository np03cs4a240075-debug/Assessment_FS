<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';

if ($_POST) {
    $stmt = $conn->prepare(
        "INSERT INTO tags(name) VALUES (?)"
    );
    $stmt->bind_param("s", $_POST['name']);
    $stmt->execute();

    echo "<p style='color:green'>Tag Added</p>";
}
?>

<h2>Add Tag</h2>

<form method="post">
    <input type="text" name="name" placeholder="Tag Name" required>
    <button>Add Tag</button>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
