<?php
require 'db.php'; require 'includes/auth_check_admin.php'; include 'includes/header_admin.php';
$active = $conn->query("SELECT aa.assign_id, a.asset_name, e.emp_name, aa.assign_date
                        FROM asset_assignments aa 
                        JOIN assets a ON aa.asset_id=a.asset_id
                        JOIN employees e ON aa.emp_id=e.emp_id
                        WHERE aa.return_date IS NULL ORDER BY aa.assign_date DESC");
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $assign_id = (int)$_POST['assign_id'];
  // get asset_id to set status
  $q = $conn->prepare("SELECT asset_id FROM asset_assignments WHERE assign_id=?");
  $q->bind_param("i",$assign_id); $q->execute(); $asset_id = $q->get_result()->fetch_assoc()['asset_id'] ?? null;
  $up = $conn->prepare("UPDATE asset_assignments SET return_date=CURRENT_DATE WHERE assign_id=?");
  $up->bind_param("i",$assign_id); $up->execute();
  if ($asset_id) { $ua = $conn->prepare("UPDATE assets SET status='Available' WHERE asset_id=?"); $ua->bind_param("i",$asset_id); $ua->execute(); }
  $_SESSION['msg']="Asset returned.";
  header('Location: return_asset.php'); exit;
}
?>
<h3>Return Asset</h3>
<?php if (!empty($_SESSION['msg'])): ?><div class="alert alert-info"><?= htmlspecialchars($_SESSION['msg']); unset($_SESSION['msg']); ?></div><?php endif; ?>
<div class="table-responsive">
<table class="table table-bordered align-middle">
  <thead><tr><th>Asset</th><th>Employee</th><th>Assigned On</th><th>Action</th></tr></thead>
  <tbody>
    <?php while($r=$active->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($r['asset_name']) ?></td>
        <td><?= htmlspecialchars($r['emp_name']) ?></td>
        <td><?= htmlspecialchars($r['assign_date']) ?></td>
        <td>
          <form method="post">
            <input type="hidden" name="assign_id" value="<?= $r['assign_id'] ?>">
            <button class="btn btn-sm btn-success">Mark Returned</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
</div>
<?php include 'includes/footer.php'; ?>
