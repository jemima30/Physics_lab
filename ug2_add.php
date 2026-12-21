<?php
$conn = new mysqli("localhost","root","","physics_lab");

// CHECK CONNECTION
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

/* CHECK IF FORM IS SUBMITTED */
if(isset($_POST['save'])){

    // GET VALUES
    $inst     = trim($_POST['inst']);
    $cat      = trim($_POST['cat']);
    $good     = (int)$_POST['good_qty'];
    $bad      = (int)$_POST['bad_qty'];
    $discard  = (int)$_POST['discard_qty'];
    $used_by  = trim($_POST['used_by']);
    $acyear   = trim($_POST['acyear']);

    // CALCULATE TOTAL
    $total = $good + $bad + $discard;

    /* VALIDATION */
    if($inst=="" || $cat=="" || $used_by=="" || $acyear==""){
        echo "<script>alert('All fields are required!');</script>";
        echo "<script>window.history.back();</script>";
        exit();
    }

    /* PREPARE QUERY (FIXED) */
    $stmt = $conn->prepare(
        "INSERT INTO ug1_instruments
        (instrument_name, category, good_qty, bad_qty, discard_qty, quantity, used_by, academic_year)
        VALUES (?,?,?,?,?,?,?,?)"
    );

    if(!$stmt){
        die("Prepare Failed: " . $conn->error);
    }

    /* BIND VALUES (FIXED) */
    $stmt->bind_param(
        "ssiiiiss",
        $inst,
        $cat,
        $good,
        $bad,
        $discard,
        $total,
        $used_by,
        $acyear
    );

    /* EXECUTE */
    if ($stmt->execute()) {
        echo "<script>alert('Instrument Added Successfully');</script>";
        echo "<script>window.location.href='ug2add.html';</script>";
    } else {
        echo "<script>alert('Error: ".$stmt->error."');</script>";
    }

    $stmt->close();
}

$conn->close();
?>