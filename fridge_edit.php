<?php
$conn = new mysqli("localhost","root","","physics_lab");

$id = $_GET['id'];

/* FETCH DATA */
$result = $conn->query("SELECT * FROM fridge_instruments WHERE id=$id");
$row = $result->fetch_assoc();

/* UPDATE */
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $cat = $_POST['category'];
    $qty = $_POST['qty'];

    $conn->query("UPDATE fridge_instruments 
                  SET instrument_name='$name',
                      category='$cat',
                      quantity='$qty'
                  WHERE id=$id");

    // SUCCESS MESSAGE + REDIRECT
    echo "<script>
            alert('Updated Successfully');
            window.location='fridge_view.php';
          </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Instrument</title>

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
}

/* FORM BOX */
.form-box{
    width:400px;
    margin:80px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 4px 12px rgba(0,0,0,0.2);
}

/* INPUT */
input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:5px;
    border:1px solid #ccc;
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
    <h2>EDIT FRIDGE INSTRUMENT</h2>
</div>

<!-- FORM -->
<div class="form-box">
<form method="POST">

    <input type="text" name="name" value="<?= $row['instrument_name'] ?>" required>

    <input type="text" name="category" value="<?= $row['category'] ?>" required>

    <input type="number" name="qty" value="<?= $row['quantity'] ?>" required>

    <button name="update">Update Instrument</button>

</form>
</div>

</body>
</html>