<?php
include 'conn.php';

$id = $_GET['id'];

$qry = "SELECT * FROM reg WHERE id='$id'";
$result = mysqli_query($conn, $qry);
$row = mysqli_fetch_assoc($result);

$hobby = explode(", ", $row['hobbies']);

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $hobbies = isset($_POST['hobby']) ? implode(", ", $_POST['hobby']) : "";

    $photo = $row['photo'];

    if ($_FILES['photo']['name'] != "") {
        $photo = $_FILES['photo']['name'];

        move_uploaded_file(
            $_FILES['photo']['tmp_name'],
            "Uploads/" . $photo
        );
    }

    $update = "UPDATE reg SET

    name='$name',
    email='$email',
    password='$password',
    hobbies='$hobbies',
    photo='$photo'

    WHERE id='$id'";

    if (mysqli_query($conn, $update)) {
        echo "<script>
                alert('Record Updated Successfully');
                window.location='index.php';
              </script>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Update Record</title>
</head>

<body>

    <form method="POST" enctype="multipart/form-data">

        <table border="1" cellpadding="10" align="center">

            <tr>
                <td>Name</td>
                <td>
                    <input type="text" name="name"
                        value="<?php echo $row['name']; ?>">
                </td>
            </tr>

            <tr>
                <td>Email</td>
                <td>
                    <input type="email" name="email"
                        value="<?php echo $row['email']; ?>">
                </td>
            </tr>

            <tr>
                <td>Password</td>
                <td>
                    <input type="text" name="password"
                        value="<?php echo $row['password']; ?>">
                </td>
            </tr>

            <tr>
                <td>Hobbies</td>
                <td>

                    <input type="checkbox" name="hobby[]" value="Reading"
                        <?php if (in_array("Reading", $hobby)) echo "checked"; ?>>
                    Reading

                    <input type="checkbox" name="hobby[]" value="Gaming"
                        <?php if (in_array("Gaming", $hobby)) echo "checked"; ?>>
                    Gaming

                    <input type="checkbox" name="hobby[]" value="Sports"
                        <?php if (in_array("Sports", $hobby)) echo "checked"; ?>>
                    Sports

                </td>
            </tr>

            <tr>
                <td>Current Photo</td>
                <td>
                    <img src="Uploads/<?php echo $row['photo']; ?>" width="100">
                </td>
            </tr>

            <tr>
                <td>New Photo</td>
                <td>
                    <input type="file" name="photo">
                </td>
            </tr>

            <tr>
                <td colspan="2" align="center">
                    <input type="submit" name="update" value="Update">
                    <a href="index.php">
                        <button type="button">Cancel</button>
                    </a>
                </td>
            </tr>

        </table>

    </form>

</body>

</html>