<?php
require "db.php";

$errors = [];
$name   = '';
$price  = '';
$stock  = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']  ?? '');
    $price = $_POST['price']      ?? '';
    $stock = $_POST['stock']      ?? '';

    // Validation
    if ($name === '') {
        $errors[] = "Name is required.";
    }

    if (!is_numeric($price) || (float)$price <= 0) {
        $errors[] = "Price must be a positive number.";
    }

    if (!ctype_digit((string)$stock) || (int)$stock < 0) {
        $errors[] = "Stock must be a non-negative integer.";
    }

    if (empty($errors)) {
        $pdo  = getConnection();
        $stmt = $pdo->prepare(
            "INSERT INTO products (name, price, stock) VALUES (:n, :p, :s)"
        );
        $stmt->execute([
            ':n' => $name,
            ':p' => (float)$price,
            ':s' => (int)$stock,
        ]);

        header("Location: list.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Add New Product</h1>

<?php if (!empty($errors)): ?>
    <div class="errors">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="">

    <label for="name">Product Name</label>
    <input
        type="text"
        id="name"
        name="name"
        maxlength="255"
        required
        value="<?= htmlspecialchars($name) ?>"
        placeholder="e.g. Wireless Mouse"
    >

    <label for="price">Price (€)</label>
    <input
        type="number"
        id="price"
        name="price"
        min="0.01"
        step="0.01"
        required
        value="<?= htmlspecialchars($price) ?>"
        placeholder="e.g. 29.99"
    >

    <label for="stock">Stock Quantity</label>
    <input
        type="number"
        id="stock"
        name="stock"
        min="0"
        step="1"
        required
        value="<?= htmlspecialchars($stock) ?>"
        placeholder="e.g. 100"
    >

    <div class="btn-row">
        <button type="submit" class="btn-submit">Add Product</button>
        <a href="list.php" class="btn-cancel">Cancel</a>
    </div>

</form>

</body>
</html>