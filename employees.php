<?php
require 'db.php'; require 'includes/auth_check_admin.php'; include 'includes/header_admin.php';
$emps = $conn->query("SELECT e.*, u.username FROM employees e LEFT JOIN users u ON e.user_id=u.user_id ORDER BY e.created_at DESC");
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Employees</h3>
  <a href="create_employee.php" class="btn btn-sm btn-dark">Create Employee</a>
</div>
<div class="table-responsive">
<table class="table table-striped align-middle">
  <thead><tr><th>ID</th><th>Name</th><th>Department</th><th>Email</th><th>User</th></tr></thead>
  <tbody>
    <?php while($e=$emps->fetch_assoc()): ?>
      <tr>
        <td><?= $e['emp_id'] ?></td>
        <td><?= htmlspecialchars($e['emp_name']) ?></td>
        <td><?= htmlspecialchars($e['department']) ?></td>
        <td><?= htmlspecialchars($e['email']) ?></td>
        <td><?= htmlspecialchars($e['username']) ?></td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
</div>
<?php include 'includes/footer.php'; ?>
