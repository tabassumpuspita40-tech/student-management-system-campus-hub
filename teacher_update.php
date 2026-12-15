<?php
session_start();
include 'connection.php';

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

if(isset($_POST['update'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];
    $designation = $_POST['designation'];
    $room_no = $_POST['room_no'];
    $gender = $_POST['gender'];


    $sql = "UPDATE teachers SET

    name='$name',
    email='$email',
    phone='$phone',
    department='$department',
    designation='$designation',
    room_no='$room_no',
    gender='$gender'

    WHERE id='$id'";


    $result = mysqli_query($conn,$sql);


    if($result){
        header("Location: teacher_display.php");
        exit();
    }

}


// old data show

$sql = "SELECT * FROM teachers WHERE id='$id'";

$result=mysqli_query($conn,$sql);

$row=mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>

<title>Update Teacher</title>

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
<h3 class="fw-bold mb-0">Update Teacher</h3>
</div>

<div class="card-body">

<form method="POST">

<div class="row">

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Name</label>
<input type="text" class="form-control" name="name" value="<?php echo $row['name']; ?>">
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Email</label>
<input type="email" class="form-control" name="email" value="<?php echo $row['email']; ?>">
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Phone</label>
<input type="text" class="form-control" name="phone" value="<?php echo $row['phone']; ?>">
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Department</label>
<input type="text" class="form-control" name="department" value="<?php echo $row['department']; ?>">
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Designation</label>
<input type="text" class="form-control" name="designation" value="<?php echo $row['designation']; ?>">
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Room No</label>
<input type="text" class="form-control" name="room_no" value="<?php echo $row['room_no']; ?>">
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Gender</label>
<select class="form-select" name="gender">
<option <?php if($row['gender']=="Male") echo "selected"; ?>>Male</option>
<option <?php if($row['gender']=="Female") echo "selected"; ?>>Female</option>
</select>
</div>

</div>

<button class="btn btn-success" name="update">
Update Teacher
</button>

<a href="teacher_display.php" class="btn btn-secondary">
Back
</a>

</form>

</div>

</div>

</div>

</body>
</html>
