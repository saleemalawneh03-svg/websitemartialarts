
<?php
include 'connect.php';
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 1){
    header("Location: login.php");
    exit;
}

if(isset($_POST['update'])){
    $id = $_POST['id'];
    $newservice = $_POST['service_name'];
    $newdetails = $_POST['details'];
    $newprice = $_POST['price'];

    $sql = "UPDATE services
            SET service_name = '$newservice',
                details = '$newdetails',
                price = '$newprice'
            WHERE id = $id";

    mysqli_query($conn, $sql);
}




if(isset($_GET['delete'])){
    $id=$_GET['delete'];
    $sql="DELETE FROM services WHERE  id = $id";
    $result2 = mysqli_query($conn,$sql);
}



if(isset($_POST['add'])){
    $newservice = $_POST['name'];
    $newdetails = $_POST['details'];
    $newprice = $_POST['price'];

    $sql = "INSERT INTO services (service_name,details,price)
    values ('$newservice','$newdetails','$newprice') ";
    $result3 = mysqli_query($conn,$sql);


}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Special courses</title>
<link rel="stylesheet" href="./CSS/style.css">
</head>
<body class = "courses">
 


<h2 class = "hcourses">Manage Services</h2>

<table border="1" class = "tcourses">
<tr>
    <th>Service</th>
    <th>Details</th>
    <th>Price</th>
    <th>Action</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM services");
while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
<form method="post">
    <td><input name="service_name" value="<?php echo $row['service_name']; ?>"></td>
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
  

<form method = 'post'>
    <input type="text"  name = "name" placeholder = "name" >
    <input type="text" name = "details" placeholder = "details">
    <input type="number" name = "price" placeholder = "price">
    <button name = "add">add</button>
</form>
</body>
</html>
