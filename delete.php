<?php

include "connection.php";

$id = $_GET['id'];

$sql = "DELETE FROM students WHERE id=$id";

$connection->query($sql);

header("location:index.php");

?>