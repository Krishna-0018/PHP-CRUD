<?php
include 'conn.php';

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $hobby = implode(", ", $_POST['hobby']);
    $photo = $_FILES['photo']['name'];
    // phpinfo();
    $target_dir = "Uploads/";
    move_uploaded_file($_FILES['photo']['tmp_name'], $target_dir . $photo);

    $qry = "INSERT INTO `reg` (`name`, `hobbies`, `photo`, `email`, `password`) VALUES ('$name', '$hobby', '$photo', '$email', '$password')";
    if (mysqli_query($conn, $qry)) {
        echo "<script>alert('Data inserted successfully');</script>";
        header('location:login.php');
        // alert("Data inserted successfully");
        // document.getElementById('myForm').reset();

    } else {
        echo "Data not inserted";
    }
}
?>

<form id="myForm" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" enctype="multipart/form-data">
    <table border="1" cellpadding="10" cellspacing="0" align="center">
        <tr>
            <td>Enter your name:</td>
            <td><input type="text" name="name"></td>
        </tr>
        <tr>
            <td>Enter your email:</td>
            <td><input type="email" name="email" required></td>
        </tr>
        <tr>
            <td>Enter your password:</td>
            <td><input type="password" name="password" required></td>
        </tr>
        <tr>
            <td>Enter your Hobby:</td>
            <td><input type="checkbox" name="hobby[]" value="Reading"> Reading
                <input type="checkbox" name="hobby[]" value="Gaming"> Gaming
                <input type="checkbox" name="hobby[]" value="Sports"> Sports
            </td>
        </tr>
        <tr>
            <td>Enter your Photo:</td>
            <td><input type="file" name="photo"></td>
        </tr>
        <tr>
            <td colspan="2" align="center"><input type="submit" name="submit" value="Submit">
                <input type="submit" name="display" value="Display">
                <button><a href="login.php">Login</a></button>
            </td>
            <!-- <td><a href="view.php">View Data</a></td> -->
        </tr>

    </table>
</form>
<?php
if (isset($_POST['display'])) {
    // header("Location: view.php");
    $qry = "SELECT * FROM `reg`";
    $result = mysqli_query($conn, $qry);
    echo "<table border='1' cellpadding='10' cellspacing='0' align='center'>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Password</th>
        <th>Hobbies</th>
        <th>Photo</th>
    </tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
            <td>" . $row['id'] . "</td>
            <td>" . $row['name'] . "</td>
            <td>" . $row['email'] . "</td>
            <td>" . $row['password'] . "</td>
            <td>" . $row['hobbies'] . "</td>
            <td><img src='Uploads/" . $row['photo'] . "' width='100' height='100'></td>
            <td><button><a href='delete.php?id=" . $row['id'] . "'>Delete</a></button></td>
            <td><button><a href='edit.php?id=" . $row['id'] . "'>Edit</a></button></td>
            <td><button><a href='update.php?id=" . $row['id'] . "'>Update</a></button></td>
        </tr>";
    }
    echo "</table>";
}
?>