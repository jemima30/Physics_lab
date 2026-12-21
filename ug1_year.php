<?php
$conn = new mysqli("localhost","root","","physics_lab");

if($conn->connect_error){
    die("Connection Failed");
}

/* YEAR WISE REPORT QUERY */
$sql = "
SELECT
    instrument_name,
    academic_year,
    SUM(quantity - discard_qty) AS used_qty,
    SUM(discard_qty) AS discard_qty
FROM ug_instruments
GROUP BY instrument_name, academic_year
ORDER BY academic_year DESC
";

$result = mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>UG LAB-1 Year Wise Usage Report</title>
<link rel="stylesheet" href="sidebar.css">
<link rel="stylesheet" href="year.css">
</head><body><!-- ===== HEADER ===== --><div class="head">
    <div class="head">
        <span class="menubar" onclick="sidebar()">☰</span>
        <div class="page-title">UG LAB-1 YEAR WISE USAGE – VIEW</div>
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

</div><!-- SIDEBAR -->


</div><!-- ===== MAIN CONTENT ===== --><div class="main-content"><!-- ACTION BUTTON -->
<div class="action-bar">
    <button onclick="window.print()">Print</button>
    <button onclick="exportTable()">Export</button>
</div>

<!-- TABLE -->
<div class="table-box">
    <div class="table-scroll">

        <table>

            <thead>
                <tr>
                    <th>Instrument</th>
                    <th>Academic Year</th>
                    <th>Used Qty</th>
                    <th>Discard Qty</th>
                </tr>
            </thead>

            <tbody>

            <?php while($row=mysqli_fetch_assoc($result)){ ?>

            <tr>
                <td><?= $row['instrument_name'] ?></td>
                <td><?= $row['academic_year'] ?></td>
                <td><?= $row['used_qty'] ?></td>
                <td><?= $row['discard_qty'] ?></td>
            </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>
</div>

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
function exportTable(){

    let table = document.querySelector("table");
    let html = table.outerHTML;

    let url = 'data:application/vnd.ms-excel,' + escape(html);

    let link = document.createElement("a");
    link.href = url;
    link.download = "UGlab1_Year_Report.xls";

    link.click();
}
</script>
</body>
</html>