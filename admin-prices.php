<?php
 include 'connect.php';
 session_start();
 if(!isset($_SESSION['user_id'])|| $_SESSION['role'] != 1){
    header ( "Location : login.php");
    exit;
 }

if(isset($_POST['update'])){
    $id = $_POST['id'];
    $newname = $_POST['option_name'];
    $newdetails = $_POST['details'];
    $newprice = $_POST['price'];



    $sql = "UPDATE memberships set option_name = '$newname' , details = '$newdetails' , price = '$newprice'
   where id = $id";
    $result = mysqli_query($conn,$sql);
}

if(isset($_GET['delete'])){
    $id =$_GET['delete'];
    $sql = "DELETE from memberships where id = $id";
    $result = mysqli_query($conn,$sql);
}

if(isset($_POST['add'])){
    $newname = $_POST['name'];
    $newdetails = $_POST['details'];
    $newprice = $_POST['price'];
    $newimage = $_POST['image'];
    $sql = "INSERT INTO memberships (option_name,details,price,image) 
    VALUES ('$newname','$newdetails','$newprice','$newimage')";
    $result2 = mysqli_query($conn,$sql);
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
<body class="admin-memberships">



   <h2 class="admin-title">Manage Memberships</h2>

<table class = "admin-table" border="1">
<tr>
    <th>Option</th>
    <th>Details</th>
    <th>Price</th>
    <th>Action</th>
</tr>

<?php
$result3 = mysqli_query($conn, "SELECT * FROM memberships");
while ($row = mysqli_fetch_assoc($result3)) {
?>
<tr>
<form method="post">
    <td><input name="option_name" value="<?php echo $row['option_name']; ?>"></td>
    <td><input name="details" value="<?php echo $row['details']; ?>"></td>
    <td><input name="price" value="<?php echo $row['price']; ?>"></td>

    <td>
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <button name="update">Update</button>
         <a class="delete" href="?delete=<?php echo $row['id']; ?>">Delete</a>
    </td>
</form>
</tr> 
<?php } ?>

</table>

<form method="post">
    <input name="image" placeholder="image" required>
    <input name="name" type="name" placeholder = "name" required>
    <input name = "details" type="text" placeholder = "details" required>
    <input name = "price" type="number" placeholder = "price" required>
    <button class="add" name="add">add</button>
</form>
    
</body>
</html>



