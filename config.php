<?php
$servername = "localhost";
$username = "root";   // XAMPP default username
$password = "";       // XAMPP default password
$dbname = "green_nursery";  // Your new database name

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
