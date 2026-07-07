<?php include 'includes/header_admin.php'; include 'includes/auth_check_admin.php';
$totAssets = $conn->query("SELECT COUNT(*) AS c FROM assets")->fetch_assoc()['c'];
$assigned = $conn->query("SELECT COUNT(*) AS c FROM asset_assignments WHERE return_date IS NULL")->fetch_assoc()['c'];
$available = $conn->query("SELECT COUNT(*) AS c FROM assets WHERE status='Available'")->fetch_assoc()['c'];
$pendingReq = $conn->query("SELECT COUNT(*) AS c FROM asset_requests WHERE status='pending'")->fetch_assoc()['c'];
?>
<h1>Admin Dashboard</h1>
<div class='row g-3'>
  <div class='col-md-3'><div class='card p-3'><h5>Total Assets</h5><p class='display-6'><?= $totAssets ?></p></div></div>
  <div class='col-md-3'><div class='card p-3'><h5>Assigned</h5><p class='display-6'><?= $assigned ?></p></div></div>
  <div class='col-md-3'><div class='card p-3'><h5>Available</h5><p class='display-6'><?= $available ?></p></div></div>
  <div class='col-md-3'><div class='card p-3'><h5>Pending Requests</h5><p class='display-6'><?= $pendingReq ?></p></div></div>
</div>
<div class='mt-4'><a href='manage_requests.php' class='btn btn-success me-2'>Manage Asset Requests</a><a href='manage_returns.php' class='btn btn-secondary me-2'>Process Returns</a><a href='view_assets.php' class='btn btn-primary'>Manage Assets</a> <a href='reports.php' class='btn btn-secondary'>Reports</a> <a href='notifications.php' class='btn btn-outline-primary'>View Notifications</a></div>
<?php include 'includes/footer.php'; ?>