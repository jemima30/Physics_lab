<!DOCTYPE html>
<html>
<head>
    <title>UG LAB2 Instruments</title>
    <link rel="stylesheet" href="view.css">
    <link rel="stylesheet" href="sidebar.css">
</head>

<body>
<?php
$conn = mysqli_connect("localhost","root","","physics_lab");
if(!$conn){
    die("DB Connection Failed");
}

$category = $_GET['category'] ?? "";
$used_by = $_GET['used_by'] ?? "";
$academic_year = $_GET['academic_year'] ?? "";
$search = $_GET['search'] ?? "";

$query = "SELECT *,
          (good_qty + bad_qty + discard_qty) AS total_qty
          FROM ug1_instruments WHERE 1";

if($category!="")      $query.=" AND category='$category'";
if($used_by!="")       $query.=" AND used_by='$used_by'";
if($academic_year!="") $query.=" AND academic_year='$academic_year'";
if($search!="")        $query.=" AND instrument_name LIKE '%$search%'";

$res = mysqli_query($conn,$query);
?>
<!-- ===== HEADER ===== -->
<div class="header">
    <span class="menubar" onclick="sidebar()">☰</span>
    <h1>UG LAB-2 Instrument View</h1>
    <div class="top-actions">
        <button onclick="printTable()">🖨️ Print</button>
        <button onclick="exportPDF()">📄 Export PDF</button>
    </div>
</div>

<!-- ===== FILTERS ===== -->
<div class="filters-container">
<form method="GET" class="filter-box">

    <select name="category">
        <option value="">Category</option>
        <?php
        $c=mysqli_query($conn,"SELECT DISTINCT category FROM ug1_instruments");
        while($r=mysqli_fetch_assoc($c)){
            $sel=($r['category']==$category)?"selected":"";
            echo "<option $sel>{$r['category']}</option>";
        }
        ?>
    </select>

    <select name="used_by">
    <option value="">Used By</option>
    <?php
    $u=mysqli_query($conn,"SELECT DISTINCT used_by FROM ug1_instruments");
    while($ur=mysqli_fetch_assoc($u)){
        $sel=($ur['used_by']==$used_by)?"selected":"";
        echo "<option $sel>{$ur['used_by']}</option>";
    }
    ?>
</select>

    <select name="academic_year">
        <option value="">Academic Year</option>
        <?php
        $y=mysqli_query($conn,"SELECT DISTINCT academic_year FROM ug1_instruments");
        while($yr=mysqli_fetch_assoc($y)){
            $sel=($yr['academic_year']==$academic_year)?"selected":"";
            echo "<option $sel>{$yr['academic_year']}</option>";
        }
        ?>
    </select>

    <input type="text" name="search" placeholder="Search Instrument" value="<?=htmlspecialchars($search)?>">
    <button type="submit">Filter</button>
</form>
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


<!-- ===== TABLE ===== -->
<div class="content">
<div class="table-wrapper">
<table>
<tr>
    <th>ID</th>
    <th>Instrument</th>
    <th>Good</th>
    <th>Bad</th>
    <th>Discard</th>
    <th>Total</th>
    <th>Category</th>
    <th>Used By</th>
    <th>Academic Year</th>
    <th>Action</th>
</tr>

<?php
$i = 1;

if(mysqli_num_rows($res) > 0){

while($row = mysqli_fetch_assoc($res)){
    echo "<tr>";

    echo "<td>".$i++."</td>";   // Serial Number

    echo "<td>".$row['instrument_name']."</td>";
    echo "<td>".$row['good_qty']."</td>";
    echo "<td>".$row['bad_qty']."</td>";
    echo "<td>".$row['discard_qty']."</td>";
    echo "<td><b>".$row['total_qty']."</b></td>"; // use calculated field
    echo "<td>".$row['category']."</td>";
    echo "<td>".strtoupper($row['used_by'])."</td>";
    echo "<td>".$row['academic_year']."</td>";

    // ✅ ACTION BUTTONS (INSIDE LOOP)
    echo "<td>
            <button class='edit' 
            onclick=\"location.href='edit_ug2.php?id=".$row['id']."'\">Edit</button>

            <button class='delete' 
            onclick=\"if(confirm('Delete this record?')) 
            location.href='delete_ug2.php?id=".$row['id']."'\">Delete</button>
          </td>";

    echo "</tr>";
}

} else {
    echo "<tr><td colspan='10'>No Records Found</td></tr>";
}
?>
</table>
</div>
</div>



<!-- ===== JAVASCRIPT ===== -->
<script>
function sidebar(){
    let s=document.getElementById("side");
    s.style.left=(s.style.left==="0px")?"-260px":"0px";
}
function toggleMenu(id){
    let m=document.getElementById(id);
    m.style.display=(m.style.display==="block")?"none":"block";
}
function printTable(){ window.print(); }

function exportPDF(){
    const urlParams = new URLSearchParams(window.location.search);
    const category = urlParams.get('category') || 'All';
    const condition = urlParams.get('condition') || 'All';
    const usedBy = urlParams.get('used_by') || 'All';
    
    const printWindow = window.open('', '_blank');
    const tableHTML = document.querySelector('.table-wrapper').outerHTML;
    
    const headerHTML = `
        <html>
        <head>
        <title>UG Instruments Report</title>
        <link rel="stylesheet" href="pdfstyle.css" type="text/css">
        </head>
        <body>
            <div class="report-header"><h1>UG Instruments Inventory Report</h1></div>
            <div class="filter-summary"><strong>Filters:</strong> Category: ${category} | Condition: ${condition} | Used By: ${usedBy}</div>
            ${tableHTML}
            <div class="report-footer">Generated on ${new Date().toLocaleDateString()} | Physics Lab Inventory System</div>
        </body></html>
    `;
    
    printWindow.document.write(headerHTML);
    printWindow.document.close();
    setTimeout(() => {
        printWindow.focus();
        printWindow.print();
        setTimeout(() => printWindow.close(), 1000);
    }, 500);
}
</script>
</body>
</html>
