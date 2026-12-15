<?php

session_start();
include 'connection.php';

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location: login.php");
    exit();
}


$id = $_GET['id'];


// Old data show করার জন্য

$sql = "SELECT * FROM students WHERE id=$id";

$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);



if(isset($_POST['update'])){


$name = $_POST['name'];
$department = $_POST['department'];
$semester = $_POST['semester'];
$cgpa = $_POST['cgpa'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$blood = $_POST['blood_group'];
$guardian = $_POST['guardian_name'];
$guardian_phone = $_POST['guardian_phone'];
$address = $_POST['address'];



$sql2 = "UPDATE students SET

name='$name',
department='$department',
semester='$semester',
cgpa='$cgpa',
phone='$phone',
email='$email',
blood_group='$blood',
guardian_name='$guardian',
guardian_phone='$guardian_phone',
address='$address'

WHERE id=$id";



mysqli_query($conn,$sql2);


header("Location: student_display.php");
exit();

}


?>



<!DOCTYPE html>
<html>

<head>

<title>Update Student</title>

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

<div class="card-header bg-primary bg-gradient text-white py-3 text-center">

<h3 class="fw-bold mb-0">Update Student Profile</h3>

</div>


<div class="card-body">


<form method="POST">


<div class="row">


<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Name</label>
<input type="text" class="form-control" name="name" value="<?php echo $row['name']; ?>">
</div>


<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Student ID</label>
<input type="text" class="form-control" value="<?php echo $row['student_id']; ?>" disabled>
</div>


<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Department</label>
<input type="text" class="form-control" name="department" value="<?php echo $row['department']; ?>">
</div>


<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Semester</label>
<input type="text" class="form-control" name="semester" value="<?php echo $row['semester']; ?>">
</div>


<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">CGPA</label>
<input type="text" class="form-control" name="cgpa" value="<?php echo $row['cgpa']; ?>">
</div>


<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Phone</label>
<input type="text" class="form-control" name="phone" value="<?php echo $row['phone']; ?>">
</div>


<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Email</label>
<input type="email" class="form-control" name="email" value="<?php echo $row['email']; ?>">
</div>


<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Blood Group</label>
<input type="text" class="form-control" name="blood_group" value="<?php echo $row['blood_group']; ?>">
</div>


<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Guardian Name</label>
<input type="text" class="form-control" name="guardian_name" value="<?php echo $row['guardian_name']; ?>">
</div>


<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Guardian Phone</label>
<input type="text" class="form-control" name="guardian_phone" value="<?php echo $row['guardian_phone']; ?>">
</div>


<div class="col-md-12 mb-3">
<label class="form-label fw-semibold">Address</label>
<textarea class="form-control" name="address"><?php echo $row['address']; ?></textarea>
</div>


</div>


<button class="btn btn-success" name="update">
Update Profile
</button>

<a href="student_display.php" class="btn btn-secondary">
Back
</a>


</form>


</div>

</div>


</div>


</body>
</html>
