<?php
session_start();

include 'conn.php';
if (!isset($_SESSION['id'])) {

    header("Location: login.php");
    exit();
}

$id = $_SESSION['id'];

$sql = "SELECT * FROM reg WHERE id='$id'";

$result = mysqli_query($conn, $sql);

$user = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Page</title>
</head>

<body>
    <h1 align="center">Welcome to the Dashboard</h1>
    <p align="center">Hello, <?php echo $user['name']; ?>
    <p align="center"> <?php echo $user['email'] ?>
    <p align="center"><?php $user['password']; ?>

        <button><a href="logout.php">Logout</button></a>
</body>

</html>