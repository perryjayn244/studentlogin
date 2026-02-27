<?php
include 'db.php';

if(isset($_POST['reset'])){
  $email = $_POST['email'];
  $newpass = md5($_POST['password']);

  $sql = "UPDATE students SET password='$newpass' WHERE email='$email'";
  if($conn->query($sql)){
    echo "Password Reset Successful!";
  } else {
    echo "Error resetting password.";
  }
}
?>

<form method="POST">
Enter Email: <input name="email"><br>
New Password: <input type="password" name="password"><br>
<button name="reset">Reset Password</button>
</form>
