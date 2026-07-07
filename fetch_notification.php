<?php
require 'db.php';
header('Content-Type: application/json');
$uid = current_user_id();
$res = $conn->query("SELECT notif_id, message, is_read, created_at FROM notifications WHERE user_id={$uid} AND is_read=0 ORDER BY created_at DESC");
$out = [];
while($n=$res->fetch_assoc()) $out[] = $n;
echo json_encode($out);
