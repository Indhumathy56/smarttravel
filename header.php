<?php require_once "session.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Smart Travel Planner</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="site-header">
  <div class="container header-inner">
    <div class="logo">Smart Travel</div>
    <nav class="main-nav">
      <a href="index.php">Home</a>
      <a href="destinations.php">Destinations</a>
      <a href="mood.php">Mood Recommender</a>
      <a href="plan_trip.php">Plan Trip</a>
      <a href="mytrips.php">My Trips</a>
      <a href="contact.php">Contact</a>
      <?php if(!isLoggedIn()): ?>
        <a class="btn" href="login.php">Login</a>
      <?php else: ?>
        <a href="dashboard.php">Dashboard</a>
        <a class="btn" href="logout.php">Logout</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main>

