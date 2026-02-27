<?php
session_start();
if(!isset($_SESSION['student'])){
  header("Location: login.php");
}
?>

<h2>Welcome to TSU Library Dashboard</h2>
<p>Logged in as <?php echo $_SESSION['student']; ?></p>
<a href="logout.php">Logout</a>
