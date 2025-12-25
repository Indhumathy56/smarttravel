<?php
require_once "../db.php";
require_once "../session.php";
if(!isset($_SESSION['admin_id'])){
header("Location: admin_login.php"); exit;
}
/* 📊 DASHBOARD COUNTS */
$users = $conn->query("SELECT COUNT(*) AS c FROM users")
              ->fetch_assoc()['c'];

$dest = $conn->query("SELECT COUNT(*) AS c FROM destinations")
             ->fetch_assoc()['c'];

$book = $conn->query("SELECT COUNT(*) AS c FROM bookings")
             ->fetch_assoc()['c'];

$enq = $conn->query("SELECT COUNT(*) AS c FROM enquiries")
            ->fetch_assoc()['c'];



/* BOOKINGS PER MONTH */
$months = [];
$bookingCounts = [];

$sql = "
SELECT MONTH(created_at) AS month, COUNT(*) AS total
FROM bookings
GROUP BY MONTH(created_at)
ORDER BY MONTH(created_at)
";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    $months[] = date("M", mktime(0,0,0,$row['month'],1));
    $bookingCounts[] = $row['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard | Smart Travel</title>
<link rel="stylesheet" href="../assets/admin-dashboard.css">
</head>
<body>



<div class="admin-container">


<?php include "sidebar.php"; ?>


<div class="main-content">
<?php include "topbar.php"; ?>


<section class="stats">
  <div class="card blue">
    <h2><?= $dest ?></h2>
    <p>Total Packages</p>
  </div>

  <div class="card purple">
    <h2><?= $users ?></h2>
    <p>Total Users</p>
  </div>

  <div class="card green">
    <h2><?= $book ?></h2>
    <p>Total Bookings</p>
  </div>

  <div class="card red">
    <h2><?= $enq ?></h2>
    <p>New Enquiries</p>
  </div>
</section>



<section class="dashboard-grid">


<div class="box">
<h3>Recent Enquiries</h3>
<table>
<tr><th>Name</th><th>Subject</th></tr>
<tr><td>Jay Malhotra</td><td>Trip to Manali</td></tr>
<tr><td>Ravi Verma</td><td>Package Details</td></tr>
<tr><td>Anjali Singh</td><td>General Query</td></tr>
</table>
</div>


<div class="box">
<h3>Latest Bookings</h3>
<table>
<tr><th>User</th><th>Package</th></tr>
<tr><td>Rohit Sharma</td><td>Goa</td></tr>
<tr><td>Aditi Mehta</td><td>Paris</td></tr>
<tr><td>Ritika Garg</td><td>Singapore</td></tr>
</table>
</div>
<div class="charts">

  <!-- BOOKINGS PER MONTH -->
  <div class="chart-box">
    <h3>Bookings Per Month</h3>
    <canvas id="bookingChart"></canvas>
  </div>

  <!-- SYSTEM OVERVIEW -->
  <div class="chart-box">
    <h3>System Overview</h3>
    <canvas id="overviewChart"></canvas>
  </div>

</div>


</section>


</div>
</div>
<script>
const bookingMonths = <?= json_encode($months) ?>;
const bookingCounts = <?= json_encode($bookingCounts) ?>;
</script>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="../assets/js/charts.js"></script>
<!-- TOUR PACKAGE POPUP -->
<div id="packageModal" class="modal">

  <div class="modal-content">
    <span class="close" onclick="closePackagePopup()">&times;</span>

    <h3>Tour Packages</h3>

    <button onclick="showCreate()">➕ Create Package</button>
    <button onclick="showManage()">📦 Manage Packages</button>

    <!-- CREATE PACKAGE -->
    <div id="createBox">
      <form method="post" action="create_destination.php" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Package Name" required>
        <input type="text" name="type" placeholder="Package Type">
        <input type="text" name="location" placeholder="Location">
        <input type="number" name="price" placeholder="Price">
        <textarea name="details" placeholder="Details"></textarea>
        <input type="file" name="image" required>
        <button type="submit">Create</button>
      </form>
    </div>

    <!-- MANAGE PACKAGE -->
    <div id="manageBox" style="display:none;">
      <iframe src="manage_destination.php"></iframe>
    </div>

  </div>
</div>
<!-- ADD THIS JUST BEFORE </body> -->
<script>
function openPackagePopup(){
  document.getElementById("packageModal").style.display = "block";
}
function closePackagePopup(){
  document.getElementById("packageModal").style.display = "none";
}
function showCreate(){
  document.getElementById("createBox").style.display = "block";
  document.getElementById("manageBox").style.display = "none";
}
function showManage(){
  document.getElementById("createBox").style.display = "none";
  document.getElementById("manageBox").style.display = "block";
}
</script>

</body>
</html>

</body>
</html>