<?php
include 'db.php';

if(isset($_POST['register'])){
  $name = $_POST['fullname'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $matric = $_POST['matric'];
  $pass = md5($_POST['password']);

  $sql = "INSERT INTO students(fullname,email,phone,matric_no,password)
          VALUES('$name','$email','$phone','$matric','$pass')";

  if($conn->query($sql)){
    echo "Registration Successful";
  } else {
    echo "Error: Email already exists!";
  }
}
?>

<form method="POST">
Full Name: <input name="fullname"><br>
Email: <input name="email"><br>
Phone: <input name="phone"><br>
Matric No: <input name="matric"><br>
Password: <input type="password" name="password"><br>
<button name="register">Register</button>
</form>
