<?php
session_start();

/* SESSION CHECK */
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

/* DB CONNECTION */
$conn = new mysqli("localhost","root","","physics_lab");
if($conn->connect_error){
    die("DB Connection Failed");
}

/* ================= TOTAL INSTRUMENTS ================= */

/* UG LAB 1 */
$ug1_total = $conn->query("SELECT SUM(quantity) AS total FROM ug_instruments")->fetch_assoc()['total'] ?? 0;

/* UG LAB 2 */
$ug2_total = $conn->query("SELECT SUM(quantity) AS total FROM ug1_instruments")->fetch_assoc()['total'] ?? 0;

/* PG LAB */
$pg_total = $conn->query("SELECT SUM(quantity) AS total FROM pg_instruments")->fetch_assoc()['total'] ?? 0;

/* STORE ROOM */
$store_total = $conn->query("SELECT SUM(good_qty + bad_qty + discard_qty) AS total FROM store_instruments")->fetch_assoc()['total'] ?? 0;

/* FRIDGE ROOM */
$fridge_total = $conn->query("SELECT SUM(quantity) AS total FROM fridge_instruments")->fetch_assoc()['total'] ?? 0;



/* ================= MAINTENANCE (BAD) ================= */

$ug1_bad = $conn->query("SELECT SUM(bad_qty) AS total FROM ug_instruments")->fetch_assoc()['total'] ?? 0;

$ug2_bad = $conn->query("SELECT SUM(bad_qty) AS total FROM ug1_instruments")->fetch_assoc()['total'] ?? 0;

$pg_bad = $conn->query("SELECT SUM(bad_qty) AS total FROM pg_instruments")->fetch_assoc()['total'] ?? 0;

$store_bad = $conn->query("SELECT SUM(bad_qty) AS total FROM store_instruments")->fetch_assoc()['total'] ?? 0;


/* ================= DISCARDED ================= */

$ug1_discard = $conn->query("SELECT SUM(discard_qty) AS total FROM ug_instruments")->fetch_assoc()['total'] ?? 0;

$ug2_discard = $conn->query("SELECT SUM(discard_qty) AS total FROM ug1_instruments")->fetch_assoc()['total'] ?? 0;

$pg_discard = $conn->query("SELECT SUM(discard_qty) AS total FROM pg_instruments")->fetch_assoc()['total'] ?? 0;

$store_discard = $conn->query("SELECT SUM(discard_qty) AS total FROM store_instruments")->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Physics Lab Maintenance</title>
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="sidebar.css">
</head>

<body>

<!-- HEADER -->
<div class="head">
    <span class="menubar" onclick="sidebar()">☰</span>

    <h1>Physics Lab Instrument Maintaining System</h1>

    <div class="logout">
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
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

</div><!-- SIDEBAR -->


<!-- CONTENT -->
<div class="content">
    <h2>Dashboard</h2>
    <p>Welcome to Physics Lab Maintenance System</p>

   <section class="cards">

<!-- TOTAL -->
<div class="card">
    <h3>UG 1 Total</h3>
    <p class="number"><?= $ug1_total ?></p>
</div>

<div class="card">
    <h3>UG 2 Total</h3>
    <p class="number"><?= $ug2_total ?></p>
</div>

<div class="card">
    <h3>PG Total</h3>
    <p class="number"><?= $pg_total ?></p>
</div>

<div class="card">
    <h3>Store Total</h3>
    <p class="number"><?= $store_total ?></p>
</div>

<div class="card">
    <h3>Fridge Total</h3>
    <p class="number"><?= $fridge_total ?></p>
</div>


<!-- MAINTENANCE -->
<div class="card">
    <h3>UG1 Repair</h3>
    <p class="number"><?= $ug1_bad ?></p>
</div>

<div class="card">
    <h3>UG2 Repair</h3>
    <p class="number"><?= $ug2_bad ?></p>
</div>

<div class="card">
    <h3>PG Repair</h3>
    <p class="number"><?= $pg_bad ?></p>
</div>

<div class="card">
    <h3>Store Repair</h3>
    <p class="number"><?= $store_bad ?></p>
</div>


<!-- DISCARDED -->
<div class="card">
    <h3>UG1 Discard</h3>
    <p class="number"><?= $ug1_discard ?></p>
</div>

<div class="card">
    <h3>UG2 Discard</h3>
    <p class="number"><?= $ug2_discard ?></p>
</div>

<div class="card">
    <h3>PG Discard</h3>
    <p class="number"><?= $pg_discard ?></p>
</div>

<div class="card">
    <h3>Store Discard</h3>
    <p class="number"><?= $store_discard ?></p>
</div>

</section>
</div>

<script>
function sidebar() {
    var side = document.getElementById("side");
    side.style.left = (side.style.left === "0px") ? "-260px" : "0px";
}

function toggleMenu(id) {
    var menu = document.getElementById(id);
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
}
</script>

</body>
</html>