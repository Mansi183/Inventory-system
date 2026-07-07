<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $username = $conn->real_escape_string($_POST['username']);
  $password = md5($_POST['password']);
  $res = $conn->query("SELECT * FROM users WHERE username='$username' AND password='$password'");
  if ($res && $res->num_rows>0) {
    $row = $res->fetch_assoc();
    $_SESSION['user_id'] = $row['user_id'];
    $_SESSION['role'] = 'admin';
    $_SESSION['username'] = $row['username'];
    header('Location: index.php'); exit;
  } else {
    $error = 'Invalid admin credentials';
  }
}
?>
<!doctype html>
<html><head>
<title>Admin Login</title>
<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
</head><body class='bg-light'>
<div class='container mt-5'><div class='row justify-content-center'><div class='col-md-4'>
<div class='card p-3'>
<h4 class='mb-3'>Admin Login</h4>
<?php if(!empty($error)) echo "<div class='alert alert-danger'>".esc($error)."</div>"; ?>
<form method='post'>
  <input class='form-control mb-2' name='username' placeholder='username' required>
  <input class='form-control mb-2' type='password' name='password' placeholder='password' required>
  <button class='btn btn-primary w-100'>Login</button>
</form>
<p class='mt-2'>Or <a href='employee_login.php'>Employee Login</a></p>
</div></div></div></div></body></html>
