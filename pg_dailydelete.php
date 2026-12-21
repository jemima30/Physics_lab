<?php
$conn = mysqli_connect("localhost","root","","physics_lab");
$id = $_GET['id'];
mysqli_query($conn,"DELETE FROM pg_lab_entry WHERE id=$id");
header("Location: pg_dailyview.php");
?>