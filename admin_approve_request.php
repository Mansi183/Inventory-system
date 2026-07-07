<?php
include 'db.php';
include 'includes/auth_check_admin.php';
$admin_name = $_SESSION['username'] ?? 'Admin';

// Handle actions
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $rid = (int)($_POST['request_id'] ?? 0);
  $action = $_POST['action'] ?? '';
  if ($rid && in_array($action, ['approve','wait','reject'])) {
    // fetch request
    $rq = $conn->prepare("SELECT ar.*, e.user_id, a.status AS asset_status FROM asset_requests ar LEFT JOIN employees e ON ar.emp_id=e.emp_id LEFT JOIN assets a ON ar.asset_id=a.asset_id WHERE ar.request_id=?");
    $rq->bind_param("i",$rid); $rq->execute(); $req = $rq->get_result()->fetch_assoc();
    if ($req) {
      if ($action==='approve') {
        // Only approve if asset available or no asset specified
        if (!empty($req['asset_id'])) {
          // check availability
          $asset_id = (int)$req['asset_id'];
          $st = $conn->prepare("SELECT status FROM assets WHERE asset_id=?");
          $st->bind_param("i",$asset_id); $st->execute(); $stres = $st->get_result()->fetch_assoc();
          if ($stres && $stres['status']!=='Available') {
            $_SESSION['msg']="Asset is not available."; header('Location: admin_approve_request.php'); exit;
          }
          // assign
          $asg = $conn->prepare("INSERT INTO asset_assignments (asset_id, emp_id, assign_date) VALUES (?,?, CURRENT_DATE)");
          $asg->bind_param("ii", $asset_id, $req['emp_id']); $asg->execute();
          // update asset status
          $up = $conn->prepare("UPDATE assets SET status='Assigned' WHERE asset_id=?");
          $up->bind_param("i",$asset_id); $up->execute();
        }
        // mark request approved
        $ur = $conn->prepare("UPDATE asset_requests SET status='Approved' WHERE request_id=?");
        $ur->bind_param("i",$rid); $ur->execute();
        // notify
        if (!empty($req['user_id'])) {
          $n = $conn->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
          $msg = "Your asset request #{$rid} has been approved.";
          $n->bind_param("is", $req['user_id'], $msg); $n->execute();
        }
      } elseif ($action==='wait') {
        $ur = $conn->prepare("UPDATE asset_requests SET status='Waiting' WHERE request_id=?");
        $ur->bind_param("i",$rid); $ur->execute();
      } else { // reject
        $ur = $conn->prepare("UPDATE asset_requests SET status='Rejected' WHERE request_id=?");
        $ur->bind_param("i",$rid); $ur->execute();
      }
    }
  }
  header('Location: admin_approve_request.php'); exit;
}

// Fetch pending/waiting requests with asset status
$sql = "SELECT 
            ar.request_id,
            ar.emp_id,
            ar.asset_id,
            ar.details,
            ar.status AS request_status,
            ar.request_date,
            e.emp_name,
            e.department,
            a.asset_name,
            a.asset_type,
            aa.assign_id,
            aa.return_date
        FROM asset_requests ar
        LEFT JOIN employees e ON ar.emp_id = e.emp_id
        LEFT JOIN assets a ON ar.asset_id = a.asset_id
        LEFT JOIN asset_assignments aa ON a.asset_id = aa.asset_id AND aa.return_date IS NULL
        WHERE ar.status IN ('Pending','Waiting')
        ORDER BY ar.request_date DESC";
$res = $conn->query($sql);

include 'includes/header_admin.php';
?>
<div class="container mt-2">
    <h2>Asset Requests</h2>
    <?php if (!empty($_SESSION['msg'])): ?><div class="alert alert-info"><?= htmlspecialchars($_SESSION['msg']); unset($_SESSION['msg']); ?></div><?php endif; ?>
    <?php if($res && $res->num_rows > 0): ?>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>Employee</th>
                    <th>Department</th>
                    <th>Asset</th>
                    <th>Type</th>
                    <th>Details</th>
                    <th>Current Status</th>
                    <th>Request Status</th>
                    <th>Requested</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php while($r = $res->fetch_assoc()): ?>
                <?php
                    $assetStatus = ($r['assign_id'] && !$r['return_date']) ? 'Assigned' : 'Available';
                    $statusClass = $assetStatus === 'Assigned' ? 'primary' : 'success';
                ?>
                <tr>
                    <td><?= $r['request_id'] ?></td>
                    <td><?= htmlspecialchars($r['emp_name']) ?></td>
                    <td><?= htmlspecialchars($r['department']) ?></td>
                    <td><?= htmlspecialchars($r['asset_name'] ?? 'Any/NA') ?></td>
                    <td><?= htmlspecialchars($r['asset_type'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($r['details']) ?></td>
                    <td><span class="badge bg-<?= $statusClass ?>"><?= $assetStatus ?></span></td>
                    <td><?= htmlspecialchars($r['request_status']) ?></td>
                    <td><?= htmlspecialchars($r['request_date']) ?></td>
                    <td>
                        <form method="post" class="d-flex gap-1 justify-content-center">
                            <input type="hidden" name="request_id" value="<?= $r['request_id'] ?>">
                            <button name="action" value="approve" class="btn btn-sm btn-success" <?= ($r['asset_id'] && $assetStatus === 'Assigned') ? 'disabled' : '' ?>>Approve</button>
                            <button name="action" value="wait" class="btn btn-sm btn-warning" <?= $assetStatus === 'Available' ? 'disabled' : '' ?>>Wait</button>
                            <button name="action" value="reject" class="btn btn-sm btn-danger">Reject</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <div class="alert alert-secondary mt-3">No pending requests.</div>
    <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
