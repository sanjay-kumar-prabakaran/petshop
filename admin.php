<?php
session_start();

// THE BOUNCER: Security check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once 'includes/db_connect.php';

$message = "";

// --- 1. HANDLE NEW PRODUCT SUBMISSION ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $sku = $_POST['sku'];
    $category = $_POST['category']; // New category field
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $is_live = isset($_POST['is_live_animal']) ? 1 : 0;
    
    // Image Handling
    $image_filename = 'placeholder.png';
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        $target_dir = "images/";
        $image_filename = time() . "_" . basename($_FILES["product_image"]["name"]); // Added time() to prevent duplicate names
        move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_dir . $image_filename);
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO products (sku, name, category, description, price, stock_quantity, is_live_animal, image_filename) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$sku, $name, $category, $description, $price, $stock, $is_live, $image_filename]);
        $message = "<div class='success-msg'>✅ Product successfully added!</div>";
    } catch (\PDOException $e) {
        $message = "<div class='error-msg'>❌ Error: Could not add product. Check if SKU is unique.</div>";
    }
}

// --- 2. FETCH INVENTORY FOR THE TABLE ---
$all_stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$inventory = $all_stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Amirtha Aquarium</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f0f2f5; margin: 0; padding: 0; }
        
        /* Nav Styling */
        .admin-nav { background-color: #023e8a; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; color: white; position: sticky; top: 0; z-index: 1000; }
        .admin-nav a { color: white; text-decoration: none; margin-left: 20px; font-weight: 600; padding: 8px 15px; border-radius: 5px; }
        .nav-active { background: #0077b6; }
        
        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        .admin-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); margin-bottom: 30px; }
        
        /* Form Styling */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; }
        .full-width { grid-column: span 3; }
        label { font-weight: 600; font-size: 13px; color: #555; display: block; margin-bottom: 5px; }
        input, textarea, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-family: inherit; }
        
        .btn-submit { background: #0077b6; color: white; border: none; padding: 15px; border-radius: 6px; font-weight: bold; cursor: pointer; width: 100%; margin-top: 20px; transition: 0.3s; }
        .btn-submit:hover { background: #023e8a; }

        /* Status Tags */
        .status-low { color: #ff9f1c; font-weight: bold; }
        .status-out { color: #d90429; font-weight: bold; }
        
        .success-msg { background: #d4edda; color: #155724; padding: 15px; border-radius: 6px; text-align: center; margin-bottom: 20px; }
        .error-msg { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 6px; text-align: center; margin-bottom: 20px; }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; background: #f8f9fa; padding: 12px; border-bottom: 2px solid #dee2e6; font-size: 14px; }
        td { padding: 12px; border-bottom: 1px solid #eee; font-size: 14px; }
    </style>
</head>
<body>

    <nav class="admin-nav">
        <div style="font-size: 20px; font-weight: bold;">🌊 Amirtha Admin</div>
        <div>
            <a href="admin.php" class="nav-active">➕ Products</a>
            <a href="orders.php">📦 Orders</a>
            <a href="logout.php" style="background: #d90429;">Log Out</a>
        </div>
    </nav>

    <div class="container">
        <div class="admin-card">
            <h2 style="margin-top: 0;">Add New Product</h2>
            <?= $message ?>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Product Name</label>
                        <input type="text" name="name" required placeholder="Neon Tetra">
                    </div>
                    <div class="form-group">
                        <label>SKU (Unique Code)</label>
                        <input type="text" name="sku" required placeholder="FISH-001">
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category" required>
                            <option value="Live Fish">Live Fish</option>
                            <option value="Aquariums">Aquariums</option>
                            <option value="Supplies">Supplies</option>
                            <option value="Plants">Plants</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Price (₹)</label>
                        <input type="number" step="0.01" name="price" required placeholder="499.00">
                    </div>
                    <div class="form-group">
                        <label>Initial Stock</label>
                        <input type="number" name="stock" required placeholder="20">
                    </div>
                    <div class="form-group">
                        <label>Product Image</label>
                        <input type="file" name="product_image" accept="image/*">
                    </div>
                    <div class="form-group full-width">
                        <label>Description</label>
                        <textarea name="description" rows="2" placeholder="Tell customers about this item..."></textarea>
                    </div>
                </div>
                
                <div style="margin-top: 15px;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; color: #856404;">
                        <input type="checkbox" name="is_live_animal" style="width: auto;"> 
                        ⚠️ This is a Live Animal
                    </label>
                </div>

                <button type="submit" class="btn-submit">Save Product to Database</button>
            </form>
        </div>

        <div class="admin-card">
            <h3>📦 Current Inventory</h3>
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product Details</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inventory as $item): ?>
                    <tr>
                        <td><img src="images/<?= $item['image_filename'] ?>" width="50" height="50" style="object-fit: cover; border-radius: 4px;"></td>
                        <td>
                            <strong><?= htmlspecialchars($item['name']) ?></strong><br>
                            <small style="color: #888;"><?= $item['sku'] ?></small>
                        </td>
                        <td><?= $item['category'] ?></td>
                        <td>₹<?= number_format($item['price'], 2) ?></td>
                        <td>
                            <?php 
                                if($item['stock_quantity'] <= 0) {
                                    echo '<span class="status-out">SOLD OUT</span>';
                                } elseif($item['stock_quantity'] <= 5) {
                                    echo '<span class="status-low">' . $item['stock_quantity'] . ' (Low)</span>';
                                } else {
                                    echo $item['stock_quantity'];
                                }
                            ?>
                        </td>
                        <td>
                            <a href="edit_product.php?id=<?= $item['id'] ?>" style="color: #0077b6; text-decoration: none; font-weight: bold; margin-right: 10px;">Edit</a>
                            <a href="delete_product.php?id=<?= $item['id'] ?>" 
                               style="color: #d90429; text-decoration: none; font-weight: bold;"
                               onclick="return confirm('Really delete this product?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html> 