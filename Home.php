<?php
session_start();
include 'connection.php';

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location: login.php");
    exit();
}

if(isset($_POST['btn'])){

    $name = $_POST['name'];
    $student_id = $_POST['student_id'];
    $department = $_POST['department'];
    $semester = $_POST['semester'];
    $cgpa = $_POST['cgpa'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $blood = $_POST['blood'];
    $guardian = $_POST['guardian'];
    $guardian_phone = $_POST['guardian_phone'];
    $address = $_POST['address'];


    $sql = "INSERT INTO students
    (name, student_id, department, semester, cgpa, phone, email, blood_group, guardian_name, guardian_phone, address)

    VALUES

    ('$name','$student_id','$department','$semester','$cgpa','$phone','$email','$blood','$guardian','$guardian_phone','$address')";


    $result = mysqli_query($conn,$sql);


    if($result){
        header("Location: student_display.php");
        exit();
    }
    else{
        echo "Error: ".mysqli_error($conn);
    }

}

?>


<!doctype html>
<html lang="en">

<head>

<meta charset="utf-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Admin - Add Student</title>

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

<h3 class="fw-bold mb-0">Admin Add Student</h3>

</div>



<div class="card-body">


<form method="post">


<div class="row">


<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">Name</label>

<input type="text" name="name" class="form-control" required>

</div>



<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">Student ID</label>

<input type="text" name="student_id" class="form-control" required>

</div>



<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">Department</label>

<input type="text" name="department" class="form-control">

</div>



<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">Semester</label>

<input type="text" name="semester" class="form-control">

</div>



<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">CGPA</label>

<input type="text" name="cgpa" class="form-control">

</div>



<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">Phone Number</label>

<input type="text" name="phone" class="form-control">

</div>



<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">Email</label>

<input type="email" name="email" class="form-control">

</div>



<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">Blood Group</label>

<input type="text" name="blood" class="form-control">

</div>



<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">Guardian Name</label>

<input type="text" name="guardian" class="form-control">

</div>



<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">Guardian Phone</label>

<input type="text" name="guardian_phone" class="form-control">

</div>



<div class="col-md-12 mb-3">

<label class="form-label fw-semibold">Address</label>

<textarea name="address" class="form-control"></textarea>

</div>


</div>



<button type="submit" name="btn" class="btn btn-success">

Add Student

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