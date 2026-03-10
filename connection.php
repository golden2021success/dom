<?php
// Database connection parameters
$servername = "localhost";
$username = "root"; // update if needed
$password = ""; // update if needed
$dbname = "dominionplus";

// Create connection (object-oriented)
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create connection (procedural)
$link = mysqli_connect($servername, $username, $password, $dbname);
if (!$link) {
    die("Connection failed: " . mysqli_connect_error());
}

// Optional: Uncomment to confirm connection
// echo "Connected successfully";
?>