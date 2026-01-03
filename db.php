<?php
$servername = "localhost";
$username = "root";
$password = "root";  // MAMP default
$dbname = "workshop7";  // Replace with your DB name from Part 1
$port = 8889;  // MAMP MySQL default

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
