<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        /* ====== Navbar Styles ====== */
body {
    margin: 0;
    font-family: Arial, sans-serif;
}

/* تصميم الـ navbar */
.navbar nav {
    background-color: #1E3A8A; /* لون أزرق غامق */
    position: fixed; /* يجعل الشريط ثابت عند التمرير */
    top: 0;
    left: 0;
    width: 100%;
    z-index: 1000;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2); /* ظل بسيط */
}

/* إزالة النقط من القائمة وجعلها أفقية */
#list {
    list-style: none;
    display: flex;
    align-items: center;
    justify-content: flex-start;
    margin: 0;
    padding: 0 20px;
    height: 60px;
}

/* عناصر القائمة */
#list li {
    margin: 0 15px;
}

/* شعار الجامعة */
#logo img {
    height: 50px;
    vertical-align: middle;
}

/* روابط القائمة */
#list li a {
    text-decoration: none;
    color: #ffffff;
    font-weight: bold;
    padding: 8px 12px;
    transition: background 0.3s, color 0.3s;
    border-radius: 5px;
}

/* تأثير عند المرور على الرابط */
#list li a:hover {
    background-color: #ffffff;
    color: #1E3A8A;
}

/* لجعل العناصر الأخيرة على اليمين (Sign up / Log in / Profile / Logout) */
#list li:last-child,
#list li:nth-last-child(2) {
    margin-left: auto;
}

/* للهواتف والشاشات الصغيرة */
@media (max-width: 768px) {
    #list {
        flex-direction: column;
        align-items: flex-start;
        height: auto;
        padding: 10px;
    }
    #list li {
        margin: 10px 0;
    }
}

    </style>
</head>
<body class = "navbar">
    <nav>
    <ul id="list">
        <li id="logo"><a href="home.php"><img src="../assets/HTU_logo.png" alt=""></a></li>
        <li><a href="home.php">Home</a></li>
        <li><a href="classes.php">Classes</a></li>
        <li><a href="instructors.php">Instructors</a></li>
        <li><a href="prices.php">Prices</a></li>

        <?php if(!isset($_SESSION['user_id'])) { ?>
            <li><a href="../signup.php">Sign up</a></li>
            <li><a href="../login.php">Log in</a></li>
        <?php } else { ?>
             <li><a href="../clinte.php">My Profile</a></li>
            <li><a href="../logout.php">Logout</a></li>
        <?php } ?>
    </ul>
</nav>
</body>
</html>

