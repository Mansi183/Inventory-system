<?php
include 'db.php';
include 'includes/auth_check_admin.php';
$res = $conn->query("SELECT notif_id, message FROM notifications WHERE status='unread' ORDER BY created_at DESC");
$notifs = [];
while($r = $res->fetch_assoc()){
  $notifs[] = $r;
}
$count = count($notifs);
echo json_encode(['count'=>$count, 'notifications'=>$notifs]);
?>