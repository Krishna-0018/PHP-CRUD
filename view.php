<?php
include 'conn.php';

$qry = "SELECT * FROM `reg`";
$result = mysqli_query($conn, $qry);
?>

<table border="1" cellpadding="10" cellspacing="0" align="center">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Hobbies</th>
        <th>Photo</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['hobbies']; ?></td>
            <td><img src="Uploads/<?php echo $row['photo']; ?>" width="100" height="100"></td>
        </tr>
    <?php } ?>
</table>