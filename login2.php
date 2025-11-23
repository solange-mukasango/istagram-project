<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instagram Style Login</title>
    <style>
        .google-btn {
    width: 100%;
    padding: 12px;
    background: white;
    border: 1px solid #dbdbdb;
    border-radius: 12px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    display: flex;
    justify-content: center;
    align-items: center;
    background-color:blue;
}
.google-icon {
    width: 40px;
    margin-right: 20px;
       border-radius: 12px;
}
    </style>
    <link rel="stylesheet" href="style2.css">
</head>
<body>

<div class="container">
    <h1 class="logo">Instagram</h1>

    <form action="" method="POST" class="login-box">

        <input type="text" name="username" placeholder="Mobile number or Email" required>

        <input type="password" name="password" placeholder="Password" required>

        <input type="submit" name="login" value="Login" class="btn-login">

        <div class="divider">
            <span></span>
            <p>OR</p>
            <span></span>
        </div>

        <button type="button" class="google-btn">
            <img src="goo.png" alt="G" class="google-icon">
            Login with Google
        </button>

    </form>

    <p class="signup">Don't have an account? <a href="account2.php">Sign up</a></p>
</div>

</body>
</html>

<?php
include_once 'connection.php';
session_start();

if (isset($_POST['login'])) {

    $b = $_POST['username'];
    $d = $_POST['password'];

    $query = mysqli_query($con, "SELECT * FROM user2 WHERE username='$b' AND password='$d'");

    if (mysqli_num_rows($query) > 0) {
        $_SESSION['username'] = $b;
        $_SESSION['password'] = $d;
        header("location:index.php");
    } else {
        echo "Incorrect username or password";
    }
}
?>
