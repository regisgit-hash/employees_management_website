<?php
session_start();
include('conn.php');
if(!isset($_SESSION['username'])) header("Location: login.php");

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM employees WHERE id=$id")->fetch_assoc();

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];
    $position = $_POST['position'];
    $date_hired = $_POST['date_hired'];

    $stmt = $conn->prepare("UPDATE employees SET name=?, email=?, phone=?, department=?, position=?, date_hired=? WHERE id=?");
    $stmt->bind_param("ssssssi",$name,$email,$phone,$department,$position,$date_hired,$id);
    $stmt->execute();
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Employee</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h3>Edit Employee</h3>
<form method="post">
    <input type="text" name="name" value="<?= $data['name'] ?>" required>
    <input type="email" name="email" value="<?= $data['email'] ?>" required>
    <input type="text" name="phone" value="<?= $data['phone'] ?>" required>
    <input type="text" name="department" value="<?= $data['department'] ?>" required>
    <input type="text" name="position" value="<?= $data['position'] ?>" required>
    <input type="date" name="date_hired" value="<?= $data['date_hired'] ?>" required>
    <button type="submit" name="update" class="btn-primary">Update</button>
    <a href="index.php" class="btn-secondary">Back</a>
</form>
</div>
</body>
</html>
