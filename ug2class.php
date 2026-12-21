<?php
$conn = new mysqli("localhost","root","","physics_lab");
if($conn->connect_error){
    die("DB Connection Failed");
}

/* grand total quantity */
$totalSql = "SELECT SUM(quantity) AS total FROM ug1_instruments";
$totalRes = $conn->query($totalSql);
$totalRow = $totalRes->fetch_assoc();
$grandTotal = $totalRow['total'];

/* class wise usage */
$sql = "
SELECT 
    used_by AS class_year,
    COUNT(id) AS instrument_count,
    SUM(quantity) AS total_quantity
FROM ug1_instruments
GROUP BY used_by
ORDER BY used_by
";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>UG Class Wise Usage</title>
    <link rel="stylesheet" href="class.css">
    <link rel="stylesheet" href="sidebar.css">
</head>
<body>

<!-- ===== TOP HEADER ===== -->
<div class="top-header">
    <span class="openbtn" onclick="sidebar()">☰</span>
    <span class="header-title">UG – Class Wise Equipment Usage</span>
</div>


<!-- ===== SIDEBAR ===== -->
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


<!-- ===== MAIN CONTENT ===== -->
<div class="main">
    <div class="container">
        <table>
            <tr>
                <th>S.No</th>
                <th>Class</th>
                <th>No. of Instruments</th>
                <th>Total Quantity Used</th>
                <th>Usage %</th>
            </tr>
            <?php
            $i = 1;
            while($row = $result->fetch_assoc()){
                $percentage = ($grandTotal > 0)
                    ? round(($row['total_quantity'] / $grandTotal) * 100, 2)
                    : 0;

                echo "<tr>
                    <td>{$i}</td>
                    <td>{$row['class_year']}</td>
                    <td>{$row['instrument_count']}</td>
                    <td>{$row['total_quantity']}</td>
                    <td>{$percentage}%</td>
                </tr>";
                $i++;
            }
            ?>
        </table>
    </div>
</div>

<!-- ===== JAVASCRIPT ===== -->
<script>
function sidebar(){
    let s = document.getElementById("side");
    let m = document.querySelector(".main");

    if(s.style.left === "0px"){
        s.style.left = "-260px";
        if(m) m.style.marginLeft = "0";
    }else{
        s.style.left = "0px";
        if(m) m.style.marginLeft = "260px";
    }
}

function toggleMenu(id){
    let m = document.getElementById(id);
    m.style.display = (m.style.display === "block") ? "none" : "block";
}
</script>

</body>
</html>
