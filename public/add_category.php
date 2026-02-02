<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';

if ($_POST) {
    $stmt = $conn->prepare(
        "INSERT INTO categories(name) VALUES (?)"
    );
    $stmt->bind_param("s", $_POST['name']);
    $stmt->execute();

    echo "<p style='color:green'>Category Added</p>";
}
?>

<h2>Add Category</h2>

<form method="post">
    <input type="text" name="name" placeholder="Category Name" required>
    <button>Add Category</button>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
