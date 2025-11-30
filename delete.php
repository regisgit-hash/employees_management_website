<?php
session_start();
include('conn.php');
if(!isset($_SESSION['username'])) header("Location: login.php");

$id = $_GET['id'];
$conn->query("DELETE FROM employees WHERE id=$id");
header("Location: index.php");
?>
