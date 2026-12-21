<?php
$conn = mysqli_connect("localhost","root","","physics_lab");
if(!$conn){
    die("Database Connection Failed");
}

if(!isset($_GET['id'])){
    header("Location: pg_dailyview.php");
    exit();
}

$id = intval($_GET['id']);

/* UPDATE */
if(isset($_POST['update'])){
    $entry_date      = $_POST['entry_date'];
    $class_year      = $_POST['class_year'];
    $academic_year   = $_POST['academic_year'];
    $experiment_name = $_POST['experiment_name'];
    $instrument_used = $_POST['instrument_used'];
    $quantity_used   = $_POST['quantity_used'];
    $no_of_students  = $_POST['no_of_students'];
    $staff_in_charge = $_POST['staff_in_charge'];
    $remarks         = $_POST['remarks'];

    mysqli_query($conn,"UPDATE ug_lab_entry SET
        entry_date='$entry_date',
        class_year='$class_year',
        academic_year='$academic_year',
        experiment_name='$experiment_name',
        instrument_used='$instrument_used',
        quantity_used='$quantity_used',
        no_of_students='$no_of_students',
        staff_in_charge='$staff_in_charge',
        remarks='$remarks'
        WHERE id=$id
    ");

    echo "<script>
            alert('UG Daily Entry Updated Successfully');
            window.location.href='pg_dailyview.php';
          </script>";
    exit();
}

/* FETCH DATA */
$res = mysqli_query($conn,"SELECT * FROM pg_lab_entry WHERE id=$id");
$row = mysqli_fetch_assoc($res);
if(!$row){
    header("Location: pg_dailyview.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit PG Daily Entry</title>

<link rel="stylesheet" href="dailyedit.css">
</head>

<body>

<!-- HEADER -->
<div class="head">
    <h1>EDIT PG DAILY LAB ENTRY</h1>
</div>

<!-- FORM -->
<div class="container">
<div class="form-box">

<form method="POST">

<label>Date</label>
<input type="date" name="entry_date" value="<?= $row['entry_date'] ?>" required>

<label>Class</label>
<select name="class_year" required>
    <option <?= ($row['class_year']=="PG I")?"selected":"" ?>>PG I</option>
    <option <?= ($row['class_year']=="PG II")?"selected":"" ?>>PG II</option>
   </select>

<label>Academic Year</label>
<input type="text" name="academic_year" value="<?= $row['academic_year'] ?>" required>

<label>Experiment Name</label>
<input type="text" name="experiment_name" value="<?= $row['experiment_name'] ?>" required>

<label>Instrument Used</label>
<input type="text" name="instrument_used" value="<?= $row['instrument_used'] ?>" required>

<label>Quantity Used</label>
<input type="number" name="quantity_used" value="<?= $row['quantity_used'] ?>">

<label>No of Students</label>
<input type="number" name="no_of_students" value="<?= $row['no_of_students'] ?>">

<label>Staff In Charge</label>
<input type="text" name="staff_in_charge" value="<?= $row['staff_in_charge'] ?>">

<label>Remarks</label>
<textarea name="remarks"><?= $row['remarks'] ?></textarea>

<div class="btns">
    <button type="submit" name="update">Update</button>
    <a href="pg_dailyview.php">Cancel</a>
</div>

</form>

</div>
</div>

</body>
</html>