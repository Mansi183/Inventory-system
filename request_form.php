<?php
include 'db.php'; include 'includes/auth_check_emp.php';
include 'includes/header_emp.php';
?>
<h3>Request Asset</h3>
<form id="requestForm" method="post" action="request_asset.php">
  <div class="mb-2">
    <label>Asset Type</label>
    <select id="asset_type" name="asset_type" class="form-select">
      <option value="">-- Select type --</option>
      <?php
      $res = $conn->query("SELECT DISTINCT asset_type FROM assets ORDER BY asset_type");
      while($r = $res->fetch_assoc()){
        echo "<option value=\"".$conn->real_escape_string($r['asset_type'])."\">".esc($r['asset_type'])."</option>";
      }
      ?>
    </select>
  </div>
  <div class="mb-2">
    <label>Details</label>
    <textarea id="details" name="details" class="form-control" rows="3"></textarea>
  </div>
  <button class="btn btn-primary" type="submit">Submit Request</button>
  <a class="btn btn-secondary" href="employee_dashboard.php">Cancel</a>
</form>
<?php include 'includes/footer_emp.php'; ?>
