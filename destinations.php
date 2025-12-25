<?php
require 'header.php';
require 'db.php';

$search = $_GET['search'] ?? '';
$country = $_GET['country'] ?? '';

$sql = "SELECT * FROM destinations WHERE 1=1";

if (!empty($search)) {
    $sql .= " AND (name LIKE '%$search%' OR description LIKE '%$search%')";
}

if (!empty($country)) {
    $sql .= " AND country = '$country'";
}

$result = $conn->query($sql);
?>

<!-- FORCE CSS RELOAD -->
<link rel="stylesheet" href="assets/destination.css?v=5">

<!-- HERO SECTION (SAME FEEL AS MOOD HERO) -->
<div class="destination-hero">
    <div class="hero-content">
        <h1>Find the Perfect Destination</h1>
        <p>Explore amazing places that best match your interest</p>
    </div>
</div>

<!-- FILTER BOX -->
<div class="filter-box">
    <form method="GET">
        <input type="text" name="search" placeholder="Search..."
               value="<?= htmlspecialchars($search) ?>">

        <select name="country">
            <option value="">Select Country</option>
            <option value="India" <?= $country=='India'?'selected':'' ?>>India</option>
            <option value="Japan" <?= $country=='Japan'?'selected':'' ?>>Japan</option>
            <option value="France" <?= $country=='France'?'selected':'' ?>>France</option>
            <option value="USA" <?= $country=='USA'?'selected':'' ?>>USA</option>
        </select>

        <button type="submit">Search</button>
    </form>
</div>

<!-- EXPLORE TITLE -->
<div class="explore-bg">
    <h2>Explore Destinations</h2>
</div>

<!-- DESTINATION GRID -->
<div class="dest-grid">
<?php while ($row = $result->fetch_assoc()): ?>
    <div class="card">
        <img src="assets/images/<?= $row['image'] ?>" alt="<?= htmlspecialchars($row['name']) ?>">

        <div class="card-body">
            <h3><?= htmlspecialchars($row['name']) ?></h3>
            <p><?= htmlspecialchars(substr($row['description'],0,80)) ?>...</p>

            <div class="tags">
                <span class="tag"><?= htmlspecialchars($row['category']) ?></span>
                <span class="tag price">₹<?= htmlspecialchars($row['budget']) ?></span>
            </div>

            <a href="plan_trip.php?id=<?= $row['id'] ?>" class="btn">Plan Trip</a>
        </div>
    </div>
<?php endwhile; ?>
</div>

<?php require 'footer.php'; ?>
