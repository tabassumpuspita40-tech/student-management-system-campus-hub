<?php
session_start();
include 'connection.php';


if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location: login.php");
    exit();
}



if(isset($_POST['add'])){

    $title = $_POST['title'];
    $notice = $_POST['notice'];


    $sql = "INSERT INTO notices(title,notice)
            VALUES('$title','$notice')";


    if(mysqli_query($conn,$sql)){

        echo "<script>
        alert('Notice Added Successfully');
        window.location='admin_dashboard.php';
        </script>";

    }else{

        echo "Error: ".mysqli_error($conn);

    }

}

?>


<!DOCTYPE html>
<html>
<head>

<title>Add Notice</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body class="bg-primary-subtle">

<nav class="navbar navbar-expand navbar-dark bg-dark shadow-sm">
<div class="container">
<a class="navbar-brand fw-bold fs-4" href="admin_dashboard.php">CampusHub</a>
<div class="navbar-nav">
<a class="nav-link" href="admin_dashboard.php">Dashboard</a>
<a class="nav-link" href="student_display.php">Students</a>
<a class="nav-link" href="teacher_display.php">Teachers</a>
<a class="nav-link" href="add_notice.php">Notice</a>
<a class="nav-link text-danger" href="logout.php">Logout</a>
</div>
</div>
</nav>


<div class="container my-4">

<div class="card border-0 shadow rounded-4 overflow-hidden">

<div class="card-header bg-info-subtle text-info-emphasis py-3 text-center">
<h3 class="fw-bold mb-0">Add New Notice</h3>
</div>

<div class="card-body">


<form method="POST">


<div class="mb-3">

<label class="form-label fw-semibold">Notice Title</label>

<input type="text" 
name="title" 
class="form-control"
required>

</div>



<div class="mb-3">

<label class="form-label fw-semibold">Notice Description</label>

<textarea name="notice"
class="form-control"
rows="5"
required></textarea>


</div>



<button name="add" class="btn btn-success">
Add Notice
</button>


<a href="admin_dashboard.php" class="btn btn-secondary">
Back
</a>


</form>

</div>

</div>


</div>


</body>
</html>