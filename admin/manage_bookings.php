<?php
require "../db.php";
$res=$conn->query("SELECT * FROM bookings");
?>

<h2>Manage Bookings</h2>
<table border="1">
<tr><th>ID</th><th>User</th><th>Status</th><th>Action</th></tr>

<?php while($b=$res->fetch_assoc()): ?>
<tr>
<td><?= $b['id'] ?></td>
<td><?= $b['user_id'] ?></td>
<td><?= $b['status'] ?></td>
<td>
<a href="update_booking.php?id=<?= $b['id'] ?>&s=Confirmed">Confirm</a> |
<a href="update_booking.php?id=<?= $b['id'] ?>&s=Cancelled">Cancel</a>
</td>
</tr>
<?php endwhile; ?>
</table>
