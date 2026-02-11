<?php
include "../config/db.php";

if(!isset($_SESSION['user_id'])) {
  header("Location: ../auth/login.php");
  exit();
}

$user_id = $_SESSION['user_id'];
$search = "";

if(isset($_GET['search'])) {
  $search = trim($_GET['search']);
}

if($search != "") {
  $stmt = $conn->prepare("SELECT * FROM feedback WHERE user_id=? AND (title LIKE ? OR category LIKE ?) ORDER BY id DESC");
  $like = "%".$search."%";
  $stmt->bind_param("iss", $user_id, $like, $like);
} else {
  $stmt = $conn->prepare("SELECT * FROM feedback WHERE user_id=? ORDER BY id DESC");
  $stmt->bind_param("i", $user_id);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
  <title>My Feedback - CampusPulse</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">
  <div class="navbar">
    <div class="brand">CampusPulse 💬</div>
    <div class="nav-links">
      <a href="../dashboard.php">Dashboard</a>
      <a href="add.php">Give Feedback</a>
      <a href="../auth/logout.php">Logout</a>
    </div>
  </div>

  <div class="card">
    <h2>My Feedbacks</h2>

    <form class="search" method="GET">
      <input type="text" name="search" placeholder="Search by title or category..." value="<?php echo htmlspecialchars($search); ?>">
      <button class="btn" type="submit">Search</button>
    </form>

    <table class="table">
      <tr>
        <th>Category</th>
        <th>Title</th>
        <th>Rating</th>
        <th>Date</th>
      </tr>

      <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
          <td><span class="badge"><?php echo $row['category']; ?></span></td>
          <td><?php echo htmlspecialchars($row['title']); ?></td>
          <td><?php echo $row['rating']; ?>/5</td>
          <td><?php echo date("d M Y", strtotime($row['created_at'])); ?></td>
        </tr>
      <?php } ?>
    </table>

  </div>
</div>

</body>
</html>
