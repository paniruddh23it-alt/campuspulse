<?php
include "config/db.php";

if(!isset($_SESSION['user_id'])) {
  header("Location: auth/login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

// total feedback
$totalQ = $conn->prepare("SELECT COUNT(*) as total FROM feedback WHERE user_id=?");
$totalQ->bind_param("i", $user_id);
$totalQ->execute();
$total = $totalQ->get_result()->fetch_assoc()['total'];

// avg rating
$avgQ = $conn->prepare("SELECT AVG(rating) as avg_rating FROM feedback WHERE user_id=?");
$avgQ->bind_param("i", $user_id);
$avgQ->execute();
$avg = $avgQ->get_result()->fetch_assoc()['avg_rating'];
$avg = $avg ? number_format($avg, 1) : "0.0";
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard - CampusPulse</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
  <div class="navbar">
    <div class="brand">CampusPulse 💬</div>
    <div class="nav-links">
      <a href="dashboard.php">Dashboard</a>
      <a href="feedback/add.php">Give Feedback</a>
      <a href="feedback/my_feedback.php">My Feedback</a>
      <a href="auth/logout.php">Logout</a>
    </div>
  </div>

  <div class="card">
    <h2>Welcome, <?php echo $_SESSION['user_name']; ?> 👋</h2>

    <div class="grid-3">
      <div class="stat">
        <h3>Total Feedbacks</h3>
        <p><?php echo $total; ?></p>
      </div>
      <div class="stat">
        <h3>Average Rating</h3>
        <p><?php echo $avg; ?>/5</p>
      </div>
      <div class="stat">
        <h3>Status</h3>
        <p>Active</p>
      </div>
    </div>
  </div>
</div>

</body>
</html>
