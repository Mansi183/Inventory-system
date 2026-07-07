<?php
if (empty($_SESSION['role']) || $_SESSION['role']!=='employee') {
    header('Location: employee_login.php'); exit;
}
?>