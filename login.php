<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page </title>
</head>
<?php
session_start();
include 'conn.php';

if (isset($_POST['Login'])) {
    $uname = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * from reg where email='$uname'";
    $res = mysqli_query($conn, $sql);
    $row = mysqli_fetch_row($res);

    if ($row > 0) {
        $row_acc = mysqli_fetch_assoc($res);
        if ($row_acc['password'] == md5($password)) {
            //     echo $row_acc['name'];
            $_SESSION['id'] = $row_acc['id'];
            $_SESSION['username'] = $row_acc['username'];

            echo "<script>alert('Login Successfully')</script>";
            header("Location:dashboard.php");
            exit();
        } else {

            echo "<script>alert('Invalid Password')</script>";
        }
    } else {
        echo "<script>alert('Invalid Username')</script>";
    }
}
?>

<body>
    <h2 align="center">Login Form</h2>
    <form action="" method="post">
        <table border="1" cellpadding="10" cellspacing="0" align="center">
            <tr>
                <td>Username</td>
                <td><input type="text" name="username" id="username"></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password" name="password" id="password"></td>
            </tr>
            <tr>
                <td colspan=""><input type="submit" name="Login" value="Login"></td>
                <td colspan=""><button><a href="index.php" style="text-decoration: none;">Registration</a></button></td>

            </tr>
        </table>
    </form>
</body>

</html>