<?php
$conn = new mysqli("localhost","root","","physics_lab");

if($conn->connect_error){
    die("Connection Failed: " . $conn->connect_error);
}

if(isset($_POST['submit'])){

    $cupboard = trim($_POST['cupboard']);
    $name = trim($_POST['name']);
    $good = $_POST['good'];
    $bad = $_POST['bad'];
    $discard = $_POST['discard'];

    if($cupboard=="" || $name=="" || $good=="" || $bad=="" || $discard==""){
        echo "<script>alert('All fields required');</script>";
    } 
    elseif($good < 0 || $bad < 0 || $discard < 0){
        echo "<script>alert('Values cannot be negative');</script>";
    }
    else {

        // ✅ PREPARED STATEMENT HERE
        $stmt = $conn->prepare("INSERT INTO store_instruments 
        (cupboard_no, instrument_name, good_qty, bad_qty, discard_qty)
        VALUES (?, ?, ?, ?, ?)");

        $stmt->bind_param("ssiii", $cupboard, $name, $good, $bad, $discard);

        if($stmt->execute()){
            echo "<script>
                alert('Instrument Added Successfully');
                window.location='store_add.php';
            </script>";
        } else {
            echo "<script>alert('Error adding data');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Store Add</title>
<link rel="stylesheet" href="sidebar.css">

<style>
body{
    background:#e6f2ff;
    margin:0;
    font-family: Arial;
}

/* HEADER */
.head{
    background:#000080;
    color:white;
    padding:15px;
    text-align:center;
    position:fixed;
    width:100%;
    top:0;
}

/* FORM BOX */
.form-box{
    width:400px;
    margin:120px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.2);
}

/* INPUT */
input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:5px;
}

/* BUTTON */
button{
    width:100%;
    padding:10px;
    background:#000080;
    color:white;
    border:none;
    border-radius:5px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#00004d;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="head">
    <span class="menubar" onclick="sidebar()">☰</span>
    <h2>STORE - ADD INSTRUMENT</h2>
</div>
<div class="sidebar" id="side">
    <span class="closebtn" onclick="sidebar()">←</span>
    <a href="home.php" class="home-link">🏠 Home</a>

    <!-- UG LAB -->
    <div class="menu-title" onclick="toggleMenu('ugMenu')">
        UG LAB ▼
    </div>

    <div class="submenu" id="ugMenu">

        <!-- UG 1 LAB -->
        <div class="menu-title" onclick="toggleMenu('ug1Menu')">
            UG 1 LAB ▼
        </div>
        <div class="submenu" id="ug1Menu">
            <a href="ug1add.html">➕ Add Instrument</a>
            <a href="ug1view.php">👁️ View Instruments</a>
            <a href="ug1class.php">👨‍🎓 Class Usage</a>
            <a href="ug1_year.php">📊 Year Usage</a>
            
        </div>

        <!-- UG 2 LAB -->
        <div class="menu-title" onclick="toggleMenu('ug2Menu')">
            UG 2 LAB ▼
        </div>
        <div class="submenu" id="ug2Menu">
            <a href="ug2add.html">➕ Add Instrument</a>
            <a href="ug2view.php">👁️ View Instruments</a>
            <a href="ug2class.php">👨‍🎓 Class Usage</a>
            <a href="ug2_year.php">📊 Year Usage</a>
        
        </div>

    </div>

    <!-- PG LAB -->
    <div class="menu-title" onclick="toggleMenu('pgMenu')">
        PG LAB ▼
    </div>
    <div class="submenu" id="pgMenu">
        <a href="pgadd.html">➕ Add Instrument</a>
        <a href="pgview.php">👁️ View Instruments</a>
        <a href="pgclass.php">👨‍🎓 Class Usage</a>
        <a href="pg_year.php">📊 Year Usage</a>
        
    </div>

    <!-- STORE ROOM -->
    <div class="menu-title" onclick="toggleMenu('storeMenu')">
        STORE ROOM ▼
    </div>
    <div class="submenu" id="storeMenu">
        <a href="store_add.php">➕ Add Instrument</a>
        <a href="store_view.php">👁️ View Instruments</a>
    </div>

    <!-- FRIDGE ROOM -->
    <div class="menu-title" onclick="toggleMenu('fridgeMenu')">
        FRIDGE ROOM ▼
    </div>
    <div class="submenu" id="fridgeMenu">
        <a href="fridge_add.php">➕ Add Instrument</a>
        <a href="fridge_view.php">👁️ View Instruments</a>
    </div>

</div>

<!-- FORM -->
<div class="form-box">
<form method="POST" onsubmit="return validateForm()">

    <input type="text" id="cupboard" name="cupboard" placeholder="Cupboard Number" required>

    <input type="text" id="name" name="name" placeholder="Instrument Name" required>

    <input type="number" id="good" name="good" placeholder="Good Qty" required>

    <input type="number" id="bad" name="bad" placeholder="Bad Qty" required>

    <input type="number" id="discard" name="discard" placeholder="Discard Qty" required>

    <button name="submit">Add Instrument</button>

</form>
</div>

<!-- SCRIPT -->
<script>

/* SIDEBAR */
function sidebar(){
    let side=document.getElementById("side");
    side.style.left=(side.style.left=="0px")?"-260px":"0px";
}

function toggleMenu(id){
    let menu=document.getElementById(id);
    menu.style.display=(menu.style.display=="block")?"none":"block";
}

/* FORM VALIDATION */
function validateForm(){

    let cupboard = document.getElementById("cupboard").value.trim();
    let name = document.getElementById("name").value.trim();
    let good = document.getElementById("good").value;
    let bad = document.getElementById("bad").value;
    let discard = document.getElementById("discard").value;

    if(cupboard=="" || name === "" || good === "" || bad === "" || discard === ""){
        alert("All fields are required");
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