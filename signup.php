<?php
include 'connect.php';
   
   if(isset($_POST['register'])){
    $email = $_POST['username'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users (email, password, role)
             VALUES ('$email', '$password', 0)";

     $result = mysqli_query($conn,$sql);
     if($result) {
        header("Location:login.php");
    } else {
        mysqli_error($conn);
    }
   }




?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./CSS/style.css">
</head>
<body class = "sign">
   
     <h1>Signup</h1>
    <form action="" method = "POST">
        <div class="signup">
            <h2>Sign up</h2>
            <label for="username"><b>Username</b></label>
            <input type="email" placeholder="Enter Username" name="username" required>
            <br>
            <label for="password"><b>Password</b></label>
            <input type="password" placeholder="Enter Password" name="password" required>
            <br>
            <button type="submit" name="register">Register </button>

            <p>Already have an account? <a class="reg-link" href="login.php"> Login Here </a></p>
        </div>
    </form>
</body>
</html>