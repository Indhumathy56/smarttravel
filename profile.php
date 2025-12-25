<?php
require 'db.php';
require 'session.php';
require 'functions.php';

if (!isLoggedIn()) redirect("login.php?msg=loginfirst");

$uid = $_SESSION['user_id'];
$msg = '';

// fetch user
$stmt = $conn->prepare("SELECT id, name, email FROM users WHERE id=?");
$stmt->bind_param("i",$uid);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// handle avatar upload & profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'update_profile') {
        $name = cleanInput($_POST['name'] ?? '');
        $email = cleanInput($_POST['email'] ?? '');

        // optional avatar upload
        if (!empty($_FILES['avatar']['name'])) {
            $targetDir = "assets/images/";
            if (!is_dir($targetDir)) mkdir($targetDir,0755,true);
            $avatarName = time() . "_" . basename($_FILES['avatar']['name']);
            move_uploaded_file($_FILES['avatar']['tmp_name'], $targetDir.$avatarName);
            // update with avatar
            $upd = $conn->prepare("UPDATE users SET name=?, email=?, avatar=? WHERE id=?");
            $upd->bind_param("sssi",$name,$email,$avatarName,$uid);
            $upd->execute();
            $upd->close();
        } else {
            $upd = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
            $upd->bind_param("ssi",$name,$email,$uid);
            $upd->execute();
            $upd->close();
        }
        $msg = "Profile updated successfully.";
        // refresh user var
        $stmt = $conn->prepare("SELECT id, name, email, avatar FROM users WHERE id=?");
        $stmt->bind_param("i",$uid);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }

    if ($action === 'change_password') {
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (!$current || !$new || !$confirm) {
            $msg = "Fill all password fields.";
        } elseif ($new !== $confirm) {
            $msg = "New password and confirm do not match.";
        } else {
            // verify current
            $st = $conn->prepare("SELECT password FROM users WHERE id=?");
            $st->bind_param("i",$uid);
            $st->execute();
            $r = $st->get_result()->fetch_assoc();
            $st->close();

            if (!password_verify($current, $r['password'])) {
                $msg = "Current password is incorrect.";
            } else {
                $hash = password_hash($new, PASSWORD_DEFAULT);
                $up = $conn->prepare("UPDATE users SET password=? WHERE id=?");
                $up->bind_param("si",$hash,$uid);
                $up->execute();
                $up->close();
                $msg = "Password changed successfully.";
            }
        }
    }
}
?>
<?php include 'header.php'; ?>
<link rel="stylesheet" href="assets/dashboard.css">

<div class="container-wide">
  <div class="welcome">
    <img class="avatar" src="assets/images/<?php echo htmlspecialchars($user['avatar'] ?? 'default-avatar.png'); ?>" alt="avatar">
    <div>
      <h2>Hi, <?php echo htmlspecialchars($user['name'] ?? 'Traveler'); ?></h2>
      <p>Manage your profile, update password and avatar.</p>
    </div>
  </div>

  <?php if($msg): ?>
    <div style="margin-top:14px"><?php echo showMessageHTML($msg); ?></div>
  <?php endif; ?>

  <div style="margin-top:18px" class="profile-wrap">
    <div class="profile-card card">
      <img src="assets/images/<?php echo htmlspecialchars($user['avatar'] ?? 'default-avatar.png'); ?>" alt="avatar">
      <div style="margin-top:12px">
        <h3><?php echo htmlspecialchars($user['name']); ?></h3>
        <p class="small"><?php echo htmlspecialchars($user['email']); ?></p>
        <p style="margin-top:10px">Member since: — (<?php // optionally show created_at ?>)</p>
      </div>
    </div>

    <div>
      <div class="form-card card">
        <h3>Update Profile</h3>
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="action" value="update_profile">
          <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
          </div>
          <div class="form-group">
            <label>Avatar (optional)</label>
            <input type="file" name="avatar" accept="image/*">
          </div>
          <button class="cta" type="submit">Save Profile</button>
        </form>
      </div>

      <div class="form-card card" style="margin-top:14px">
        <h3>Change Password</h3>
        <form method="post">
          <input type="hidden" name="action" value="change_password">
          <div class="form-group">
            <label>Current Password</label>
            <input type="password" name="current_password" required>
          </div>
          <div class="form-group">
            <label>New Password</label>
            <input type="password" name="new_password" required>
          </div>
          <div class="form-group">
            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" required>
          </div>
          <button class="cta" type="submit">Change Password</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
