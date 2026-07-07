<?php
include 'db.php'; include 'includes/auth_check_emp.php';
$assign_id = (int)($_GET['assign_id'] ?? 0);
if($assign_id){
  if($_SERVER['REQUEST_METHOD']==='POST'){
    $ret = $_POST['return_date'] ?: date('Y-m-d');
    $conn->query("UPDATE asset_assignments SET return_date='".$conn->real_escape_string($ret)."' WHERE assign_id=$assign_id");
    $emp_id = $_SESSION['emp_id'];
    $msg = "{$_SESSION['emp_name']} requested return for assignment $assign_id on $ret";
    $conn->query("INSERT INTO notifications(emp_id, message) VALUES($emp_id, '".$conn->real_escape_string($msg)."')");
    header('Location: employee_dashboard.php'); exit;
  } else {
    include 'includes/header_emp.php';
    ?>
    <h3>Return Request</h3>
    <form method='post'>
      <div class='mb-2'><label>Return Date</label><input type='date' name='return_date' class='form-control'></div>
      <button class='btn btn-primary'>Submit Return Request</button>
      <a class='btn btn-secondary' href='employee_dashboard.php'>Cancel</a>
    </form>
    <?php include 'includes/footer_emp.php';
  }
} else { header('Location: employee_dashboard.php'); exit; }
?>