<?php
session_start();
include 'connection.php';

if(isset($_POST['login'])){

    $name = $_POST['name'];
    $student_id = $_POST['student_id'];
    $role = $_POST['role'];

    // Admin
    /*if($role == "admin"){

     $_SESSION['role']="admin";

        //header("Location: Home.php");
         header("Location: student.php");
        exit();

    }*/
        if($role == "admin"){

    $sql = "SELECT * FROM admins
            WHERE admin_id='$student_id'
            AND name='$name'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){

        $_SESSION['admin_id'] = $student_id;
        $_SESSION['admin_name'] = $name;
        $_SESSION['role'] = "admin";

        header("Location: admin_dashboard.php");
        exit();

    }else{

        echo "<script>alert('Invalid Admin Login');</script>";

    }
}

    // Teacher
    elseif($role == "teacher"){

        $sql = "SELECT * FROM teachers WHERE teacher_id='$student_id' AND name='$name'";
        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) > 0){

            $_SESSION['teacher_id'] = $student_id;
            $_SESSION['teacher_name'] = $name;
            $_SESSION['role'] = "teacher";

            header("Location: teacher_profile.php");
            exit();

        }else{
            echo "<script>alert('Invalid Teacher Login');</script>";
        }

    }

    // Student
    /*elseif($role == "student"){

        $_SESSION['student_id'] = $student_id;

        //header("Location: student.php");
        header("Location: Home.php");
        exit();*/
        // Student
elseif($role == "student"){

    $sql = "SELECT * FROM students WHERE student_id='$student_id' AND name='$name'";

    $result = mysqli_query($conn,$sql);


    if(mysqli_num_rows($result) > 0){


        $_SESSION['student_id'] = $student_id;
        $_SESSION['student_name'] = $name;
        $_SESSION['role'] = "student";


        header("Location: student_profile.php");
       //header("Location: Home.php");
        exit();


    }
    else{

        echo "<script>alert('Invalid Student Login');</script>";

    }

}

    }

    // Invalid Role
    else{

        echo "<script>alert('Please Select a Role');</script>";

    }


?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-primary bg-gradient">

<div class="container">

    <div class="row justify-content-center align-items-center min-vh-100">

        <div class="col-md-5">

            <div class="card border-0 shadow-lg rounded-4">

                <div class="card-header bg-white border-0 text-center pt-5 pb-2 rounded-top-4">
                    <h1 class="fw-bold text-primary mb-1">CampusHub</h1>
                    <p class="text-secondary mb-0">Welcome back! Please login to continue</p>
                </div>

                <div class="card-body px-5 pb-5 pt-4">

                    <form action="" method="POST">

                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Name</label>
                            <input type="text" name="name" class="form-control form-control-lg" placeholder="Enter Your Name">
                        </div>

                        <!-- Student ID -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">ID</label>
                            <input type="text" name="student_id" class="form-control form-control-lg" placeholder="Enter Your ID">
                        </div>

                        <!-- Role -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Role</label>

                            <select name="role" class="form-select form-select-lg">
                                <option value="">Select Role</option>
                                <option value="admin">Admin</option>
                                <option value="teacher">Teacher</option>
                                <option value="student">Student</option>
                            </select>

                        </div>

                        <!-- Button -->
                        <div class="d-grid">
                            <button class="btn btn-primary btn-lg fw-semibold" name="login">
                                Login
                            </button>
                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>