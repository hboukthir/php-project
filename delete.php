<?php
require "db.php";

$pdo = getConnection();

// Validate ID from URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if (!$id) {
    header("Location: list.php");
    exit;
}

// Fetch product — confirm it exists before doing anything
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: list.php");
    exit;
}

// ── Handle POST (confirmed deletion) ─────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Extra CSRF-style safety: ensure the POSTed id matches the GET id
    $postedId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($postedId !== $id) {
        header("Location: list.php");
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
    $stmt->execute([':id' => $id]);

    header("Location: list.php?status=deleted");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Delete Product <small style="color:#6b7280; font-size:.85rem;">#<?= htmlspecialchars($id) ?></small></h1>

<div class="card">
    <h2>Product Details</h2>
    <table>
        <tr>
            <td>Name</td>
            <td><?= htmlspecialchars($product['name']) ?></td>
        </tr>
        <tr>
            <td>Price</td>
            <td><?= number_format((float)$product['price'], 2) ?> €</td>
        </tr>
        <tr>
            <td>Stock</td>
            <td><?= htmlspecialchars($product['stock']) ?></td>
        </tr>
    </table>
</div>

<div class="warning">
    ⚠️ This action is <strong>permanent</strong>. This product will be removed from the database and cannot be recovered.
</div>

<form method="post" action="delete.php?id=<?= urlencode($id) ?>">
    <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

    <div class="btn-row">
        <button type="submit" class="btn-delete">Yes, Delete</button>
        <a href="list.php" class="btn-cancel">Cancel</a>
    </div>
</form>

</body>
</html>