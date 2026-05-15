<?php
session_start();
$conn = new mysqli("localhost", "root", "", "velvetvogue");

if(isset($_POST['register'])){

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->query("SELECT * FROM users WHERE email='$email'");

    if($check->num_rows > 0){
        $error = "Email already exists!";
    } else {

        $conn->query("INSERT INTO users (username,email,password)
                      VALUES ('$username','$email','$password')");

        $_SESSION['user'] = $username;
        header("Location: homepage.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Register</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">

<div class="auth-card">
    <h2>Create Account</h2>

    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="register" class="auth-btn">Register</button>
    </form>

    <p class="auth-footer">
        Already have account? <a href="user_login.php">Login</a>
    </p>
</div>

</body>
</html>