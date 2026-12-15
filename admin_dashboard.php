<?php
session_start();
include 'connection.php';

// Admin Login Check
if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("Location: login.php");
    exit();
}

// Total Students
$sql = "SELECT COUNT(*) AS total FROM students";
$result = mysqli_query($conn,$sql);
$data = mysqli_fetch_assoc($result);
$total_students = $data['total'];

// Total Teachers
$sql = "SELECT COUNT(*) AS total FROM teachers";
$result = mysqli_query($conn,$sql);
$data = mysqli_fetch_assoc($result);
$total_teachers = $data['total'];

// Total Admin
$sql = "SELECT COUNT(*) AS total FROM admins";
$result = mysqli_query($conn,$sql);
$data = mysqli_fetch_assoc($result);
$total_admins = $data['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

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

<div class="container mt-4">

    <h2 class="text-center display-6 fw-bold text-primary mb-1">Admin Dashboard</h2>
    <p class="text-center text-secondary fs-5 mb-4">Welcome, <?php echo $_SESSION['admin_name']; ?></p>

    <div class="row">

        <div class="col-md-4 mb-3">
            <div class="card bg-white shadow-sm border-0 border-start border-5 border-info rounded-4 h-100">
                <div class="card-body text-center py-4">
                    <p class="text-uppercase text-secondary fw-semibold small mb-2">Total Students</p>
                    <h1 class="display-4 fw-bold text-info mb-0"><?php echo $total_students; ?></h1>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-white shadow-sm border-0 border-start border-5 border-warning rounded-4 h-100">
                <div class="card-body text-center py-4">
                    <p class="text-uppercase text-secondary fw-semibold small mb-2">Total Teachers</p>
                    <h1 class="display-4 fw-bold text-warning mb-0"><?php echo $total_teachers; ?></h1>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-white shadow-sm border-0 border-start border-5 border-success rounded-4 h-100">
                <div class="card-body text-center py-4">
                    <p class="text-uppercase text-secondary fw-semibold small mb-2">Total Admin</p>
                    <h1 class="display-4 fw-bold text-success mb-0"><?php echo $total_admins; ?></h1>
                </div>
            </div>
        </div>

    </div>

    <!-- Notice Board -->
    <div class="card mt-4 border-0 shadow rounded-4 overflow-hidden">

        <div class="card-header bg-info-subtle text-info-emphasis py-3">
            <h4 class="fw-bold mb-0">📢 Notice Board</h4>
        </div>

        <div class="card-body">

        <?php

        $sql = "SELECT * FROM notices ORDER BY id DESC";
        $result = mysqli_query($conn,$sql);

        if(mysqli_num_rows($result) > 0){

            while($row = mysqli_fetch_assoc($result)){
                ?>

                <h5 class="fw-semibold text-primary-emphasis mb-1"><?php echo $row['title']; ?></h5>

                <small class="text-muted"><?php echo date("d M Y, h:i A", strtotime($row['created_at'])); ?></small>

                <p class="text-secondary mt-2"><?php echo $row['notice']; ?></p>

                <hr>

                <?php
            }

        }else{

            echo "<p>No Notice Available.</p>";

        }

        ?>

        </div>

    </div>

    <div class="mt-4 mb-5">

        <a href="student.php" class="btn btn-primary">
            Add Student
        </a>

        <a href="student_display.php" class="btn btn-info text-white">
            Student List
        </a>

        <a href="display.php" class="btn btn-secondary">
            Student Info
        </a>

        <a href="teacher.php" class="btn btn-success">
            Add Teacher
        </a>

        <a href="teacher_display.php" class="btn btn-dark">
            Teacher List
        </a>
        <a href="add_notice.php" class="btn btn-warning">
            Add Notice
        </a>

        <a href="logout.php" class="btn btn-danger">
            Logout
        </a>

    </div>

</div>

</body>
</html>