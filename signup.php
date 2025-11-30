<?php
session_start();
include('conn.php');

if(isset($_POST['signup'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if($password !== $confirm){
        $error = "Passwords do not match!";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
        $stmt->bind_param("s",$username);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $error = "Username already exists!";
        } else {
            $hashed = hash('sha256', $password);
            $stmt = $conn->prepare("INSERT INTO users (username,password) VALUES (?,?)");
            $stmt->bind_param("ss",$username,$hashed);
            $stmt->execute();
            header("Location: login.php?signup=success");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sign Up - Employee Management</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h3>Sign Up</h3>
    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm" placeholder="Confirm Password" required>
        <button type="submit" name="signup" class="btn-success">Sign Up</button>
        <a href="login.php" class="btn-secondary">Back to Login</a>
    </form>
</div>
</body>
</html>
