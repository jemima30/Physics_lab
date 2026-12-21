<?php
$conn = new mysqli("localhost","root","","physics_lab");

if($conn->connect_error){
    die("Connection Failed");
}

if(isset($_POST['submit'])){

    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $qty = $_POST['qty'];

    /* ===== VALIDATION ===== */
    if($name == "" || $category == "" || $qty == ""){
        echo "<script>alert('All fields are required');</script>";
    }
    elseif(!is_numeric($qty)){
        echo "<script>alert('Quantity must be a number');</script>";
    }
    elseif($qty < 0){
        echo "<script>alert('Quantity cannot be negative');</script>";
    }
    elseif(is_numeric($name) || is_numeric($category)){
        echo "<script>alert('Name/Category cannot be only numbers');</script>";
    }
    else{

        $sql = "INSERT INTO fridge_instruments 
                (instrument_name, category, quantity)
                VALUES ('$name','$category','$qty')";

        if($conn->query($sql)){
            echo "<script>
                    alert('Instrument Added Successfully');
                    window.location.href='fridge_add.php';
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
<title>Fridge Add</title>
<link rel="stylesheet" href="sidebar.css">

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
    position:fixed;
    width:100%;
    top:0;
}

.form-box{
    width:400px;
    margin:120px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.2);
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

<!-- HEADER -->
<div class="head">
    <span class="menubar" onclick="sidebar()">☰</span>
    <h2>FRIDGE ROOM - ADD</h2>
</div>

<!-- SIDEBAR -->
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

    <input type="text" name="name" id="name"
        placeholder="Instrument Name" required>

    <input type="text" name="category" id="category"
        placeholder="Category" required>

    <input type="number" name="qty" id="qty"
        placeholder="Quantity" min="0" required>

    <button name="submit">Add Instrument</button>

</form>
</div>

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

    let name = document.getElementById("name").value.trim();
    let category = document.getElementById("category").value.trim();
    let qty = document.getElementById("qty").value;

    if(name === "" || category === "" || qty === ""){
        alert("All fields are required");
        return false;
    }

    if(!isNaN(name) || !isNaN(category)){
        alert("Name and Category cannot be only numbers");
        return false;
    }

    if(qty < 0){
        alert("Quantity cannot be negative");
        return false;
    }

    return true;
}
</script>

</body>
</html>