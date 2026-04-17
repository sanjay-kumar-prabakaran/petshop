<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit(); }
require_once 'includes/db_connect.php';

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: admin.php"); exit(); }

// Fetch the product to edit
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $desc = $_POST['description'];

    $update = $pdo->prepare("UPDATE products SET name = ?, price = ?, stock_quantity = ?, description = ? WHERE id = ?");
    $update->execute([$name, $price, $stock, $desc, $id]);
    header("Location: admin.php?msg=updated");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product | Amirtha Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f7f6; padding: 40px; }
        .edit-box { background: white; padding: 30px; border-radius: 10px; max-width: 500px; margin: 0 auto; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;}
        .btn-save { width: 100%; padding: 12px; background: #0077b6; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;}
    </style>
</head>
<body>
    <div class="edit-box">
        <h2>✏️ Edit Product</h2>
        <form method="POST">
            <label>Product Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
            <label>Price (₹)</label>
            <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required>
            <label>Stock</label>
            <input type="number" name="stock" value="<?= $product['stock_quantity'] ?>" required>
            <label>Description</label>
            <textarea name="description" rows="4"><?= htmlspecialchars($product['description']) ?></textarea>
            <button type="submit" class="btn-save">Update Product</button>
        </form>
        <p style="text-align: center;"><a href="admin.php" style="color: #666;">Cancel</a></p>
    </div>
</body>
</html>