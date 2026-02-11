<?php
include "../config/db.php";

if(isset($_POST['register'])) {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $password = $_POST['password'];

  if(strlen($password) < 5) {
    echo "<script>alert('Password must be at least 5 characters');</script>";
  } else {

    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0) {
      echo "<script>alert('Email already exists');</script>";
    } else {
      $stmt = $conn->prepare("INSERT INTO users(name, email, password) VALUES(?,?,?)");
      $stmt->bind_param("sss", $name, $email, $hashed);

      if($stmt->execute()) {
        echo "<script>alert('Registered Successfully! Login now'); window.location='login.php';</script>";
      } else {
        echo "<script>alert('Something went wrong');</script>";
      }
    }
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Register - CampusPulse</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">
  <div class="navbar">
    <div class="brand">CampusPulse 💬</div>
    <div class="nav-links">
      <a href="../index.php">Home</a>
      <a href="login.php">Login</a>
    </div>
  </div>

  <div class="card">
    <h2>Create Student Account</h2>

    <form class="form" method="POST">
      <label>Full Name</label>
      <input type="text" name="name" required>

      <label>Email</label>
      <input type="email" name="email" required>

      <label>Password</label>
      <input type="password" name="password" required>

      <button class="btn" type="submit" name="register">Register</button>
    </form>
  </div>
</div>

</body>
</html>
