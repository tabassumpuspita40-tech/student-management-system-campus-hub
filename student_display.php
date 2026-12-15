<?php
session_start();
include 'connection.php';

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM students";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>
<head>

<title>Student List</title>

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

<div class="container mt-4 mb-5">


<h2 class="display-6 fw-bold text-primary mb-3">Student List</h2>

<a href="student.php" class="btn btn-primary mb-3">
Add Student
</a>

<a href="admin_dashboard.php" class="btn btn-secondary mb-3">
Back
</a>


<div class="table-responsive">

<table class="table table-bordered table-striped table-hover align-middle bg-white shadow-sm">


<tr class="table-primary">

<th>ID</th>
<th>Name</th>
<th>Student ID</th>
<th>Department</th>
<th>Semester</th>
<th>CGPA</th>
<th>Phone</th>
<th>Email</th>
<th>Blood</th>
<th>Guardian</th>
<th>Guardian Phone</th>
<th>Address</th>
<th>Action</th>
</tr>


<?php

while($row=mysqli_fetch_assoc($result)){

?>


<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['student_id']; ?></td>

<td><?php echo $row['department']; ?></td>

<td><?php echo $row['semester']; ?></td>

<td><?php echo $row['cgpa']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['blood_group']; ?></td>

<td><?php echo $row['guardian_name']; ?></td>

<td><?php echo $row['guardian_phone']; ?></td>

<td><?php echo $row['address']; ?></td>
<td>
<a href="update.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">
Update
</a>

<a href="delete.php?id=<?php echo $row['id']; ?>" 
class="btn btn-danger"
onclick="return confirm('Are you sure you want to delete?');">

Delete

</a>

</td>



</tr>


<?php
}

?>


</table>

</div>


</div>

</body>
</html>