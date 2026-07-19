<?php
include 'conn.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $qry = "DELETE FROM `reg` WHERE id=$id";
    $result = mysqli_query($conn, $qry);
    if($result){
        echo "<script>alert('Record deleted successfully');</script>";
        echo "<script>window.location.href='index.php';</script>";
    }else{
        echo "<script>alert('Error deleting record');</script>";
    }
}

?>