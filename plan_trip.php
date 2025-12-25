<?php
require 'header.php';
require 'db.php';
require 'functions.php';
require 'session.php';

// Redirect if not logged in
if(!isLoggedIn()) {
    redirect("login.php?msg=Please login first");
}

$userId = $_SESSION['user_id'];
$msg = "";

// Get destination ID if passed
$destId = $_GET['id'] ?? 0;

// Fetch destination info
$destination = null;
if($destId) {
    $stmt = $conn->prepare("SELECT * FROM destinations WHERE id=?");
    $stmt->bind_param("i", $destId);
    $stmt->execute();
    $destination = $stmt->get_result()->fetch_assoc();
}

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $dest_id   = intval($_POST['destination']);
    $start_date= $_POST['start_date'];
    $end_date  = $_POST['end_date'];
    $budget    = intval($_POST['budget']);
    $people    = intval($_POST['people']);

    if($start_date && $end_date && $dest_id && $people){
        if($dest_id && $userId){
            $stmt = $conn->prepare("INSERT INTO trips 
                (user_id, destination_id, start_date, end_date, budget, people) 
                VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iissii", $userId, $dest_id, $start_date, $end_date, $budget, $people);

            if($stmt->execute()){
                $msg = "Trip planned successfully!";
            } else {
                $msg = "Failed to plan trip. Try again.";
            }
        }
    } else {
        $msg = "Please fill all required fields.";
    }
}

// Fetch all destinations for dropdown
$destinationsRes = $conn->query("SELECT id, name FROM destinations ORDER BY name ASC");
?>

<link rel="stylesheet" href="assets/plan_trip.css">

<section class="plan-hero">
    <h1><?= $destination ? "Plan Trip ": "Plan Your Trip" ?></h1>
    <p>Choose your destination, dates, budget, and number of travelers.</p>
</section>

<div class="plan-form container">
    <?php if($msg): ?>
        <div class="msg"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Destination</label>
        <select name="destination" required>
            <option value="">-- Select Destination --</option>
            <?php while($dest = $destinationsRes->fetch_assoc()): ?>
                <option value="<?= $dest['id'] ?>" <?= ($destId == $dest['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($dest['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Start Date</label>
        <input type="date" name="start_date" required>

        <label>End Date</label>
        <input type="date" name="end_date" required>

        <label>Budget (₹)</label>
        <input type="number" name="budget" placeholder="Estimated budget" required>

        <label>Number of People</label>
        <input type="number" name="people" placeholder="How many travelers?" required>

        <button type="submit">Plan Trip</button>
    </form>
</div>

<?php require 'footer.php'; ?>
