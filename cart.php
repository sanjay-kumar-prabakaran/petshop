<?php
session_start();
require_once 'includes/db_connect.php';

// 1. Handle adding and clearing items
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['action']) && $_GET['action'] == 'add' && isset($_GET['id'])) {
    $product_id = $_GET['id'];
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }
    header("Location: cart.php");
    exit();
}

if (isset($_GET['action']) && $_GET['action'] == 'clear') {
    $_SESSION['cart'] = [];
    header("Location: cart.php");
    exit();
}

// 2. Fetch real data and calculate totals
$cart_items = [];
$grand_total = 0;
$cart_count = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $id => $quantity) {
        $cart_count += $quantity; // For the navbar
        
        $stmt = $pdo->prepare("SELECT name, price FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();
        
        if ($product) {
            $subtotal = $product['price'] * $quantity;
            $grand_total += $subtotal;
            
            $cart_items[] = [
                'name' => $product['name'],
                'price' => $product['price'],
                'quantity' => $quantity,
                'subtotal' => $subtotal
            ];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart | Amirtha Aquarium</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* 1. Global Styles (Same as Homepage) */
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

        /* 2. Navigation Bar (Same as Homepage) */
        .navbar {
            background-color: white;
            padding: 15px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
        }
        .navbar .logo { font-size: 24px; font-weight: 700; color: var(--primary-color); text-decoration: none; }
        .navbar .cart-link { background-color: var(--primary-color); color: white; padding: 10px 20px; border-radius: 30px; text-decoration: none; font-weight: 600; }

        /* 3. Cart Layout */
        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .cart-box {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }

        .cart-box h2 {
            color: var(--primary-color);
            margin-top: 0;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }

        /* 4. Beautiful Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background-color: #f8f9fa;
            color: #555;
            text-transform: uppercase;
            font-size: 14px;
        }
        .total-row td {
            font-size: 20px;
            font-weight: 700;
            color: #28a745;
            background-color: transparent;
            border-bottom: none;
            padding-top: 20px;
        }

        /* 5. Buttons */
        .btn-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }

        .btn {
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.3s;
        }
        .btn-shop { background-color: var(--primary-color); }
        .btn-shop:hover { background-color: var(--secondary-color); }
        
        .btn-danger { background-color: #ef233c; padding: 8px 15px; font-size: 14px;}
        .btn-danger:hover { background-color: #d90429; }
        
        .btn-checkout { background-color: var(--accent-color); font-size: 18px; padding: 15px 30px;}
        .btn-checkout:hover { background-color: #e88d14; transform: scale(1.02); }
        
        .empty-state { text-align: center; padding: 40px; color: #666; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="logo">🌊 Amirtha Aquarium</a>
        <a href="cart.php" class="cart-link">🛒 Cart (<?= $cart_count ?>)</a>
    </nav>

    <div class="container">
        <div class="cart-box">
            <h2>Your Shopping Cart</h2>
            
            <?php if (empty($cart_items)): ?>
                <div class="empty-state">
                    <h3>Your tank is looking a little empty!</h3>
                    <p>Add some fish or supplies to get started.</p>
                    <br>
                    <a href="index.php" class="btn btn-shop">Browse Products</a>
                </div>
            <?php else: ?>
                <table>
                    <tr>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Total</th>
                    </tr>
                    
                    <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($item['name']) ?></strong></td>
                        <td>₹<?= number_format($item['price'], 2) ?></td>
                        <td><?= htmlspecialchars($item['quantity']) ?></td>
                        <td><strong>₹<?= number_format($item['subtotal'], 2) ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <tr class="total-row">
                        <td colspan="3" style="text-align: right;">Grand Total:</td>
                        <td>₹<?= number_format($grand_total, 2) ?></td>
                    </tr>
                </table>

                <div class="btn-group">
                    <div>
                        <a href="index.php" class="btn btn-shop">← Back to Shop</a>
                        <a href="cart.php?action=clear" class="btn btn-danger" style="margin-left: 10px;">Empty Cart</a>
                    </div>
<a href="checkout.php" class="btn btn-checkout">Proceed to Checkout →</a>                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>