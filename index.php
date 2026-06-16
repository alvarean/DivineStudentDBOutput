<?php
include 'db.php';

$result = mysqli_query($conn, "SELECT * FROM toll_records");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Toll Gate Management System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h1>Toll Gate Management System</h1>

<a href="add.php" class="btn">Add Vehicle</a>

<table>

<tr>
    <th>ID</th>
    <th>Plate Number</th>
    <th>Vehicle Type</th>
    <th>Toll Fee</th>
    <th>Date Passed</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['plate_number']; ?></td>
    <td><?php echo $row['vehicle_type']; ?></td>
    <td><?php echo $row['toll_fee']; ?></td>
    <td><?php echo $row['date_passed']; ?></td>

    <td>
        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>

        |

        <a href="delete.php?id=<?php echo $row['id']; ?>"
           onclick="return confirm('Delete this record?')">
           Delete
        </a>
    </td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>