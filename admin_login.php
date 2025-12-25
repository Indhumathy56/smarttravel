<?php
session_start();
require 'db.php';
require 'functions.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = cleanInput($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$username || !$password) {
        $msg = "All fields required";
    } else {

        $stmt = $conn->prepare(
            "SELECT id, password FROM admins WHERE username = ? OR email = ?"
        );
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $admin = $result->fetch_assoc();

            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id'];

                // ✅ IMPORTANT PATH FIX
                header("Location: admin/dashboard.php");
                exit;
            } else {
                $msg = "Invalid password";
            }
        } else {
            $msg = "Admin not found";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="assets/login.css">
</head>
<body>

<div class="login-hero">
  <div class="login-card">
    <h2>Admin Login</h2>

    <?php if($msg): ?>
      <p><?= $msg ?></p>
    <?php endif; ?>

    <form method="post">
      <input type="text" name="username" placeholder="Username or Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  </div>
</div>

</body>
</html>
