<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/header_emp.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$emp_id = $_SESSION['emp_id'] ?? 0;
if (!$emp_id) {
    header("Location: login.php");
    exit;
}

// Escape function
function esc($str) { return htmlspecialchars($str, ENT_QUOTES, 'UTF-8'); }

// Fetch notifications
$notes = $conn->query("
    SELECT notif_id, message, created_at
    FROM notifications
    WHERE emp_id=$emp_id AND status='unread'
    ORDER BY created_at DESC
");

// Fetch assigned assets
$assigned = $conn->query("
    SELECT aa.assign_id, a.asset_name, a.asset_type, aa.assign_date, aa.return_date
    FROM asset_assignments aa
    JOIN assets a ON aa.asset_id = a.asset_id
    WHERE aa.emp_id=$emp_id
    ORDER BY aa.assign_date DESC
");

// Fetch employee requests
$requests = $conn->query("
    SELECT r.request_id, a.asset_name, a.asset_type, r.details, r.request_date
    FROM asset_requests r
    JOIN assets a ON r.asset_id = a.asset_id
    WHERE r.emp_id = $emp_id
    ORDER BY r.request_date DESC
");
?>

<div class="container mt-4">
    <h2>Welcome, <?= esc($_SESSION['emp_name']) ?></h2>

    <!-- Notifications -->
    <div class="card mb-4 shadow">
        <div class="card-header bg-warning text-dark"><h5>Notifications</h5></div>
        <div class="card-body">
            <ul id="notifications-list">
                <?php while ($n = $notes->fetch_assoc()): ?>
                    <li>
                        <?= esc($n['message']) ?> 
                        <small>(<?= esc($n['created_at']) ?>)</small>
                    </li>
                    <?php
                        $nid = (int)$n['notif_id'];
                        $conn->query("UPDATE notifications SET status='read' WHERE notif_id=$nid");
                    ?>
                <?php endwhile; ?>
                <?php if ($notes->num_rows === 0): ?>
                    <li class="text-muted">No new notifications.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <!-- Assigned Assets -->
    <div class="card mb-4 shadow">
        <div class="card-header bg-dark text-white"><h5>Your Assigned Assets</h5></div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Asset</th>
                        <th>Type</th>
                        <th>Assigned On</th>
                        <th>Return Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($assigned && $assigned->num_rows > 0): ?>
                    <?php while ($r = $assigned->fetch_assoc()): ?>
                        <tr>
                            <td><?= esc($r['asset_name']) ?></td>
                            <td><?= esc($r['asset_type']) ?></td>
                            <td><?= esc($r['assign_date']) ?></td>
                            <td><?= $r['return_date'] ? esc($r['return_date']) : 'Not set' ?></td>
                            <td>
                                <?php if (!$r['return_date']): ?>
                                    <a class="btn btn-sm btn-warning" href="return_request.php?assign_id=<?= $r['assign_id'] ?>">Request Return</a>
                                <?php else: ?>
                                    <span class="text-success">Return Requested</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center">No assets assigned yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Request New Asset -->
    <div class="card mb-4 shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Request New Asset</h5>
        </div>
        <div class="card-body">
            <form method="post" action="request_asset.php" onsubmit="return showRequestSuccess();">
                <div class="row g-2">
                    <!-- Dropdown for ALL Assets -->
                    <div class="col-md-6">
                        <select name="asset_id" class="form-select" required>
                            <option value="" disabled selected>Select Asset</option>
                            <?php
                            $assets = $conn->query("SELECT asset_id, asset_name, asset_type FROM assets ORDER BY asset_name ASC");
                            if ($assets && $assets->num_rows > 0) {
                                while ($a = $assets->fetch_assoc()) {
                                    echo "<option value='".esc($a['asset_id'])."'>".esc($a['asset_name'])." (".esc($a['asset_type']).")</option>";
                                }
                            } else {
                                echo "<option disabled>No assets found</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Reason / Details -->
                    <div class="col-md-4">
                        <textarea name="details" class="form-control" rows="1" placeholder="Reason / Notes" required></textarea>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100">Request</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

                 
    <!-- My Requests -->
    <div class="card shadow">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0">My Requests</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Asset</th>
                    <th>Type</th>
                    <th>Reason</th>
                    <th>Requested On</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $requests = $conn->query("SELECT r.request_id, a.asset_name, a.asset_type, r.details, r.request_date, r.status
                FROM asset_requests r
                JOIN assets a ON r.asset_id = a.asset_id
                WHERE r.emp_id = $emp_id
                ORDER BY r.request_date DESC
            ");
            if ($requests && $requests->num_rows > 0):
                while ($req = $requests->fetch_assoc()):
            ?>
                <tr>
                    <td><?= esc($req['asset_name']) ?></td>
                    <td><?= esc($req['asset_type']) ?></td>
                    <td><?= esc($req['details']) ?></td>
                    <td><?= esc($req['request_date']) ?></td>
                    <td>
                        <?php if (strtolower($req['status']) == 'approved'): ?>
                            <span class="badge bg-success">Approved</span>
                        <?php elseif (strtolower($req['status']) == 'rejected'): ?>
                             <span class="badge bg-danger">Rejected</span>
                        <?php elseif (strtolower($req['status']) == 'waiting'): ?>
                            <span class="badge bg-warning text-dark">Waiting</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Pending</span>
                        <?php endif; ?>
                    </td>

                </tr>
            <?php
                endwhile;
            else:
            ?>
                <tr>
                    <td colspan="5" class="text-center">No requests made yet.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</div>

<script>
// AJAX submit for new asset request
document.getElementById('request-form').addEventListener('submit', function(e){
    e.preventDefault();
    let formData = new FormData(this);

    fetch('request_asset.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        let msgDiv = document.getElementById('request-msg');
        if(data.success) {
            msgDiv.innerHTML = '<span class="text-success">✅ Request submitted successfully!</span>';

            // Add new request to "My Requests" table
            let tbody = document.querySelector('#my-requests-table tbody');
            let row = document.createElement('tr');
            row.innerHTML = `
                <td>${data.asset_name}</td>
                <td>${data.asset_type}</td>
                <td>${data.details}</td>
                <td>${data.request_date}</td>
                <td><span class="badge bg-secondary">Pending</span></td>
            `;
            tbody.prepend(row);

            this.reset();
        } else {
            msgDiv.innerHTML = '<span class="text-danger">❌ '+data.message+'</span>';
        }
    })
    .catch(err => {
        console.error(err);
        document.getElementById('request-msg').innerHTML = '<span class="text-danger">❌ Something went wrong.</span>';
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer_emp.php'; ?>

