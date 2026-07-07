<?php
require 'db.php';
$id = (int)($_GET['id'] ?? 0);
if ($id) {
  $stmt = $conn->prepare("UPDATE notifications SET is_read=1 WHERE notif_id=?");
  $stmt->bind_param("i",$id); $stmt->execute();
}
header('Location: notifications.php');
exit;
