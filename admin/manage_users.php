<?php
require_once "../db.php";
$result=$conn->query("SELECT * FROM users");
?>

<h2>Manage Users</h2>
<table border="1">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Action</th></tr>
<?php while($u=$result->fetch_assoc()): ?>
<tr>
<td><?= $u['id'] ?></td>
<td><?= $u['name'] ?></td>
<td><?= $u['email'] ?></td>
<td>
<a href="delete_user.php?id=<?= $u['id'] ?>">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>
