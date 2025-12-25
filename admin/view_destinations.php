<?php
require_once "../session.php";
require_once "../db.php";
if(!isAdminLoggedIn()) header("Location: admin_login.php");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Destinations</title>
<link rel="stylesheet" href="../assets/admin_style.css">
</head>
<body>

<h2>Manage Destinations</h2>
<a href="add_destination.php">➕ Add New Destination</a>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Name</th>
<th>Location</th>
<th>Budget</th>
<th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM destinations");
while($row = $result->fetch_assoc()):
?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['location'] ?></td>
<td><?= $row['budget'] ?></td>
<td>
<a href="edit_destination.php?id=<?= $row['id'] ?>">Edit</a> |
<a href="delete_destination.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>

</table>
</body>
</html>
