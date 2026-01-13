<?php
$conn = mysqli_connect("localhost", "root", "", "aid_systems");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>