<?php
include "connection.php";

if($_SERVER['REQUEST_METHOD'] == 'POST'){

$name = $_POST['name'];
$email = $_POST['email'];
$address = $_POST['address'];

$sql = "INSERT INTO students (name,email,address)
VALUES ('$name','$email','$address')";

$connection->query($sql);

header("location:index.php");

}

?>

<!DOCTYPE html>
<html>
<head>
<title>New Student</title>
</head>

<body>

<h2>Add New Student</h2>

<form method="POST">

Name<br>
<input type="text" name="name"><br><br>

Email<br>
<input type="text" name="email"><br><br>

Address<br>
<input type="text" name="address"><br><br>

<button type="submit">Save</button>

</form>

</body>
</html>