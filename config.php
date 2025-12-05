<?php
$host = "localhost";
$dbname = "contact_form";
$dbUser = "root";
$dbPass = "";

$conn = mysqli_connect($host, $dbUser, $dbPass, $dbname);

if (!$conn) {
    die("Database connection error: " . mysqli_connect_error());
}
?>