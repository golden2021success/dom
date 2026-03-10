<?php
// Connect to MySQLi database
$db = new mysqli('localhost', 'root', '', 'dominionplus');
if ($db->connect_error) {
    die('Connection failed: ' . $db->connect_error);
}
// Create student_bios_tb table
$sql = "CREATE TABLE IF NOT EXISTS student_records_tb (
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    middlename VARCHAR(100),
    matric VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    profile_pic VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;";
if ($db->query($sql) === TRUE) {
    echo 'Table student_bios_tb created successfully.';
} else {
    echo 'Error creating table: ' . $db->error;
}
$db->close();
?>