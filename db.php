<?php
// db.php - Database connection for HavenStay
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'havenstay';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
// echo 'Connected successfully'; // Uncomment for testing
?>
