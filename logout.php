<?php
session_start();
session_destroy(); // Destroys all session data (the VIP badge)
header("Location: login.php");
exit();
?>