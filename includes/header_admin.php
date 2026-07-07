<?php include 'db.php'; include 'includes/auth_check_admin.php'; ?>
<!doctype html><html><head>
<meta charset='utf-8'><title>GSL Inventory - Admin</title>
<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
</head><body>
<nav class='navbar navbar-expand-lg navbar-dark bg-dark'>
<div class='container'>
  <a class='navbar-brand' href='index.php'>GSL Inventory (Admin)</a>
  <div class='collapse navbar-collapse show'><ul class='navbar-nav me-auto mb-2 mb-lg-0'><li class='nav-item'><a class='nav-link' href='manage_requests.php'>Manage Requests</a></li><li class='nav-item'><a class='nav-link' href='manage_returns.php'>Process Returns</a></li></ul></div>
  <div class='d-flex align-items-center'>
    <div id='notifBell' class='me-3' style='position:relative;cursor:pointer'>
      <span class='text-white'>🔔</span>
      <span id='notifCount' class='badge bg-danger' style='position:absolute;top:-8px;right:-8px;display:none'>0</span>
    </div>
    <span class='text-white me-3'><?= isset($_SESSION['username'])?esc($_SESSION['username']):'' ?></span>
    <a class='btn btn-sm btn-outline-light' href='logout.php'>Logout</a>
  </div>
</div>
</nav>
<div class='container mt-4'>
<script>
// Polling for notifications every 5 seconds
function fetchNotifs(){
  fetch('fetch_notifications.php')
    .then(r=>r.json())
    .then(data=>{
      if(data.count>0){
        document.getElementById('notifCount').style.display='inline-block';
        document.getElementById('notifCount').innerText = data.count;
      } else {
        document.getElementById('notifCount').style.display='none';
      }
      if(data.notifications && data.notifications.length>0){
        data.notifications.forEach(n=>{
          Swal.fire({
            title: 'New Notification',
            text: n.message,
            icon: 'info',
            toast: true,
            position: 'top-right',
            timer: 7000,
            showConfirmButton: true
          });
        });
      }
    }).catch(e=>console.log(e));
}
setInterval(fetchNotifs,5000);
document.addEventListener('DOMContentLoaded', fetchNotifs);
document.getElementById('notifBell')?.addEventListener('click', function(){
  window.location.href='notifications.php';
});
</script>
