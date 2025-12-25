<?php
require_once 'session.php';
require_once 'db.php';
require_once 'functions.php';

if(!isLoggedIn()) redirect("login.php");

$userId = $_SESSION['user_id'];

// Fetch user's trips
$result = $conn->query("SELECT t.*, d.name AS destination_name, d.location, d.image
                        FROM trips t
                        JOIN destinations d ON t.destination_id=d.id
                        WHERE t.user_id=$userId
                        ORDER BY t.start_date DESC");
?>

<?php include 'header.php'; ?>

<div class="mytrips-container">
    <h2>My Trips</h2>
    <?php if($result->num_rows === 0): ?>
        <p>You have not planned any trips yet. <a href="destinations.php">Plan a trip now</a>.</p>
    <?php else: ?>
        <div class="trips-grid">
            <?php while($trip = $result->fetch_assoc()): ?>
                <div class="trip-card">
                    <img src="assets/images/<?= htmlspecialchars($trip['image']) ?>" alt="<?= htmlspecialchars($trip['destination_name']) ?>">
                    <div class="trip-body">
                        <h3><?= htmlspecialchars($trip['destination_name']) ?></h3>
                        <p>Location: <?= htmlspecialchars($trip['location']) ?></p>
                        <p>From: <?= $trip['start_date'] ?> To: <?= $trip['end_date'] ?></p>
                        <p>Budget: ₹<?= $trip['budget'] ?> | People: <?= $trip['people'] ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
