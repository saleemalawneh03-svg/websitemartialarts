<?php
   
  include 'connect.php';


   session_start();
   if(isset($_POST['login'])) {
    $email = $_POST['username'];
    $password = $_POST['password'];


    $sql = "SELECT * FROM users where email = '$email' and password = '$password'";
    $result = mysqli_query($conn, $sql);
    $count = mysqli_num_rows($result);
    
    if($count == 1){
        $data = mysqli_fetch_array($result);
        $role = $data['role'];
       $_SESSION['user_id'] = $data['id'];
$_SESSION['email']   = $data['email'];
$_SESSION['role']    = $role;



        if($role == 0){
            header("location:PAGES/home.php");
        }else{
            header("location:admin.php");
        }
    }

   else{
    echo "Invalid email or password";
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
<body class = "login1">
   

    <h1>Login</h1>

       <form action="" method="POST">
        <div class="login">
            <h2>Sign in</h2>
            <label for="username"><b>Username</b></label>
            <input type="email" placeholder="Enter Email" name="username" required>
            <br>
            <label for="password"><b>Password</b></label>
            <input type="password" placeholder="Enter Password" name="password" required>
            <br>
            <button type="submit" name="login">Sign in </button>

            <p>Don't have an account? <a class="reg-link" href="signup.php"> Register Here </a></p>
        </div>
    </form>
</body>
</html>
