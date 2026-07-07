<?php
require 'db.php'; require 'includes/auth_check_admin.php';
$id = intval($_GET['id'] ?? 0);
if ($id) {
  $stmt = $conn->prepare("DELETE FROM assets WHERE asset_id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
}
header('Location: view_assest.php');
exit;
