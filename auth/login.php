<?php
include "../config/db.php";

if(isset($_POST['login'])) {
  $email = trim($_POST['email']);
  $password = $_POST['password'];

  $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email=?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if($result->num_rows == 1) {
    $row = $result->fetch_assoc();

    if(password_verify($password, $row['password'])) {
      $_SESSION['user_id'] = $row['id'];
      $_SESSION['user_name'] = $row['name'];

      header("Location: ../dashboard.php");
      exit();
    } else {
      echo "<script>alert('Wrong password');</script>";
    }
  } else {
    echo "<script>alert('Account not found');</script>";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login - CampusPulse</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">
  <div class="navbar">
    <div class="brand">CampusPulse 💬</div>
    <div class="nav-links">
      <a href="../index.php">Home</a>
      <a href="register.php">Register</a>
    </div>
  </div>

  <div class="card">
    <h2>Student Login</h2>

    <form class="form" method="POST">
      <label>Email</label>
      <input type="email" name="email" required>

      <label>Password</label>
      <input type="password" name="password" required>

      <button class="btn" type="submit" name="login">Login</button>
    </form>
  </div>
</div>

</body>
</html>
