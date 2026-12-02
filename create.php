<?php
require_once 'config.php';

$errors = [];
$title = '';
$author = '';
$category = '';
$copies = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $category = trim($_POST['category']);
    $copies = trim($_POST['copies']);

    if ($title == '' || strlen($title) > 150) {
        $errors[] = 'Title is required (maximum 150 characters).';
    }
    if ($author == '' || strlen($author) > 100) {
        $errors[] = 'Author is required (maximum 100 characters).';
    }
    if ($category == '' || strlen($category) > 50) {
        $errors[] = 'Category is required (maximum 50 characters).';
    }
    if (!ctype_digit($copies) || $copies > 2147483647) {
        $errors[] = 'Copies must be a whole number, 0 or more.';
    }

    if (count($errors) == 0) {
        $stmt = $pdo->prepare('INSERT INTO books (title, author, category, copies) VALUES (:title, :author, :category, :copies)');
        $stmt->execute([':title' => $title, ':author' => $author, ':category' => $category, ':copies' => $copies]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Add Book</h1>

    <?php if (count($errors) > 0) { ?>
        <ul>
            <?php foreach ($errors as $error) { ?>
                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php } ?>
        </ul>
    <?php } ?>

    <!-- novalidate lets PHP do the checking, so you can test invalid values -->
    <form method="post" action="create.php" novalidate>
        <p>
            <label>Title:
                <input type="text" name="title" maxlength="150" required value="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>">
            </label>
        </p>
        <p>
            <label>Author:
                <input type="text" name="author" maxlength="100" required value="<?php echo htmlspecialchars($author, ENT_QUOTES, 'UTF-8'); ?>">
            </label>
        </p>
        <p>
            <label>Category:
                <input type="text" name="category" maxlength="50" required value="<?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?>">
            </label>
        </p>
        <p>
            <label>Copies:
                <input type="number" name="copies" min="0" step="1" required value="<?php echo htmlspecialchars($copies, ENT_QUOTES, 'UTF-8'); ?>">
            </label>
        </p>
        <p><button type="submit">Save</button> <a href="index.php">Cancel</a></p>
    </form>
</body>
</html>
