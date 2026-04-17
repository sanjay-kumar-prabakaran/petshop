<?php
session_start();

// THE BOUNCER: Kick them out if they aren't logged in!
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once 'includes/db_connect.php';

// Fetch all orders from newest to oldest
$stmt = $pdo->query("SELECT * FROM orders ORDER BY order_date DESC");
$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Orders | Amirtha Aquarium</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #e9ecef; margin: 0; padding: 0; color: #333; }
        
        /* Admin Navigation Bar */
        .admin-nav { background-color: #023e8a; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; color: white; }
        .admin-nav a { color: white; text-decoration: none; margin-left: 20px; font-weight: 600; padding: 8px 15px; border-radius: 5px; transition: background 0.3s;}
        .admin-nav a:hover { background-color: #0077b6; }
        .btn-logout { background-color: #d90429 !important; }
        .btn-logout:hover { background-color: #ef233c !important; }

        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        
        /* Order Cards */
        .order-card { background: white; border-radius: 10px; padding: 25px; margin-bottom: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 5px solid #28a745; }
        .order-header { display: flex; justify-content: space-between; border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 15px; }
        .order-header h3 { margin: 0; color: #0077b6; }
        .order-date { color: #666; font-size: 14px; }
        
        .customer-details { background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 15px; font-size: 14px; }
        .customer-details strong { color: #555; }

        /* Items Table */
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #eee; font-size: 14px; }
        th { background-color: #f8f9fa; color: #555; }
        .grand-total { font-size: 18px; font-weight: bold; color: #28a745; text-align: right; margin-top: 15px; }
    </style>
</head>
<body>

    <nav class="admin-nav">
        <div style="font-size: 20px; font-weight: bold;">⚙️ Amirtha Admin</div>
        <div>
            <a href="admin.php">➕ Add Product</a>
            <a href="orders.php" style="background: #0077b6;">📦 View Orders</a>
            <a href="logout.php" class="btn-logout">Log Out</a>
        </div>
    </nav>

    <div class="container">
        <h2 style="margin-top: 0;">Recent Customer Orders</h2>

        <?php if (empty($orders)): ?>
            <div style="background: white; padding: 40px; text-align: center; border-radius: 10px;">
                <h3>No orders yet!</h3>
                <p>When customers buy fish or tanks, they will show up here.</p>
            </div>
        <?php else: ?>
            
            <?php foreach ($orders as $order): ?>
                <div class="order-card">
                    <div class="order-header">
                        <h3>Order #<?= htmlspecialchars($order['id']) ?></h3>
                        <div class="order-date">Placed on: <?= htmlspecialchars($order['order_date']) ?></div>
                    </div>
                    
                    <div class="customer-details">
                        <strong>👤 Name:</strong> <?= htmlspecialchars($order['customer_name']) ?> <br>
                        <strong>📧 Email:</strong> <?= htmlspecialchars($order['customer_email']) ?> <br>
                        <strong>📍 Address:</strong> <?= nl2br(htmlspecialchars($order['shipping_address'])) ?>
                    </div>

                    <table>
                        <tr>
                            <th>Item Name</th>
                            <th>Quantity</th>
                            <th>Price</th>
                        </tr>
                        
                        <?php
                        // Go back to the database and get the specific items for THIS order
                        $item_stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
                        $item_stmt->execute([$order['id']]);
                        $items = $item_stmt->fetchAll();
                        
                        foreach ($items as $item): 
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($item['product_name']) ?></td>
                            <td><?= htmlspecialchars($item['quantity']) ?></td>
                            <td>₹<?= number_format($item['price'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>

                    <div class="grand-total">
                        Total Paid: ₹<?= number_format($order['total_amount'], 2) ?>
                    </div>
                </div>
            <?php endforeach; ?>

        <?php endif; ?>
    </div>

</body>
</html>