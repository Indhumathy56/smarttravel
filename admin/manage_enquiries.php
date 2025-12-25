<?php
require "../db.php";
$res=$conn->query("SELECT * FROM enquiries");
?>

<h2>Enquiries</h2>
<table border="1">
<tr><th>Name</th><th>Email</th><th>Message</th><th>Status</th></tr>
<?php while($e=$res->fetch_assoc()): ?>
<tr>
<td><?= $e['name'] ?></td>
<td><?= $e['email'] ?></td>
<td><?= $e['message'] ?></td>
<td><?= $e['status'] ?></td>
</tr>
<?php endwhile; ?>
</table>
