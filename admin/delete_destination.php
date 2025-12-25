<?php
require_once "../db.php";
$id=$_GET['id'];
$conn->query("DELETE FROM packages WHERE id=$id");
header("Location: manage_packages.php");
?>
