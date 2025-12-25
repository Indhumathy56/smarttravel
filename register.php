<?php
require 'db.php';
require 'functions.php';

$msg = "";
$msgType = "success";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = cleanInput($_POST['name']);
    $email = cleanInput($_POST['email']);
    $password = $_POST['password'];

    if (empty($name) || empty($email) || empty($password)) {
        $msg = "All fields are required";
        $msgType = "error";
    } else {

        // CHECK EMAIL ALREADY EXISTS
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $msg = "Email already registered. Please login.";
            $msgType = "error";
        } else {

            // HASH PASSWORD
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // INSERT USER
            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
            );
            $stmt->bind_param("sss", $name, $email, $hashedPassword);

            if ($stmt->execute()) {
                $msg = "Registration successful. You can login now.";
                $msgType = "success";
            } else {
                $msg = "Something went wrong. Try again.";
                $msgType = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register | Smart Travel</title>
<link rel="stylesheet" href="assets/register.css">
</head>
<body>

<div class="register-hero">
  <div class="register-card">

    <h2>Create Account</h2>
    <p>Join Smart Travel Planner</p>

    <?php if($msg): ?>
      <div class="msg <?= $msgType ?>"><?= $msg ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Register</button>
    </form>

    <div class="links">
        <a href="login.php">Already have an account? Login</a>
    </div>

  </div>
</div>

</body>
</html>
