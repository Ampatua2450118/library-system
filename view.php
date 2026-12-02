<?php
require_once 'config.php';

// Read the ID from the link and make sure it is a positive integer
$id = 0;
if (isset($_GET['id']) && ctype_digit($_GET['id'])) {
    $id = (int) $_GET['id'];
}

$record = false;
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT id, title, author, category, copies FROM books WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Book Details</h1>

    <?php if (!$record) { ?>
        <p>Record not found</p>
        <p><a href="index.php">Back</a></p>
    <?php } else { ?>
        <table>
            <tr><th>ID</th><td><?php echo htmlspecialchars($record['id'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
            <tr><th>Title</th><td><?php echo htmlspecialchars($record['title'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
            <tr><th>Author</th><td><?php echo htmlspecialchars($record['author'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
            <tr><th>Category</th><td><?php echo htmlspecialchars($record['category'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
            <tr><th>Copies</th><td><?php echo htmlspecialchars($record['copies'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
        </table>

        <p><a href="index.php">Back</a></p>
    <?php } ?>
</body>
</html>
