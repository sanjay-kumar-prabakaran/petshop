<?php
session_start();
require_once 'includes/db_connect.php';

// 1. Safety Check: If cart is empty, redirect to shop
if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

$order_success = false;
$is_logged_in = isset($_SESSION['customer_logged_in']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $grand_total = 0;
    
    // 2. Optional Registration: Create account if checkbox is ticked
    if (!$is_logged_in && isset($_POST['create_account'])) {
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
        try {
            $reg_stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, address) VALUES (?, ?, ?, ?)");
            $reg_stmt->execute([$name, $email, $pass, $address]);
        } catch (Exception $e) {
            // Handle error (e.g., email exists) quietly or log it
        }
    }

    // 3. Process Order Details
    $cart_items = [];
    foreach ($_SESSION['cart'] as $id => $quantity) {
        $stmt = $pdo->prepare("SELECT name, price FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();
        if ($product) {
            $grand_total += ($product['price'] * $quantity);
            $cart_items[] = [
                'id' => $id, // We need the ID for stock update
                'name' => $product['name'], 
                'price' => $product['price'], 
                'quantity' => $quantity
            ];
        }
    }

    // 4. Insert into 'orders' table
    $stmt = $pdo->prepare("INSERT INTO orders (customer_name, customer_email, shipping_address, total_amount) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $address, $grand_total]);
    $order_id = $pdo->lastInsertId();

    // 5. Insert items & UPDATE STOCK
    foreach ($cart_items as $item) {
        // Record the item in the order
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_name, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->execute([$order_id, $item['name'], $item['quantity'], $item['price']]);

        // SUBTRACT STOCK: The "Flawless" logic
        $update_stock = $pdo->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?");
        $update_stock->execute([$item['quantity'], $item['id']]);
    }

    // 6. Clear the cart and set success
    $_SESSION['cart'] = [];
    $order_success = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Amirtha Aquarium</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary-color: #0077b6; --bg-color: #f8f9fa; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-color); padding: 40px 20px; margin: 0; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        h2 { color: var(--primary-color); text-align: center; margin-bottom: 25px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: 600; margin-bottom: 5px; color: #444; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; box-sizing: border-box; font-family: inherit; }
        .btn-submit { width: 100%; padding: 15px; background: #28a745; color: white; border: none; border-radius: 8px; font-size: 18px; font-weight: bold; cursor: pointer; transition: background 0.3s; }
        .btn-submit:hover { background: #218838; }
        #password_section { display: none; background: #f1f8ff; padding: 15px; border-radius: 8px; margin-top: 15px; border: 1px dashed var(--primary-color); }
        .login-prompt { text-align: center; background: #e1f5fe; padding: 12px; border-radius: 8px; margin-bottom: 25px; font-size: 14px; }
        .success-box { text-align: center; padding: 20px; }
        .success-icon { font-size: 60px; color: #28a745; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="container">
    <?php if ($order_success): ?>
        <div class="success-box">
            <div class="success-icon">✅</div>
            <h1 style="color: #28a745; margin-top: 0;">Order Confirmed!</h1>
            <p>Thank you, <strong><?= htmlspecialchars($name) ?></strong>!</p>
            <p>Your Order ID is <strong>#<?= $order_id ?></strong>.</p>
            <br>
            <a href="index.php" style="display: inline-block; padding: 10px 20px; background: var(--primary-color); color: white; text-decoration: none; border-radius: 5px;">Return to Shop</a>
        </div>
    <?php else: ?>
        <h2>Checkout Details</h2>

        <?php if (!$is_logged_in): ?>
            <div class="login-prompt">
                Already have a member account? <a href="signin.php" style="font-weight: bold; color: var(--primary-color);">Sign in here</a> for faster checkout.
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" required value="<?= $is_logged_in ? htmlspecialchars($_SESSION['customer_name']) : '' ?>" placeholder="Enter your name">
            </div>
            
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required value="<?= $is_logged_in ? htmlspecialchars($_SESSION['customer_email']) : '' ?>" placeholder="email@example.com">
            </div>
            
            <div class="form-group">
                <label>Delivery Address</label>
                <textarea name="address" rows="3" required placeholder="Full street address, city, and pincode"><?= $is_logged_in ? htmlspecialchars($_SESSION['customer_address']) : '' ?></textarea>
            </div>

            <?php if (!$is_logged_in): ?>
                <div class="form-group">
                    <label style="color: var(--primary-color); cursor: pointer; display: flex; align-items: center; gap: 10px;">
                        <input type="checkbox" name="create_account" id="toggle_pass" style="width: auto; transform: scale(1.2);"> 
                        Save my details for next time (Create Account)
                    </label>
                    
                    <div id="password_section">
                        <label>Create a Password</label>
                        <input type="password" name="password" id="pass_field" placeholder="Enter a secure password">
                    </div>
                </div>
            <?php endif; ?>

            <button type="submit" class="btn-submit">Confirm Order (Cash on Delivery)</button>
        </form>
    <?php endif; ?>
</div>

<script>
    // Logic to show/hide the password input based on checkbox
    const checkbox = document.getElementById('toggle_pass');
    const passSection = document.getElementById('password_section');
    const passField = document.getElementById('pass_field');

    if(checkbox) {
        checkbox.addEventListener('change', function() {
            if(this.checked) {
                passSection.style.display = 'block';
                passField.setAttribute('required', 'required');
                passField.focus();
            } else {
                passSection.style.display = 'none';
                passField.removeAttribute('required');
            }
        });
    }
</script>

</body>
</html>