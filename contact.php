<?php
require 'db.php';
require 'functions.php';
require 'session.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = cleanInput($_POST['name'] ?? '');
    $email = cleanInput($_POST['email'] ?? '');
    $message = cleanInput($_POST['message'] ?? '');

    if (!$name || !$email || !$message) {
        $msg = "Please fill all fields.";
    } else {
        // create contacts table if not present - safe to run
        $conn->query("CREATE TABLE IF NOT EXISTS contacts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(150),
            email VARCHAR(150),
            message TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $ins = $conn->prepare("INSERT INTO contacts (name,email,message) VALUES (?,?,?)");
        $ins->bind_param("sss",$name,$email,$message);
        if ($ins->execute()) {
            $msg = "Message sent. We'll get back to you soon.";
        } else {
            $msg = "Error sending message.";
        }
        $ins->close();
    }
}
?>
<?php include 'header.php'; ?>
<link rel="stylesheet" href="assets/style.css">

<section class="container" style="padding:40px 0;max-width:900px;margin:auto">
  <h2>Contact Us</h2>
  <?php if($msg) echo showMessageHTML(htmlspecialchars($msg)); ?>

  <form method="post" style="margin-top:20px">
    <input type="text" name="name" placeholder="Your Name" style="width:100%;padding:12px;margin-bottom:10px;border-radius:8px" required>
    <input type="email" name="email" placeholder="Your Email" style="width:100%;padding:12px;margin-bottom:10px;border-radius:8px" required>
    <textarea name="message" placeholder="Message" rows="6" style="width:100%;padding:12px;margin-bottom:10px;border-radius:8px" required></textarea>
    <button class="btn" type="submit">Send Message</button>
  </form>
</section>

<?php include 'footer.php'; ?>
