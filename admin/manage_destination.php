<?php
require_once "../db.php";
$result=$conn->query("SELECT * FROM packages");
?>

<h3>Manage Packages</h3>
<table border="1" width="100%">
<tr>
<th>Name</th>
<th>Location</th>
<th>Price</th>
<th>Action</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?= $row['name'] ?></td>
<td><?= $row['location'] ?></td>
<td><?= $row['price'] ?></td>
<td>
<a href="delete_destination.php?id=<?= $row['id'] ?>">❌ Delete</a>
</td>
</tr>
<?php } ?>
</table>
