<?php
include 'db.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT * FROM toll_records WHERE id=$id"));

if(isset($_POST['update'])){

    $plate = $_POST['plate_number'];
    $type = $_POST['vehicle_type'];
    $fee = $_POST['toll_fee'];

    mysqli_query($conn,
    "UPDATE toll_records SET

    plate_number='$plate',
    vehicle_type='$type',
    toll_fee='$fee'

    WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Record</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Edit Vehicle</h2>

<form method="POST">

<input type="text"
       name="plate_number"
       value="<?php echo $data['plate_number']; ?>"
       required>

<input type="text"
       name="vehicle_type"
       value="<?php echo $data['vehicle_type']; ?>"
       required>

<input type="number"
       step="0.01"
       name="toll_fee"
       value="<?php echo $data['toll_fee']; ?>"
       required>

<button type="submit"
        name="update">
        Update
</button>

</form>

</div>

</body>
</html>