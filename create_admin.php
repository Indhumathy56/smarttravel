<?php
require 'db.php';

$password = password_hash("admin123", PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "INSERT INTO admins (username, email, password, name)
     VALUES ('admin', 'admin@gmail.com', ?, 'Main Admin')"
);
$stmt->bind_param("s", $password);
$stmt->execute();

echo "Admin created";
