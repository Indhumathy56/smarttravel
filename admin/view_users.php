<?php
require_once "../session.php";
require_once "../db.php";

if(!isAdminLoggedIn()){
    header("Location: admin_login.php");
    exit;
}

$users = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>
<link rel="stylesheet" href="../assets/admin_style.css">
</head>
<body>

<h2>Manage Users</h2>

<table border="1" width="100%" cellpadding="10">
<tr>
  <th>ID</th>
  <th>Name</th>
  <th>Email</th>
  <th>Action</th>
</tr>

<?php while($u = $users->fetch_assoc()): ?>
<tr>
  <td><?= $u['id'] ?></td>
  <td><?= $u['name'] ?></td>
  <td><?= $u['email'] ?></td>
  <td>
    <a href="delete_user.php?id=<?= $u['id'] ?>"
       onclick="return confirm('Delete this user?')">
       ❌ Delete
    </a>
  </td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>
