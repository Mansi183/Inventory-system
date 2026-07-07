<?php
include 'db.php';
include 'includes/auth_check_admin.php';

// Handle request actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $req_id   = (int)($_POST['req_id'] ?? 0);
    $asset_id = (int)($_POST['asset_id'] ?? 0);

    if ($req_id && $asset_id) {
        $emp_id = $conn->query("SELECT emp_id FROM asset_requests WHERE request_id=$req_id")->fetch_assoc()['emp_id'];

        // Check if asset is currently assigned
        $assigned = $conn->query("SELECT aa.assign_id, e.emp_name FROM asset_assignments aa
                                  JOIN employees e ON aa.emp_id=e.emp_id
                                  WHERE aa.asset_id=$asset_id AND aa.return_date IS NULL")->fetch_assoc();

        if (isset($_POST['approve'])) {
            if (!$assigned) {
                // Assign asset
                $conn->query("INSERT INTO asset_assignments (emp_id, asset_id, assign_date) VALUES ($emp_id, $asset_id, NOW())");
                $conn->query("UPDATE assets SET status='Assigned' WHERE asset_id=$asset_id");
                $conn->query("UPDATE asset_requests SET status='approved' WHERE request_id=$req_id");

                $msg = "Your request #$req_id has been approved. Asset has been assigned to you.";
            } else {
                // Put on hold
                $conn->query("UPDATE asset_requests SET status='on-hold' WHERE request_id=$req_id");
                $msg = "Your request #$req_id is on hold. Asset is in use by {$assigned['emp_name']}. Please wait.";
            }

            // Notify employee
            $conn->query("INSERT INTO notifications (emp_id, message, status, created_at) VALUES ($emp_id,'".$conn->real_escape_string($msg)."','unread',NOW())");
        }

        if (isset($_POST['deny'])) {
            $conn->query("UPDATE asset_requests SET status='rejected' WHERE request_id=$req_id");
            $msg = "Your request #$req_id has been rejected by admin.";

            // Notify employee
            $conn->query("INSERT INTO notifications (emp_id, message, status, created_at) VALUES ($emp_id,'".$conn->real_escape_string($msg)."','unread',NOW())");
        }
    }
}

// Fetch requests
$res = $conn->query("
SELECT r.request_id, r.emp_id, r.asset_id, r.details,
       COALESCE(r.status, 'pending') AS status,
       r.request_date,
       e.emp_name,
       a.asset_name, a.asset_type,
       (SELECT e2.emp_name FROM employees e2
        JOIN asset_assignments x ON e2.emp_id=x.emp_id
        WHERE x.asset_id=a.asset_id AND x.return_date IS NULL LIMIT 1) AS assigned_to
FROM asset_requests r
JOIN employees e ON r.emp_id=e.emp_id
LEFT JOIN assets a ON r.asset_id=a.asset_id
ORDER BY r.request_date DESC
");

function esc($str) { return htmlspecialchars($str, ENT_QUOTES, 'UTF-8'); }
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Asset Requests</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-3">
<h2>Manage Asset Requests</h2>
<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>When</th>
      <th>Employee</th>
      <th>Type / Asset</th>
      <th>Details</th>
      <th>Status</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($r = $res->fetch_assoc()): ?>
      <tr>
        <td><?= esc($r['request_date']); ?></td>
        <td><?= esc($r['emp_name']); ?></td>
        <td>
          <?= esc($r['asset_type']); ?><br>
          <?= esc($r['asset_name']); ?><br>
          <?php if ($r['assigned_to']): ?>
            <span class="badge bg-danger">In Use → <?= esc($r['assigned_to']); ?></span>
          <?php else: ?>
            <span class="badge bg-success">Available</span>
          <?php endif; ?>
        </td>
        <td><?= esc($r['details']); ?></td>
        <td>
          <?php
            if ($r['status'] === 'pending') echo '<span class="badge bg-warning text-dark">Pending</span>';
            elseif ($r['status'] === 'approved') echo '<span class="badge bg-success">Approved</span>';
            elseif ($r['status'] === 'on-hold') echo '<span class="badge bg-info text-dark">On Hold</span>';
            elseif ($r['status'] === 'rejected') echo '<span class="badge bg-danger">Rejected</span>';
          ?>
        </td>
        <td>
          <?php if ($r['status'] === 'pending' || $r['status'] === ''): ?>
            <form method="post" class="d-inline">
              <input type="hidden" name="req_id" value="<?= (int)$r['request_id']; ?>">
              <input type="hidden" name="asset_id" value="<?= (int)$r['asset_id']; ?>">
              <?php if ($r['assigned_to']): ?>
                <button name="approve" class="btn btn-sm btn-warning">Put on Hold</button>
              <?php else: ?>
                <button name="approve" class="btn btn-sm btn-success">Approve</button>
              <?php endif; ?>
              <button name="deny" class="btn btn-sm btn-danger" onclick="return confirm('Reject this request?')">Reject</button>
            </form>
          <?php else: ?>
            <span class="text-muted">No actions</span>
          <?php endif; ?>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
</body>
</html>

