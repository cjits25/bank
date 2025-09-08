<?php
$host = "db";  // service name from docker-compose.yml (NOT localhost)
$user = "root";
$password = "";  // empty password
$dbname = "bank_management_system";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
session_start();
?>