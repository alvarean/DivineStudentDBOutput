<?php
include 'db.php';

if(isset($_POST['save'])){

    $plate = $_POST['plate_number'];
    $type = $_POST['vehicle_type'];
    $fee = $_POST['toll_fee'];

    mysqli_query($conn,
    "INSERT INTO toll_records
    (plate_number, vehicle_type, toll_fee)

    VALUES

    ('$plate','$type','$fee')");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Vehicle</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Add Vehicle Entry</h2>

<form method="POST">

<input type="text"
       name="plate_number"
       placeholder="Plate Number"
       required>

<select name="vehicle_type" required>

<option value="">Select Vehicle</option>

<option>Car</option>
<option>Bus</option>
<option>Truck</option>
<option>Motorcycle</option>

</select>

<input type="number"
       step="0.01"
       name="toll_fee"
       placeholder="Toll Fee"
       required>

<button type="submit"
        name="save">
        Save
</button>

</form>

</div>

</body>
</html>