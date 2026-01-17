<?php
session_start();
include 'connect.php';

if(!isset($_SESSION['user_id'])) {
     header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['add_membership'])) {
    $membership_id = $_POST['membership_id'];

    mysqli_query($conn,
        "INSERT INTO user_memberships (user_id, membership_id)
         VALUES ($user_id, $membership_id)"
    );
}

if(isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    mysqli_query($conn,
        "DELETE FROM user_memberships WHERE id = $delete_id"
    );
}

$result = mysqli_query($conn,
"SELECT um.id AS um_id, m.option_name, m.price
 FROM user_memberships um
 JOIN memberships m ON um.membership_id = m.id
 WHERE um.user_id = $user_id");

$memberships = mysqli_query($conn, "SELECT * FROM memberships");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Client Profile</title>

    <style>
        body {
            background-color: gray;
            font-family: Arial;
            margin: 0;
            padding: 0;
        }

        .profile-container {
            width: 80%;
            margin: 50px auto;
            background-color: rgb(109, 0, 0);
            padding: 30px;
            border-radius: 15px;
            color: white;
        }

        h1, h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            color: black;
        }

        th, td {
            border: 1px solid #800000;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #800000;
            color: white;
        }

        .btn {
            padding: 8px 15px;
            background-color: #800000;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn:hover {
            background-color: darkred;
        }

        select {
            padding: 8px;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="profile-container">

    <h1>My Profile</h1>

    <h2>My Memberships</h2>

    <table>
        <tr>
            <th>Membership</th>
            <th>Price</th>
            <th>Action</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['option_name'] ?></td>
            <td>$<?= $row['price'] ?></td>
            <td>
                <a href="?delete=<?= $row['um_id'] ?>" class="btn">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <h2>Add Membership</h2>

    <form method="POST">
        <select name="membership_id" required>
            <option value="">Select Membership</option>
            <?php while($m = mysqli_fetch_assoc($memberships)) { ?>
                <option value="<?= $m['id'] ?>">
                    <?= $m['option_name'] ?> - $<?= $m['price'] ?>
                </option>
            <?php } ?>
        </select>

        <button class="btn" type="submit" name="add_membership">Add</button>
    </form>

</div>

</body>
</html>
