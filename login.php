<?php
require 'db.php';
require 'functions.php';
require 'session.php';

$msg = '';

if($_SERVER['REQUEST_METHOD']=='POST'){
    $email = cleanInput($_POST['email']);
    $pass  = $_POST['password'];

    $stmt = $conn->prepare("SELECT id,password FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows === 1){
        $user = $res->fetch_assoc();
        if(password_verify($pass, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            redirect("dashboard.php");
        }
    }
    $msg = "Invalid email or password";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | Smart Travel</title>
<link rel="stylesheet" href="assets/login.css">
</head>
<body>

<!-- HERO -->
<div class="login-hero">
    <div class="overlay"></div>

    <div class="login-card">
        <h2>Welcome Back ✈️</h2>
        <p>Login to plan your next journey</p>

        <?php showMessageHTML($msg); ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">Login</button>
        </form>

        <div class="links">
            <a href="register.php">Create Account</a> |
            <a href="admin_login.php">Admin Login</a>
        </div>
    </div>
</div>

</body>
</html>
