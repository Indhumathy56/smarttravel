<?php
require_once "../db.php";

$name=$_POST['name'];
$type=$_POST['type'];
$location=$_POST['location'];
$price=$_POST['price'];
$details=$_POST['details'];

$image=$_FILES['image']['name'];
move_uploaded_file($_FILES['image']['tmp_name'],
"../images/packages/".$image);

$sql="INSERT INTO packages(name,type,location,price,details,image)
VALUES(?,?,?,?,?,?)";

$stmt=$conn->prepare($sql);
$stmt->execute([$name,$type,$location,$price,$details,$image]);

header("Location: dashboard.php");
?>
