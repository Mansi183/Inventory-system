<?php
session_start();
include 'db.php';

function esc($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emp_name = $conn->real_escape_string($_POST['emp_name']);
    $username = $conn->real_escape_string($_POST['username']);
    $password = md5($_POST['password']);
    $department = $conn->real_escape_string($_POST['department']);

    $check = $conn->query("SELECT * FROM employees WHERE username='$username'");
    if ($check && $check->num_rows > 0) {
        $error = 'Username already exists';
    } else {
        $conn->query("INSERT INTO employees (emp_name, username, password, department) VALUES ('$emp_name','$username','$password','$department')");
        $success = 'Employee registered successfully! You can now login.';
    }
}
?>
<!doctype html>
<html>
<head>
    <title>Register Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function validateRegisterForm() {
            const emp_name = document.forms["registerForm"]["emp_name"].value.trim();
            const username = document.forms["registerForm"]["username"].value.trim();
            const password = document.forms["registerForm"]["password"].value.trim();
            const department = document.forms["registerForm"]["department"].value.trim();
            if (!emp_name || !username || !password || !department) {
                alert("All fields are required for registration.");
                return false;
            }
            return true;
        }
    </script>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card p-4">
                <h4 class="mb-3">Register New Employee</h4>
                <?php if(!empty($error)) echo "<div class='alert alert-danger'>".esc($error)."</div>"; ?>
                <?php if(!empty($success)) echo "<div class='alert alert-success'>".esc($success)."</div>"; ?>
                <form name="registerForm" method="post" onsubmit="return validateRegisterForm();">
                    <input class="form-control mb-2" name="emp_name" placeholder="Full Name" required>
                    <input class="form-control mb-2" name="username" placeholder="Username" required>
                    <input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
                    <input class="form-control mb-2" name="department" placeholder="Department" required>
                    <button class="btn btn-success" name="register">Register</button>
                </form>
                <p class="mt-2">
                    Already have an account? <a href="employee_login.php">Login here</a>
                </p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
