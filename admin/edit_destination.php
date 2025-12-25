<?php
require "../session.php";
require "../db.php";
require "../functions.php";

if (!isset($_SESSION['admin_id'])) {
    redirect("login.php?msg=loginfirst");
}

$msg = "";
$id = intval($_GET['id'] ?? 0);

if (!$id) redirect("view_destinations.php?msg=Invalid destination ID.");

// Fetch current destination details
$stmt = $conn->prepare("SELECT * FROM destinations WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$destination = $result->fetch_assoc();
$stmt->close();

if (!$destination) redirect("view_destinations.php?msg=Destination not found.");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = cleanInput($_POST['name']);
    $location = cleanInput($_POST['location']);
    $country = cleanInput($_POST['country']);
    $category = cleanInput($_POST['category']);
    $budget = cleanInput($_POST['budget']);
    $description = cleanInput($_POST['description']);
    $mood_id = cleanInput($_POST['mood_id']);

    // IMAGE UPLOAD (optional)
    $image = $destination['image'];
    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . basename($_FILES['image']['name']);
        $uploadPath = "../assets/images/" . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath);
    }

    $stmt = $conn->prepare("UPDATE destinations SET name=?, location=?, mood_id=?, description=?, estimated_cost=?, image=?, country=?, category=?, budget=? WHERE id=?");
    $stmt->bind_param("ssisssssssi", $name, $location, $mood_id, $description, $budget, $image, $country, $category, $budget, $id);

    if ($stmt->execute()) {
        $msg = showMessageHTML("Destination updated successfully!");
        // Refresh data
        $destination = array_merge($destination, $_POST, ['image' => $image]);
    } else {
        $msg = showMessageHTML("Error updating destination.", "error");
    }

    $stmt->close();
}

?>

<?php include "../header.php"; ?>
<link rel="stylesheet" href="../assets/admin.css">

<div class="admin-container">
    <h2>Edit Destination</h2>

    <?php if ($msg) echo $msg; ?>

    <form method="POST" enctype="multipart/form-data" class="admin-form">

        <div class="form-group">
            <label>Destination Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($destination['name']) ?>" required>
        </div>

        <div class="form-group">
            <label>Location (City / State)</label>
            <input type="text" name="location" value="<?= htmlspecialchars($destination['location']) ?>" required>
        </div>

        <div class="form-group">
            <label>Country</label>
            <input type="text" name="country" value="<?= htmlspecialchars($destination['country']) ?>" required>
        </div>

        <div class="form-group">
            <label>Category</label>
            <input type="text" name="category" value="<?= htmlspecialchars($destination['category']) ?>" required>
        </div>

        <div class="form-group">
            <label>Estimated Budget (₹)</label>
            <input type="number" name="budget" value="<?= htmlspecialchars($destination['budget']) ?>" required>
        </div>

        <div class="form-group">
            <label>Select Mood</label>
            <select name="mood_id" required>
                <option value="">Select Mood</option>
                <?php
                $moods = $conn->query("SELECT * FROM moods");
                while ($row = $moods->fetch_assoc()):
                ?>
                <option value="<?= $row['id'] ?>" <?= $destination['mood_id']==$row['id'] ? 'selected' : '' ?>>
                    <?= $row['mood_name'] ?>
                </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="5" required><?= htmlspecialchars($destination['description']) ?></textarea>
        </div>

        <div class="form-group">
            <label>Upload Image (Leave blank to keep current)</label>
            <input type="file" name="image" accept="image/*">
            <?php if ($destination['image']): ?>
                <div style="margin-top:10px;">
                    <img src="../assets/images/<?= $destination['image'] ?>" style="width:120px;border-radius:8px;">
                </div>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn-submit">Update Destination</button>

    </form>
</div>

<?php include "../footer.php"; ?>
