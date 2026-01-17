<?php
 include 'connect.php';
session_start();
if(!isset($_SESSION['user_id'])) {
    header("location:login.php");
    exit;
}else{
    if($_SESSION['role'] == 0){
        header("location:home.php");
        exit;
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

<body class = "admin">
    <h1 class = "hadmin">Welcome Admin </h1>
    <ul class = "uadmin">
    <li><a href="admin-inst.php">Manage Instructors</a></li>
    <li><a href="admin-prices.php">Manage Prices & Memberships</a></li>
    <li><a href="admin-courses.php">Manage courses</a></li>
    <li><a href="./PAGES/home.php">Back to the home page</a></li>
</ul>
    
</body>
</html>