<?php
session_start();
require_once 'includes/db_connect.php';

// 1. Get unique categories for the filter buttons
$cat_stmt = $pdo->query("SELECT DISTINCT category FROM products");
$all_categories = $cat_stmt->fetchAll(PDO::FETCH_COLUMN);

// 2. Build the Search & Filter Query
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

// We only show items that are actually in stock
$query = "SELECT * FROM products WHERE stock_quantity > 0";
$params = [];

if ($search) {
    $query .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($category) {
    $query .= " AND category = ?";
    $params[] = $category;
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Cart count logic
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) $cart_count += $qty;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amirtha Aquarium | Premium Pets & Aquatics</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #0077b6;
            --secondary-color: #00b4d8;
            --accent-color: #ff9f1c;
            --text-color: #333333;
            --bg-color: #f8f9fa;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-color);
            margin: 0;
            padding: 0;
            color: var(--text-color);
        }

        /* Navigation */
        .navbar {
            background-color: white;
            padding: 15px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .navbar .logo { font-size: 24px; font-weight: 700; color: var(--primary-color); text-decoration: none; }
        .navbar .cart-link { background-color: var(--primary-color); color: white; padding: 10px 20px; border-radius: 30px; text-decoration: none; font-weight: 600; }

        /* Hero */
        .hero {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            text-align: center;
            padding: 60px 20px;
            margin-bottom: 40px;
        }

        /* Product Cards */
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; padding-bottom: 60px; }
        
        .card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            position: relative;
        }
        .card:hover { transform: translateY(-10px); }
        .product-image { width: 100%; height: 200px; object-fit: cover; border-radius: 10px; margin-bottom: 15px; }
        
        .price { font-size: 22px; font-weight: 700; color: #28a745; margin: 10px 0; }
        .btn-add { display: block; width: 80%; margin: 15px auto 0; padding: 12px; background-color: var(--accent-color); color: white; text-decoration: none; border-radius: 8px; font-weight: 600; }
        
        .tag { position: absolute; top: 15px; left: 15px; background: #ff4d4d; color: white; padding: 5px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; z-index: 10; }
        
        /* Search & Filter UI */
        .search-input { flex: 1; padding: 12px; border: 1px solid #ccc; border-radius: 8px; font-family: 'Poppins'; outline: none; }
        .search-input:focus { border-color: var(--primary-color); }
        .cat-btn { text-decoration: none; padding: 8px 18px; border-radius: 20px; font-size: 14px; transition: 0.3s; border: 1px solid transparent; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="logo">🌊 Amirtha Aquarium</a>
        <div>
            <?php if (isset($_SESSION['customer_logged_in'])): ?>
                <span style="margin-right: 15px; font-size: 14px;">Hi, <strong><?= explode(' ', $_SESSION['customer_name'])[0] ?>!</strong></span>
                <a href="logout_customer.php" style="margin-right: 15px; color: #666; text-decoration: none; font-size: 14px;">Logout</a>
            <?php else: ?>
                <a href="signin.php" style="margin-right: 15px; color: var(--primary-color); text-decoration: none; font-weight: 600;">Sign In</a>
            <?php endif; ?>
            <a href="cart.php" class="cart-link">🛒 Cart (<?= $cart_count ?>)</a>
        </div>
    </nav>

    <header class="hero">
        <h1>Premium Aquatic Life & Supplies</h1>
        <p>Expertly curated fish and high-end equipment for your home aquarium.</p>
    </header>

    <div class="container">
        <div style="margin-bottom: 40px; background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.03);">
            <form method="GET" action="index.php" style="display: flex; gap: 10px; margin-bottom: 20px;">
                <input type="text" name="search" class="search-input" placeholder="Search for Goldfish, Tanks, Filters..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn-add" style="width: auto; margin: 0; padding: 0 30px; cursor: pointer;">Search</button>
            </form>

            <div style="display: flex; gap: 10px; flex-wrap: wrap; justify-content: center;">
                <a href="index.php" class="cat-btn" style="background: <?= !$category ? '#0077b6' : '#eee' ?>; color: <?= !$category ? 'white' : '#333' ?>;">All Items</a>
                <?php foreach ($all_categories as $cat): ?>
                    <a href="index.php?category=<?= urlencode($cat) ?>" class="cat-btn" 
                       style="background: <?= $category == $cat ? '#0077b6' : '#eee' ?>; color: <?= $category == $cat ? 'white' : '#333' ?>;">
                       <?= htmlspecialchars($cat) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="product-grid">
            <?php if (empty($products)): ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 50px;">
                    <h3>No products found matching your search.</h3>
                    <a href="index.php" style="color: var(--primary-color);">Clear all filters</a>
                </div>
            <?php endif; ?>

            <?php foreach ($products as $product): ?>
                <div class="card">
                    <?php if ($product['is_live_animal']): ?>
                        <span class="tag">Live Animal</span>
                    <?php endif; ?>

                    <img src="images/<?= htmlspecialchars($product['image_filename']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-image">

                    <h3 style="margin-bottom: 5px;"><?= htmlspecialchars($product['name']) ?></h3>
                    <p style="margin: 0; color: #777; font-size: 13px; height: 35px; overflow: hidden;"><?= htmlspecialchars($product['description']) ?></p>
                    
                    <div class="price">₹<?= number_format($product['price'], 2) ?></div>

                    <?php if ($product['stock_quantity'] <= 5): ?>
                        <div style="color: #d90429; font-size: 11px; font-weight: bold; margin-bottom: 5px;">🔥 Limited Stock: <?= $product['stock_quantity'] ?> left!</div>
                    <?php endif; ?>
                    
                    <a href="cart.php?action=add&id=<?= $product['id'] ?>" class="btn-add">Add to Cart</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</body>
</html>