<?php
require 'db.php'; require 'includes/auth_check_admin.php'; include 'includes/header_admin.php';
$assets = $conn->query("SELECT asset_id, asset_name FROM assets WHERE status='Available' ORDER BY asset_name");
$emps = $conn->query("SELECT emp_id, emp_name, department FROM employees ORDER BY emp_name");

// Gather unique departments
$depts = [];
$deptRes = $conn->query("SELECT DISTINCT department FROM employees WHERE department IS NOT NULL AND department <> ''");
while($dr = $deptRes->fetch_assoc()) $depts[] = $dr['department'];

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $asset_id = (int)$_POST['asset_id'];
  $emp_id = !empty($_POST['emp_id']) ? (int)$_POST['emp_id'] : null;
  $department = !empty($_POST['department']) ? $_POST['department'] : null;

  if (!$emp_id && !$department) {
    $_SESSION['msg']="Please select an employee OR a department.";
    header('Location: assign_asset.php'); exit;
  }

  $asg = $conn->prepare("INSERT INTO asset_assignments (asset_id, emp_id, assign_date, return_date, remarks, department) VALUES (?,?,?,?,?,?)");
  // we'll store nulls appropriately
  $assign_date = date('Y-m-d');
  $return_date = null;
  $remarks = trim($_POST['remarks'] ?? '');
  $asg->bind_param("iissss", $asset_id, $emp_id, $assign_date, $return_date, $remarks, $department);
  // For mysqli bind, nulls need to be passed as null variables; adjust by building query differently if needed
  // Simpler approach: use prepared statement with explicit NULL handling
  if ($emp_id) {
    $stmt = $conn->prepare("INSERT INTO asset_assignments (asset_id, emp_id, assign_date, remarks) VALUES (?,?,CURRENT_DATE,?)");
    $stmt->bind_param("iis", $asset_id, $emp_id, $remarks);
    $stmt->execute();
  } else {
    $stmt = $conn->prepare("INSERT INTO asset_assignments (asset_id, emp_id, assign_date, remarks, department) VALUES (?,?,CURRENT_DATE,?,?)");
    $null = null;
    $stmt->bind_param("iiss", $asset_id, $null, $remarks, $department);
    $stmt->execute();
  }

  $up = $conn->prepare("UPDATE assets SET status='Assigned' WHERE asset_id=?");
  $up->bind_param("i", $asset_id); $up->execute();
  $_SESSION['msg']="Asset assigned.";
  header('Location: assign_asset.php'); exit;
}
?>
<h3>Assign Asset</h3>
<?php if (!empty($_SESSION['msg'])): ?><div class="alert alert-info"><?= htmlspecialchars($_SESSION['msg']); unset($_SESSION['msg']); ?></div><?php endif; ?>
<form method="post" class="row g-3">
  <div class="col-md-6"><label class="form-label">Asset</label>
    <select class="form-select" name="asset_id" required>
      <?php while($a=$assets->fetch_assoc()): ?>
        <option value="<?= $a['asset_id'] ?>"><?= htmlspecialchars($a['asset_name']) ?></option>
      <?php endwhile; ?>
    </select>
  </div>

  <div class="col-md-6">
    <label class="form-label">Assign To (choose either Employee OR Department)</label>
    <select class="form-select mb-2" name="emp_id">
      <option value="">-- Select Employee --</option>
      <?php while($e=$emps->fetch_assoc()): ?>
        <option value="<?= $e['emp_id'] ?>"><?= htmlspecialchars($e['emp_name'].' ('.$e['department'].')') ?></option>
      <?php endwhile; ?>
    </select>

    <select class="form-select" name="department">
      <option value="">-- Or select Department --</option>
      <?php foreach($depts as $d): ?>
        <option value="<?= htmlspecialchars($d) ?>"><?= htmlspecialchars($d) ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="col-md-12">
    <label class="form-label">Remarks (optional)</label>
    <input class="form-control" name="remarks">
  </div>

  <div class="col-12"><button class="btn btn-primary">Assign</button></div>
</form>
<?php include 'includes/footer.php'; ?>
