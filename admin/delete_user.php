<?php
require_once "../session.php";
require_once "../db.php";

if(!isAdminLoggedIn()){
    header("Location: admin_login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

if($id){
    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
}

header("Location: view_users.php");
exit;
