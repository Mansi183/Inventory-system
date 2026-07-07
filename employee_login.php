<?php
session_start();
include 'db.php';

// Escape output to prevent XSS
function esc($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get user inputs
    $username = trim($conn->real_escape_string($_POST['username']));
    $password = trim($_POST['password']); // plain text password

    if (!empty($username) && !empty($password)) {
        // Fetch employee by username
        $res = $conn->query("SELECT * FROM employees WHERE username='$username'");
        if ($res && $res->num_rows > 0) {
            $row = $res->fetch_assoc();
            // Check plain text password
            if ($row['password'] === $password) {
                // Set session variables
                $_SESSION['emp_id'] = $row['emp_id'];
                $_SESSION['emp_name'] = $row['emp_name'];
                $_SESSION['department'] = $row['department'];
                $_SESSION['role'] = 'employee';
                
                // Redirect to employee dashboard
                header('Location: employee_dashboard.php');
                exit;
            } else {
                $error = 'Invalid employee credentials';
            }
        } else {
            $error = 'Invalid employee credentials';
        }
    } else {
        $error = 'Please enter both username and password';
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function validateLoginForm() {
            const username = document.forms["loginForm"]["username"].value.trim();
            const password = document.forms["loginForm"]["password"].value.trim();
            if (username === "" || password === "") {
                alert("Both username and password are required.");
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
            <div class="card shadow-sm p-4">
                <h4 class="mb-3 text-center">Employee Login</h4>

                <!-- Error message -->
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo esc($error); ?></div>
                <?php endif; ?>

                <!-- Login form -->
                <form name="loginForm" method="post" onsubmit="return validateLoginForm();">
                    <input type="text" class="form-control mb-2" name="username" placeholder="Username" required>
                    <input type="password" class="form-control mb-2" name="password" placeholder="Password" required>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>

                <div class="mt-3 text-center">
                    <p>
                        Back to <a href="login.php">Admin Login</a> | 
                        <a href="employee_register.php">Register New Employee</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
