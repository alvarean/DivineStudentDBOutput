<?php
include 'db.php';

$id = $_GET['id'];

mysqli_query($conn,
"DELETE FROM toll_records WHERE id=$id");

header("Location: index.php");
?>