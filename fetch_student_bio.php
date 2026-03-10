<?php
header('Content-Type: application/json');
$db = new mysqli('localhost', 'root', '', 'dominionplus');
if ($db->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}
$matric = isset($_GET['matric']) ? $db->real_escape_string($_GET['matric']) : '';
if (!$matric) {
    http_response_code(400);
    echo json_encode(['error' => 'Matric number required']);
    exit;
}
$sql = "SELECT firstname, lastname, middlename, matric, email, profile_pic FROM student_bios_tb WHERE matric='$matric' LIMIT 1";
$result = $db->query($sql);
if ($result && $result->num_rows > 0) {
    echo json_encode($result->fetch_assoc());
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Student not found']);
}
$db->close();
?>