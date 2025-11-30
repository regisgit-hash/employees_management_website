<?php
session_start();
include('conn.php');

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if($user){
        if(hash('sha256', $password) === $user['password']){
            $_SESSION['username'] = $username;
            setcookie("username", $username, time() + 3600, "/");
            header("Location: index.php");
            exit();
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "Username not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - Employee Management</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h3>Login</h3>

    <?php 
    if(isset($error)) echo "<div class='alert alert-danger'>$error</div>";
    if(isset($_GET['signup']) && $_GET['signup'] === 'success'){
        echo "<div class='alert alert-success'>Signup successful! Please login.</div>";
    }
    ?>

    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login" class="btn-success">Login</button>
    </form>

    <p style="text-align:center; margin-top:15px;">
        Don't have an account? <a href="signup.php">Sign Up</a>
    </p>
</div>
</body>
</html>
