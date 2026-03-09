<?php
include "connection.php";

$id = $_GET['id'];

$sql = "SELECT * FROM students WHERE id=$id";
$result = $connection->query($sql);
$row = $result->fetch_assoc();

if($_SERVER['REQUEST_METHOD'] == 'POST'){

$name = $_POST['name'];
$email = $_POST['email'];
$address = $_POST['address'];

$sql = "UPDATE students 
SET name='$name', email='$email', address='$address'
WHERE id=$id";

$connection->query($sql);

header("location:index.php");

}

?>

<h2>Edit Student</h2>

<form method="POST">

Name<br>
<input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>

Email<br>
<input type="text" name="email" value="<?php echo $row['email']; ?>"><br><br>

Address<br>
<input type="text" name="address" value="<?php echo $row['address']; ?>"><br><br>

<button type="submit">Update</button>

</form>