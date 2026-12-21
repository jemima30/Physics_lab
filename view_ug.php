<?php
$conn = mysqli_connect("localhost","root","","physics_lab");
$id = $_GET['id'];

$q = "SELECT * FROM ug_instruments WHERE id=$id";
$res = mysqli_query($conn,$q);
$row = mysqli_fetch_assoc($res);
?>

<h2>View Instrument</h2>

<table border="1" cellpadding="8">
<tr><th>Name</th><td><?=$row['instrument_name']?></td></tr>
<tr><th>Quantity</th><td><?=$row['quantity']?></td></tr>
<tr><th>Category</th><td><?=$row['category']?></td></tr>
<tr><th>Condition</th><td><?=$row['condition_status']?></td></tr>
<tr><th>Used By</th><td><?=$row['used_by']?></td></tr>
<tr><th>Academic Year</th><td><?=$row['academic_year']?></td></tr>

</table>

<br>
<a href="ug_instruments.php">⬅ Back</a>
