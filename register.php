<?php
session_start();
require_once 'includes/db_connect.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, address) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $hashed_password, $address]);
        $message = "<div style='color: green; margin-bottom: 15px;'>✅ Account created! You can now <a href='signin.php'>Sign In</a></div>";
    } catch (\PDOException $e) {
        $message = "<div style='color: red; margin-bottom: 15px;'>❌ Error: This email is already registered.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Join Amirtha Aquarium</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .auth-box { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); width: 100%; max-width: 450px; }
        h2 { color: #0077b6; text-align: center; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; margin-bottom: 15px; box-sizing: border-box; font-family: inherit;}
        .btn-auth { width: 100%; padding: 15px; background: #0077b6; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="auth-box">
        <h2>🌊 Create Account</h2>
        <?= $message ?>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <textarea name="address" rows="3" placeholder="Shipping Address" required></textarea>
            <button type="submit" class="btn-auth">Register Now</button>
        </form>
        <p style="text-align: center; font-size: 14px; margin-top: 15px;">
            Already a member? <a href="signin.php" style="color: #ff9f1c; text-decoration: none; font-weight: bold;">Sign In</a>
        </p>
    </div>
</body>
</html>