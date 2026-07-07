<?php include 'db.php'; include 'includes/auth_check_admin.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $n=$conn->real_escape_string($_POST['asset_name']);
  $t=$conn->real_escape_string($_POST['asset_type']);
  $s=$conn->real_escape_string($_POST['serial_number']);
  $pd=$_POST['purchase_date']?:NULL;
  $v=$conn->real_escape_string($_POST['vendor']);
  $c=$_POST['cost']?:0;
  $conn->query("INSERT INTO assets(asset_name,asset_type,serial_number,purchase_date,vendor,cost,status) VALUES('$n','$t','$s',".($pd?"'".$pd."'":"NULL").",'$v','$c','Available')");
  header('Location: view_assets.php'); exit;
}
include 'includes/header_admin.php';
?>
<h2>Add Asset</h2>
<form method='post'>
<div class='row g-2'><div class='col-md-6'><input name='asset_name' class='form-control' placeholder='Name'></div>
<div class='col-md-6'><input name='asset_type' class='form-control' placeholder='Type'></div>
<div class='col-md-4'><input name='serial_number' class='form-control' placeholder='Serial'></div>
<div class='col-md-4'><input type='date' name='purchase_date' class='form-control'></div>
<div class='col-md-4'><input name='vendor' class='form-control' placeholder='Vendor'></div>
<div class='col-md-3 mt-2'><input name='cost' class='form-control' placeholder='Cost'></div>
<div class='col-md-3 mt-2'><button class='btn btn-primary'>Save</button></div></div>
</form>
<?php include 'includes/footer.php'; ?>