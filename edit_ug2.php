<?php
session_start();

/* DB CONNECTION */
$conn = mysqli_connect("localhost", "root", "", "physics_lab");
if (!$conn) {
    die("DB Connection Failed");
}

/* CHECK ID */
if (!isset($_GET['id'])) {
    header("Location: ug2view.php");
    exit();
}

$id = intval($_GET['id']);

/* USED BY LIST */
$usedByList = [
    "I UG","II UG","III UG","I UG & II UG","I UG & III UG",
    "II UG & III UG","I, II & III UG","Not Used",
    "Allied","I UG & Allied","II UG & Allied",
    "III UG & Allied","For Project","All"
];

/* UPDATE LOGIC */
if (isset($_POST['update'])) {

    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $good     = intval($_POST['good']);
    $bad      = intval($_POST['bad']);
    $discard  = intval($_POST['discard']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $used_by  = mysqli_real_escape_string($conn, $_POST['used_by']);
    $year     = mysqli_real_escape_string($conn, $_POST['academic_year']);

    $query = "UPDATE ug1_instruments SET
                instrument_name = '$name',
                good_qty = $good,
                bad_qty = $bad,
                discard_qty = $discard,
                category = '$category',
                used_by = '$used_by',
                academic_year = '$year'
              WHERE id = $id";

    mysqli_query($conn, $query);

    header("Location: ug2view.php");
    exit();
}

/* FETCH DATA */
$res = mysqli_query($conn, "SELECT * FROM ug1_instruments WHERE id = $id");
$row = mysqli_fetch_assoc($res);

if (!$row) {
    header("Location: ug2view.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit UG Instrument</title>
    <link rel="stylesheet" href="edit.css">
</head>
<body>

<div class="edit-container">
    <h2>Edit UG Instrument</h2>

    <form method="POST">

        <!-- ✅ ID -->
        <div class="form-group">
            <label>Instrument ID</label>
            <input type="number"
                   value="<?= $row['id'] ?>"
                   readonly>
        </div>

        <div class="form-group">
            <label>Instrument Name</label>
            <input type="text" name="name"
                   value="<?= htmlspecialchars($row['instrument_name']) ?>" required>
        </div>

        <div class="form-group">
            <label>Good Quantity</label>
            <input type="number" name="good"
                   value="<?= $row['good_qty'] ?>" required>
        </div>

        <div class="form-group">
            <label>Bad Quantity</label>
            <input type="number" name="bad"
                   value="<?= $row['bad_qty'] ?>" required>
        </div>

        <div class="form-group">
            <label>Discard Quantity</label>
            <input type="number" name="discard"
                   value="<?= $row['discard_qty'] ?>" required>
        </div>

        <div class="form-group">
            <label>Category</label>
            <input type="text" name="category"
                   value="<?= htmlspecialchars($row['category']) ?>" required>
        </div>

        <div class="form-group">
            <label>Used By</label>
            <select name="used_by" required>
                <option value="">--Select--</option>
                <?php
                foreach ($usedByList as $label) {
                    $sel = ($row['used_by'] == $label) ? "selected" : "";
                    echo "<option value='$label' $sel>$label</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Academic Year</label>
            <input type="text" name="academic_year"
                   value="<?= htmlspecialchars($row['academic_year']) ?>" required>
        </div>

        <div class="form-actions">
            <button type="submit" name="update">Update</button>
            <a href="ug2view.php">Cancel</a>
        </div>

    </form>
</div>

</body>
</html>