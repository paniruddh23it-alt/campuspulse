<?php include "config/db.php"; ?>
<!DOCTYPE html>
<html>
<head>
  <title>CampusPulse - Student Feedback System</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

  <div class="navbar">
    <div class="brand">CampusPulse 💬</div>
    <div class="nav-links">
      <?php if(isset($_SESSION['user_id'])) { ?>
        <a href="dashboard.php">Dashboard</a>
        <a href="feedback/add.php">Give Feedback</a>
        <a href="auth/logout.php">Logout</a>
      <?php } else { ?>
        <a href="auth/register.php">Register</a>
        <a href="auth/login.php">Login</a>
      <?php } ?>
    </div>
  </div>

  <div class="card hero">
    <div>
      <h1>Make your college better. One feedback at a time.</h1>
      <p>
        CampusPulse lets students submit feedback about teaching, labs, campus facilities,
        events, and more — with a rating system and dashboard stats.
      </p>

      <?php if(!isset($_SESSION['user_id'])) { ?>
        <a class="btn" href="auth/register.php">Create Account</a>
        <a class="btn secondary" href="auth/login.php">Login</a>
      <?php } else { ?>
        <a class="btn" href="dashboard.php">Go to Dashboard</a>
      <?php } ?>
    </div>

    <div>
      <div class="stat">
        <h3>🔥 Smart Feature</h3>
        <p>Ratings + Search</p>
      </div>
      <div style="height:12px;"></div>
      <div class="stat" style="background:linear-gradient(135deg,#fc466b,#3f5efb)">
        <h3>⚡ Built With</h3>
        <p>PHP + MySQL</p>
      </div>
    </div>
  </div>

</div>
</body>
</html>
