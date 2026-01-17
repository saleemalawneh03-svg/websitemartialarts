<?php
include 'connect.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: login.php");
    exit;
}

/* ADD */
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $qualification = $_POST['qualification'];

    $conn->query("INSERT INTO instructors (name, role, qualification)
                  VALUES ('$name', '$role', '$qualification')");
}

/* DELETE */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM instructors WHERE id = $id");
}

/* UPDATE */
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $role = $_POST['role'];
    $qualification = $_POST['qualification'];

    $conn->query("UPDATE instructors 
                  SET name='$name', role='$role', qualification='$qualification'
                  WHERE id = $id");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Instructors</title>
    <link rel="stylesheet" href="./CSS/style.css">
   
</head>
<body class = "instadmin">


</head>
<body>


<h2 class ="hinstadmin">Manage Instructors</h2>


<table class="tinstadmin">
<tr>
    <th>Name</th>
    <th>Role</th>
    <th>Qualification</th>
    <th>Actions</th>
    
</tr>

<?php
$result = $conn->query("SELECT * FROM instructors");
while ($row = $result->fetch_assoc()) {
?>
<tr>
<form method="post">
    <td><input name="name" value="<?php echo $row['name']; ?>"></td>
    <td><input name="role" value="<?php echo $row['role']; ?>"></td>
    <td><input name="qualification" value="<?php echo $row['qualification']; ?>"></td>
    <td>
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <button class="update" name="update">Update</button>
        <a class="delete" href="?delete=<?php echo $row['id']; ?>">Delete</a>
    </td>
</form>
</tr>
<?php } ?>

</table>
<form method="post">
    <input name="name" placeholder="Name" required>
    <input name="role" placeholder="Role" required>
    <input name="qualification" placeholder="Qualification" required>
    <button class="add" name="add">Add</button>
</form>

</body>
</html>




