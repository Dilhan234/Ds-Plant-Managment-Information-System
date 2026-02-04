<?php
$conn = mysqli_connect("localhost:3307", "root", "", "ds plant managment information system");

if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}
?>
