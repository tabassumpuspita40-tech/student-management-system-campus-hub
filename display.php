<?php
session_start();
include 'connection.php';

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Info</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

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
    <div class="container my-4 shadow p-4 mb-5 
    bg-white rounded-4">
    <h1 class="text-center shadow-sm p-3 mb-4 
    bg-primary bg-gradient text-white rounded-4">CampusHub</h1>
<a href="Home.php" class="btn btn-primary mb-3">Add Student</a>
<a href="admin_dashboard.php" class="btn btn-secondary mb-3">Back</a>
<div class="table-responsive">
<table class="table table-bordered table-striped table-hover">
  <thead>
    <tr class="table-primary">
      <th scope="col">Serial No</th>
      <th scope="col">First Name</th>
      <th scope="col">Last Name</th>
      <th scope="col">Email</th>
      <th scope="col">Student ID</th>
      <th scope="col">Department</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $sql = "select * from  stubl";
    $result = mysqli_query($conn,$sql);
     if($result){
        while($row=mysqli_fetch_assoc($result)){
            $stuid=$row['id'];
            $fname=$row['firstname'];
            $lname=$row['lastname'];
            $email=$row['email'];
            $student_id = $row['student_id'];
            $program=$row['pos'];
            echo ' <tr>
      <th scope="row">'. $stuid.'</th>
      <td>'.$fname.'</td>
      <td>'.$lname.'</td>
      <td>'.$email.'</td>
      <td>'.$student_id.'</td>
      <td>'.$program.'</td>
    </tr>';
        }
     }

?>

  </tbody>
</table>
</div>
    </div>
</body>
</html>