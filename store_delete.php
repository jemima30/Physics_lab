<?php
$conn = new mysqli("localhost","root","","physics_lab");

$id = $_GET['id'];

$conn->query("DELETE FROM store_instruments WHERE id=$id");

header("Location: store_view.php");
?>