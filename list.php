<?php
require "db.php";

$pdo      = getConnection();
$stmt     = $pdo->query("SELECT * FROM products ORDER BY name");
$products = $stmt->fetchAll();

// Flash message from redirect
// After — map each status to a CSS class and message only
$statusMessages = [
    'added'   => ['text' => 'Product added successfully.',   'class' => 'flash-success'],
    'updated' => ['text' => 'Product updated successfully.', 'class' => 'flash-success'],
    'deleted' => ['text' => 'Product deleted successfully.', 'class' => 'flash-warning'],
];

$status = $_GET['status'] ?? null;
$flash  = isset($status, $statusMessages[$status]) ? $statusMessages[$status] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Products</h1>

<?php if ($flash): ?>
    <div class="flash <?= $flash['class'] ?>">
        <?= htmlspecialchars($flash['text']) ?>
    </div>
<?php endif; ?>

<a href="add.php" class="btn-add">+ Add Product</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($products)): ?>
            <tr>
                <td colspan="5" class="empty">No products found. Add one above.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($products as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p['id']) ?></td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= number_format((float)$p['price'], 2) ?> €</td>
                <td><?= htmlspecialchars($p['stock']) ?></td>
                <td class="actions">
                    <a href="edit.php?id=<?= urlencode($p['id']) ?>" class="btn-edit">Edit</a>
                    <a href="delete.php?id=<?= urlencode($p['id']) ?>" class="btn-delete-sm">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>