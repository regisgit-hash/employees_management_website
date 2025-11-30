<?php
session_start();
include('conn.php');
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
$result = $conn->query("SELECT * FROM employees");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard - Employee Management</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    Employee Management | Hello, <?= $_SESSION['username'] ?>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <a href="add.php" class="btn-success">Add Employee</a>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Name</th><th>Email</th><th>Phone</th>
                <th>Department</th><th>Position</th><th>Date Hired</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['phone'] ?></td>
                <td><?= $row['department'] ?></td>
                <td><?= $row['position'] ?></td>
                <td><?= $row['date_hired'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn-primary">Edit</a>
                    <a href="delete.php?id=<?= $row['id'] ?>" class="btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
