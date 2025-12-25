<?php
require 'header.php';
require 'db.php';
require 'functions.php';
require 'session.php';

// Redirect if not logged in
if(!isLoggedIn()) {
    redirect("login.php?msg=Please login first");
}

// Fetch user info
$userId = $_SESSION['user_id'];
$userRes = $conn->prepare("SELECT name FROM users WHERE id=?");
$userRes->bind_param("i", $userId);
$userRes->execute();
$userData = $userRes->get_result()->fetch_assoc();
$userName = $userData['name'];

// Fetch upcoming trips
$today = date('Y-m-d');
$tripStmt = $conn->prepare("
    SELECT t.*, d.name AS dest_name, d.location, d.image 
    FROM trips t 
    JOIN destinations d ON t.destination_id = d.id
    WHERE t.user_id=? AND t.end_date >= ?
    ORDER BY t.start_date ASC
");
$tripStmt->bind_param("is", $userId, $today);
$tripStmt->execute();
$trips = $tripStmt->get_result();
?>

<link rel="stylesheet" href="assets/dashboard.css">

<section class="dashboard-hero">
    <h1>Welcome, <?= htmlspecialchars($userName) ?> ✈️</h1>
    <p>Plan your next journey or view your trips below.</p>
    <a href="plan_trip.php" class="btn">Plan New Trip</a>
</section>

<section class="my-trips container">
    <h2>Upcoming Trips</h2>

    <?php if($trips->num_rows > 0): ?>
        <div class="trip-grid">
            <?php while($trip = $trips->fetch_assoc()): ?>
                <div class="trip-card">
                    <img src="assets/images/<?= $trip['image'] ?>" alt="<?= htmlspecialchars($trip['dest_name']) ?>">
                    <div class="trip-body">
                        <h3><?= htmlspecialchars($trip['dest_name']) ?></h3>
                        <p><strong>Location:</strong> <?= htmlspecialchars($trip['location']) ?></p>
                        <p><strong>Dates:</strong> <?= $trip['start_date'] ?> to <?= $trip['end_date'] ?></p>
                        <p><strong>Budget:</strong> ₹<?= number_format($trip['budget']) ?></p>
                        <p><strong>People:</strong> <?= $trip['people'] ?></p>
                        <a href="plan_trip.php?id=<?= $trip['destination_id'] ?>" class="btn small">Edit Trip</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="no-trips">You have no upcoming trips. Start planning one!</p>
    <?php endif; ?>
</section>

<?php require 'footer.php'; ?>
