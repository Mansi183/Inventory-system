<?php
require 'db.php'; require 'includes/auth_check_admin.php'; include 'includes/header_admin.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $msg = trim($_POST['message'] ?? '');
  if ($msg) {
    $stmt = $conn->prepare("INSERT INTO notifications (user_id, message) VALUES (NULL, ?)");
    $stmt->bind_param("s",$msg); $stmt->execute();
    $_SESSION['msg']="Broadcast sent.";
    header('Location: notification.php'); exit;
  }
}
?>
<h3>Broadcast Notification</h3>
<?php if (!empty($_SESSION['msg'])): ?><div class="alert alert-info"><?= htmlspecialchars($_SESSION['msg']); unset($_SESSION['msg']); ?></div><?php endif; ?>
<form method="post">
  <div class="mb-3"><label class="form-label">Message</label><input class="form-control" name="message" required></div>
  <button class="btn btn-primary">Send</button>
</form>
<?php include 'includes/footer.php'; ?>
