<?php
require 'db.php'; require 'includes/auth_check_admin.php';
$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: view_assest.php'); exit; }
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $stmt = $conn->prepare("UPDATE assets SET asset_name=?, asset_type=?, serial_number=?, purchase_date=?, vendor=?, cost=?, status=? WHERE asset_id=?");
  $stmt->bind_param("sssssdsi", $_POST['name'], $_POST['type'], $_POST['serial'], $_POST['purchase_date'], $_POST['vendor'], $_POST['cost'], $_POST['status'], $id);
  $stmt->execute();
  header('Location: view_assest.php'); exit;
}
$res = $conn->prepare("SELECT * FROM assets WHERE asset_id=?");
$res->bind_param("i",$id); $res->execute(); $asset = $res->get_result()->fetch_assoc();
include 'includes/header_admin.php';
?>
<h3>Edit Asset</h3>
<form method="post" class="row g-3">
  <div class="col-md-6"><label class="form-label">Name</label><input class="form-control" name="name" value="<?= htmlspecialchars($asset['asset_name']) ?>" required></div>
  <div class="col-md-6"><label class="form-label">Type</label><input class="form-control" name="type" value="<?= htmlspecialchars($asset['asset_type']) ?>" required></div>
  <div class="col-md-6"><label class="form-label">Serial</label><input class="form-control" name="serial" value="<?= htmlspecialchars($asset['serial_number']) ?>"></div>
  <div class="col-md-6"><label class="form-label">Purchase Date</label><input type="date" class="form-control" name="purchase_date" value="<?= htmlspecialchars($asset['purchase_date']) ?>"></div>
  <div class="col-md-6"><label class="form-label">Vendor</label><input class="form-control" name="vendor" value="<?= htmlspecialchars($asset['vendor']) ?>"></div>
  <div class="col-md-3"><label class="form-label">Cost</label><input type="number" step="0.01" class="form-control" name="cost" value="<?= htmlspecialchars($asset['cost']) ?>"></div>
  <div class="col-md-3"><label class="form-label">Status</label>
    <select class="form-select" name="status">
      <?php foreach (['Available','Assigned','In Use'] as $s): ?>
        <option <?= $asset['status']===$s ? 'selected':'' ?> value="<?= $s ?>"><?= $s ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-12"><button class="btn btn-primary">Update</button></div>
</form>
<?php include 'includes/footer.php'; ?>
