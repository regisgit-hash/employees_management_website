<?php
$servername = "localhost";
$username = "root";
$password = ""; // Put your MySQL password here
$dbname = "employee_management";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
