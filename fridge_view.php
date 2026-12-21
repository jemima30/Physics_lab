<?php
$conn = new mysqli("localhost","root","","physics_lab");

$search = "";

if(isset($_GET['search'])){
    $search = $_GET['search'];
    $sql = "SELECT * FROM fridge_instruments 
            WHERE instrument_name LIKE '%$search%'";
}else{
    $sql = "SELECT * FROM fridge_instruments";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Fridge View</title>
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

.container{
    width:90%;
    margin:100px auto;
}

input{
    padding:10px;
    width:300px;
}

button{
    padding:10px;
    background:#000080;
    color:white;
    border:none;
}

/* TABLE */
table{
    width:100%;
    border-collapse: collapse;
    margin-top:20px;
    background:white;
}

th,td{
    padding:12px;
    border:1px solid #ddd;
    text-align:center;
}

th{
    background:#000080;
    color:white;
}

/* ACTION BUTTONS */
.edit-btn{
    background:green;
    color:white;
    padding:5px 10px;
    text-decoration:none;
    border-radius:4px;
}

.del-btn{
    background:red;
    color:white;
    padding:5px 10px;
    text-decoration:none;
    border-radius:4px;
}
</style>

</head>

<body>

<!-- HEADER -->
<div class="head">
    <span class="menubar" onclick="sidebar()">☰</span>
    <h2>FRIDGE ROOM - VIEW</h2>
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
<div class="container">

<!-- SEARCH -->
<form method="GET">
    <input type="text" name="search" placeholder="Search Instrument..." value="<?= $search ?>">
    <button type="submit">Search</button>
</form>

<!-- TABLE -->
<table>
<tr>
    <th>ID</th>
    <th>Instrument</th>
    <th>Category</th>
    <th>Quantity</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['instrument_name'] ?></td>
    <td><?= $row['category'] ?></td>
    <td><?= $row['quantity'] ?></td>

    <td>
        <a class="edit-btn" href="fridge_edit.php?id=<?= $row['id'] ?>">Edit</a>

        <a class="del-btn" 
           href="fridge_delete.php?id=<?= $row['id'] ?>" 
           onclick="return confirm('Are you sure to delete?')">
           Delete
        </a>
    </td>
</tr>
<?php } ?>

</table>

</div>

<script>
function sidebar(){
    let side=document.getElementById("side");
    side.style.left=(side.style.left=="0px")?"-260px":"0px";
}

function toggleMenu(id){
    let menu=document.getElementById(id);
    menu.style.display=(menu.style.display=="block")?"none":"block";
}
</script>

</body>
</html>