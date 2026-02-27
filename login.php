<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){
  $email = $_POST['email'];
  $pass = md5($_POST['password']);

  $sql = "SELECT * FROM students WHERE email='$email' AND password='$pass'";
  $result = $conn->query($sql);

  if($result->num_rows > 0){
    $_SESSION['student'] = $email;
    header("Location: dashboard.php");
  } else {
    echo "Invalid Login!";
  }
}
?>

<form method="POST">
Email: <input name="email"><br>
Password: <input type="password" name="password"><br>
<button name="login">Login</button>
</form>
<a href="forgot_password.php">Forgot Password?</a>
