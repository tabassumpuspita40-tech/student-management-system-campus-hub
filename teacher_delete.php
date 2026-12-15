<?php

session_start();
include 'connection.php';

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location: login.php");
    exit();
}


$id = $_GET['id'];


$sql = "DELETE FROM teachers WHERE id=$id";


$result = mysqli_query($conn,$sql);


if($result){

    header("Location: teacher_display.php");
    exit();

}
else{

    echo "Delete Failed";

}


?>
