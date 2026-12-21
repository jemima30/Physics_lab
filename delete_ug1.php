<?php
$conn = mysqli_connect("localhost","root","","physics_lab");
$id = $_GET['id'];

$q = "DELETE FROM ug_instruments WHERE id=$id";
mysqli_query($conn,$q);

header("Location: ug1view.php");
?>
