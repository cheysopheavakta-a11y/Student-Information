<?php
include "connection.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Student List</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>

<body>

<div class="container my-5">

<h2>List Of Student</h2>

<a class="btn btn-primary" href="create.php">New Student</a>

<br><br>

<table class="table table-bordered">

<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Address</th>
<th>Created At</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php

$sql = "SELECT * FROM students";
$result = $connection->query($sql);

while($row = $result->fetch_assoc()){

echo "
<tr>
<td>$row[id]</td>
<td>$row[name]</td>
<td>$row[email]</td>
<td>$row[address]</td>
<td>$row[created_at]</td>

<td>
<a class='btn btn-primary btn-sm' href='edit.php?id=$row[id]'>Edit</a>
<a class='btn btn-danger btn-sm' href='delete.php?id=$row[id]'>Delete</a>
</td>

</tr>
";

}

?>

</tbody>
</table>

</div>

</body>
</html>