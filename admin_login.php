<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){
  $user = $_POST['username'];
  $pass = md5($_POST['password']);

  $sql = "SELECT * FROM admin WHERE username='$user' AND password='$pass'";
  $result = $conn->query($sql);

  if($result->num_rows > 0){
    $_SESSION['admin'] = $user;
    header("Location: admin_dashboard.php");
  } else {
    echo "Invalid Admin Login";
  }
}
?>

<form method="POST">
Username: <input name="username"><br>
Password: <input type="password" name="password"><br>
<button name="login">Admin Login</button>
</form>
