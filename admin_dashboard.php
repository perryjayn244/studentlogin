<?php
session_start();
include 'db.php';
if(!isset($_SESSION['admin'])){
  header("Location: admin_login.php");
}
?>

<h2>Admin Dashboard - Student List</h2>

<table border="1">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Matric No</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM students");
while($row = $result->fetch_assoc()){
  echo "<tr>
  <td>{$row['id']}</td>
  <td>{$row['fullname']}</td>
  <td>{$row['email']}</td>
  <td>{$row['matric_no']}</td>
  </tr>";
}
?>
</table>
