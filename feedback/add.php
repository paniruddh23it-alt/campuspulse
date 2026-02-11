<?php
include "../config/db.php";

if(!isset($_SESSION['user_id'])) {
  header("Location: ../auth/login.php");
  exit();
}

if(isset($_POST['submit_feedback'])) {
  $category = $_POST['category'];
  $title = trim($_POST['title']);
  $message = trim($_POST['message']);
  $rating = (int)$_POST['rating'];

  $user_id = $_SESSION['user_id'];

  $stmt = $conn->prepare("INSERT INTO feedback(user_id, category, title, message, rating) VALUES(?,?,?,?,?)");
  $stmt->bind_param("isssi", $user_id, $category, $title, $message, $rating);

  if($stmt->execute()) {
    echo "<script>alert('Feedback submitted successfully!'); window.location='my_feedback.php';</script>";
  } else {
    echo "<script>alert('Something went wrong');</script>";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Give Feedback - CampusPulse</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">
  <div class="navbar">
    <div class="brand">CampusPulse 💬</div>
    <div class="nav-links">
      <a href="../dashboard.php">Dashboard</a>
      <a href="my_feedback.php">My Feedback</a>
      <a href="../auth/logout.php">Logout</a>
    </div>
  </div>

  <div class="card">
    <h2>Submit Feedback</h2>

    <form class="form" method="POST">
      <label>Category</label>
      <select name="category" required>
        <option value="Teaching">Teaching</option>
        <option value="Labs">Labs</option>
        <option value="Campus Facilities">Campus Facilities</option>
        <option value="Events">Events</option>
        <option value="Canteen">Canteen</option>
        <option value="Other">Other</option>
      </select>

      <label>Title</label>
      <input type="text" name="title" required>

      <label>Message</label>
      <textarea name="message" required></textarea>

      <label>Rating (1 to 5)</label>
      <select name="rating" required>
        <option value="5">⭐⭐⭐⭐⭐ (5)</option>
        <option value="4">⭐⭐⭐⭐ (4)</option>
        <option value="3">⭐⭐⭐ (3)</option>
        <option value="2">⭐⭐ (2)</option>
        <option value="1">⭐ (1)</option>
      </select>

      <button class="btn" type="submit" name="submit_feedback">Submit Feedback</button>
    </form>
  </div>
</div>

</body>
</html>
