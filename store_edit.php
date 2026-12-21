<?php
$conn = new mysqli("localhost","root","","physics_lab");

if($conn->connect_error){
    die("Connection Failed: " . $conn->connect_error);
}

$id = $_GET['id'];

/* FETCH DATA */
$stmt = $conn->prepare("SELECT * FROM store_instruments WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

/* UPDATE */
if(isset($_POST['update'])){

    $cupboard = trim($_POST['cupboard']);
    $name = trim($_POST['name']);
    $good = $_POST['good'];
    $bad = $_POST['bad'];
    $discard = $_POST['discard'];

    /* VALIDATION */
    if($cupboard=="" || $name=="" || $good=="" || $bad=="" || $discard==""){
        echo "<script>alert('All fields are required');</script>";
    }
    elseif($good < 0 || $bad < 0 || $discard < 0){
        echo "<script>alert('Values cannot be negative');</script>";
    }
    elseif(is_numeric($name)){
        echo "<script>alert('Instrument name cannot be only numbers');</script>";
    }
    else{

        $stmt = $conn->prepare("UPDATE store_instruments 
            SET cupboard_no=?, instrument_name=?, good_qty=?, bad_qty=?, discard_qty=? 
            WHERE id=?");

        $stmt->bind_param("ssiiii", $cupboard, $name, $good, $bad, $discard, $id);

        if($stmt->execute()){
            echo "<script>
                    alert('Updated Successfully');
                    window.location='store_view.php';
                  </script>";
        } else {
            echo "<script>alert('Update Failed');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Store Instrument</title>

<style>
body{
    background:#e6f2ff;
    margin:0;
    font-family: Arial;
}

.head{
    background:#000080;
    color:white;
    padding:15px;
    text-align:center;
}

.form-box{
    width:400px;
    margin:80px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 4px 12px rgba(0,0,0,0.2);
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:5px;
    border:1px solid #ccc;
}

button{
    width:100%;
    padding:10px;
    background:#000080;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#00004d;
}
</style>

</head>

<body>

<div class="head">
    <h2>EDIT STORE INSTRUMENT</h2>
</div>

<div class="form-box">
<form method="POST" onsubmit="return validateForm()">

    <input type="text" id="cupboard" name="cupboard"
        value="<?= $row['cupboard_no'] ?>"
        placeholder="Cupboard Number" required>

    <input type="text" id="name" name="name"
        value="<?= $row['instrument_name'] ?>"
        placeholder="Instrument Name" required>

    <input type="number" id="good" name="good"
        value="<?= $row['good_qty'] ?>" required>

    <input type="number" id="bad" name="bad"
        value="<?= $row['bad_qty'] ?>" required>

    <input type="number" id="discard" name="discard"
        value="<?= $row['discard_qty'] ?>" required>

    <button name="update">Update Instrument</button>

</form>
</div>

<script>
function validateForm(){

    let cupboard = document.getElementById("cupboard").value.trim();
    let name = document.getElementById("name").value.trim();
    let good = document.getElementById("good").value;
    let bad = document.getElementById("bad").value;
    let discard = document.getElementById("discard").value;

    if(cupboard=="" || name=="" || good=="" || bad=="" || discard==""){
        alert("All fields required");
        return false;
    }

    if(!isNaN(name)){
        alert("Instrument name cannot be only numbers");
        return false;
    }

    if(good < 0 || bad < 0 || discard < 0){
        alert("Values cannot be negative");
        return false;
    }

    return true;
}
</script>

</body>
</html>