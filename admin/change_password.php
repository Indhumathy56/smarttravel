<?php
require "../session.php";
require "../db.php";
require "../functions.php";

if (!isset($_SESSION['admin_id'])) {
    redirect("login.php?msg=loginfirst");
}

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $old = $_POST['old_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $admin_id = $_SESSION['admin_id'];

    if (!$old || !$new || !$confirm) {
        $msg = showMessageHTML("All fields are required!", "error");
    } else if ($new !== $confirm) {
        $msg = showMessageHTML("New passwords do not match!", "error");
    } else {

        // verify old password
        $stmt = $conn->prepare("SELECT password FROM admins WHERE id=?");
        $stmt->bind_param("i", $admin_id);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();

        if (!password_verify($old, $res['password'])) {
            $msg = showMessageHTML("Old password is incorrect!", "error");
        } else {
            // update new password
            $hashed = password_hash($new, PASSWORD_DEFAULT);

            $update = $conn->prepare("UPDATE admins SET password=? WHERE id=?");
            $update->bind_param("si", $hashed, $admin_id);

            if ($update->execute()) {
                $msg = showMessageHTML("Password updated successfully!", "success");
            } else {
                $msg = showMessageHTML("Failed to update password!", "error");
            }
        }
    }
}
?>

<?php include "../header.php"; ?>
<link rel="stylesheet" href="../assets/admin.css">

<div class="admin-container">
    <h2>Change Password</h2>

    <?= $msg ?>

    <form method="POST" class="admin-form">

        <div class="form-group">
            <label>Old Password</label>
            <input type="password" name="old_password" required>
        </div>

        <div class="form-group">
            <label>New Password</label>
            <input type="password" name="new_password" required>
        </div>

        <div class="form-group">
            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" required>
        </div>

        <button type="submit" class="btn-submit">Update Password</button>
    </form>
</div>

<?php include "../footer.php"; ?>
