<?php
$conn = new mysqli("localhost","root","","physics_lab");

$id = $_GET['id'];

$conn->query("DELETE FROM fridge_instruments WHERE id=$id");

header("Location: fridge_view.php");
?>