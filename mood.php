<?php
require 'header.php';
require 'db.php';

$mood = $_GET['mood'] ?? '';

$query = "SELECT d.* FROM destinations d 
          JOIN moods m ON d.mood_id = m.id 
          WHERE 1=1";

if (!empty($mood)) {
    $query .= " AND m.id = '$mood'";
}

$result = $conn->query($query);
?>

<link rel="stylesheet" href="assets/mood.css">

<!-- HERO SECTION -->
<div class="mood-hero">
    <div class="hero-content">
        <h1>Find Destinations Based on Your Mood</h1>
        <p>Choose your mood and get perfect travel suggestions</p>
    </div>
</div>

<!-- SELECT MOOD BOX -->
<div class="mood-box">
    <form method="GET">
        <select name="mood">
            <option value="">-- Choose Mood --</option>

            <?php
            $moods = $conn->query("SELECT * FROM moods");
            while ($m = $moods->fetch_assoc()):
            ?>
                <option value="<?= $m['id'] ?>" <?= $mood == $m['id'] ? 'selected' : '' ?>>
                    <?= $m['mood_name'] ?>
                </option>
            <?php endwhile; ?>

        </select>

        <button type="submit">Find Destinations</button>
    </form>
</div>

<!-- RESULTS SECTION -->
<div class="section-title">Recommended for your mood:</div>

<div class="mood-grid">
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="mood-card">
            <img src="assets/images/<?= $row['image'] ?>" alt="">
            
            <div class="card-body">
                <h3><?= $row['name'] ?></h3>
                <p><?= $row['location'] ?></p>

                <a href="plan_trip.php?id=<?= $row['id'] ?>" class="btn">Plan Trip</a>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php require 'footer.php'; ?>
