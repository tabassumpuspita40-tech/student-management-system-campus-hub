<?php
session_start();
include 'connection.php';

if(!isset($_SESSION['teacher_id']) || $_SESSION['role']!="teacher"){
    header("Location: login.php");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];

$sql = "SELECT * FROM teachers WHERE teacher_id='$teacher_id'";
$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);

?>


<!DOCTYPE html>
<html>
<head>
<title>Teacher Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-primary-subtle">

<nav class="navbar navbar-expand navbar-dark bg-dark shadow-sm">
<div class="container">
<span class="navbar-brand fw-bold fs-4">CampusHub</span>
<div class="navbar-nav">
<a class="nav-link text-danger" href="logout.php">Logout</a>
</div>
</div>
</nav>


<div class="container mt-4 mb-5">

<div class="card border-0 shadow rounded-4 overflow-hidden">

<div class="card-header bg-primary bg-gradient text-white py-3">
<h3 class="fw-bold mb-0">Teacher Dashboard</h3>
</div>


<div class="card-body">


<table class="table table-bordered table-striped">


<tr>
<th class="text-secondary fw-semibold w-25">Teacher ID</th>
<td class="fw-medium"><?php echo $row['teacher_id']; ?></td>
</tr>


<tr>
<th class="text-secondary fw-semibold w-25">Name</th>
<td class="fw-medium"><?php echo $row['name']; ?></td>
</tr>


<tr>
<th class="text-secondary fw-semibold w-25">Email</th>
<td class="fw-medium"><?php echo $row['email']; ?></td>
</tr>


<tr>
<th class="text-secondary fw-semibold w-25">Phone</th>
<td class="fw-medium"><?php echo $row['phone']; ?></td>
</tr>


<tr>
<th class="text-secondary fw-semibold w-25">Department</th>
<td class="fw-medium"><?php echo $row['department']; ?></td>
</tr>


<tr>
<th class="text-secondary fw-semibold w-25">Designation</th>
<td class="fw-medium"><?php echo $row['designation']; ?></td>
</tr>


<tr>
<th class="text-secondary fw-semibold w-25">Room No</th>
<td class="fw-medium"><?php echo $row['room_no']; ?></td>
</tr>


<tr>
<th class="text-secondary fw-semibold w-25">Gender</th>
<td class="fw-medium"><?php echo $row['gender']; ?></td>
</tr>


</table>


<div class="card mt-4 border-0 shadow rounded-4 overflow-hidden">

    <div class="card-header bg-info-subtle text-info-emphasis py-3">
        <h4 class="fw-bold mb-0">📢 Notice Board</h4>
    </div>


    <div class="card-body">

    <?php

    $notice_sql = "SELECT * FROM notices ORDER BY id DESC";

    $notice_result = mysqli_query($conn,$notice_sql);


    if(mysqli_num_rows($notice_result) > 0){

        while($notice = mysqli_fetch_assoc($notice_result)){

    ?>

        <h5 class="fw-semibold text-primary-emphasis mb-1">
            <?php echo $notice['title']; ?>
        </h5>

        <small class="text-muted"><?php echo date("d M Y, h:i A", strtotime($notice['created_at'])); ?></small>

        <p class="text-secondary mt-2">
            <?php echo $notice['notice']; ?>
        </p>

        <hr>

    <?php

        }

    }
    else{

        echo "No Notice Available";

    }

    ?>

    </div>

</div>

<a href="logout.php" class="btn btn-danger mt-3">
Logout
</a>


</div>

</div>

</div>


</body>
</html>
