<?php
session_start();
include('conn.php');
if(!isset($_SESSION['username'])) header("Location: login.php");

if(isset($_POST['save'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];
    $position = $_POST['position'];
    $date_hired = $_POST['date_hired'];

    $stmt = $conn->prepare("INSERT INTO employees (name,email,phone,department,position,date_hired) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("ssssss",$name,$email,$phone,$department,$position,$date_hired);
    $stmt->execute();
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Employee</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h3>Add Employee</h3>
<form method="post">
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="phone" placeholder="Phone" required>
    <input type="text" name="department" placeholder="Department" required>
    <input type="text" name="position" placeholder="Position" required>
    <input type="date" name="date_hired" required>
    <button type="submit" name="save" class="btn-success">Save</button>
    <a href="index.php" class="btn-secondary">Back</a>
</form>
</div>
</body>
</html>
