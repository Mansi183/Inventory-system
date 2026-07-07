<?php
include 'db.php'; include 'includes/auth_check_admin.php';
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['mark_read'])){
  $id = (int)$_POST['mark_read'];
  $conn->query("UPDATE notifications SET status='read' WHERE notif_id=$id");
  header('Location: notifications.php'); exit;
}
$res = $conn->query("SELECT n.*, e.emp_name FROM notifications n LEFT JOIN employees e ON n.emp_id=e.emp_id ORDER BY n.created_at DESC");
include 'includes/header_admin.php';
?>
<h2>Notifications</h2>
<table class='table'>
<tr><th>When</th><th>Message</th><th>Employee</th><th>Action</th></tr>
<?php while($r=$res->fetch_assoc()): ?>
<tr>
  <td><?= $r['created_at'] ?></td>
  <td><?= esc($r['message']) ?></td>
  <td><?= esc($r['emp_name']) ?></td>
  <td>
    <?php if($r['status']=='unread'): ?>
      <form method='post' style='display:inline'><button name='mark_read' value='<?= $r['notif_id'] ?>' class='btn btn-sm btn-success'>Mark Read</button></form>
    <?php else: ?>
      <span class='text-muted'>Read</span>
    <?php endif; ?>
  </td>
</tr>
<?php endwhile; ?>
</table>
<?php include 'includes/footer.php'; ?>