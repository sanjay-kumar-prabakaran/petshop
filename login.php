<?php
session_start();
require_once 'includes/db_connect.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Find the user in the database
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    // Verify the typed password matches the encrypted hash
    if ($admin && password_verify($password, $admin['password_hash'])) {
        // Give them the VIP "Admin" session badge
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $admin['username'];
        
        // Send them to the dashboard
        header("Location: admin.php");
        exit();
    } else {
        $error = "❌ Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login | Amirtha Aquarium</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #0077b6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); width: 100%; max-width: 400px; text-align: center; }
        h2 { margin-top: 0; color: #333; }
        .form-group { text-align: left; margin-bottom: 20px; }
        label { font-weight: 600; font-size: 14px; color: #555; display: block; margin-bottom: 5px; }
        input { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        .btn-login { width: 100%; padding: 12px; background: #ff9f1c; color: white; border: none; border-radius: 5px; font-weight: bold; font-size: 16px; cursor: pointer; transition: background 0.3s; }
        .btn-login:hover { background: #e88d14; }
        .error { color: #d90429; font-weight: bold; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="login-box">
    <h2>🔒 Admin Access</h2>
    <p style="color: #666; margin-bottom: 20px;">Please log in to manage the shop.</p>
    
    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn-login">Log In</button>
    </form>
    
    <a href="index.php" style="display: block; margin-top: 20px; color: #0077b6; text-decoration: none; font-size: 14px;">← Back to Storefront</a>
</div>

</body>
</html>