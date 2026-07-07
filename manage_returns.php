<?php
include 'db.php';
include 'includes/auth_check_admin.php';
include 'includes/header_admin.php';

// Handle Return Processing
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['return_id'])) {
    $assign_id = (int)$_POST['return_id'];

    // Step 1: Get current assignment
    $res = $conn->query("SELECT asset_id, emp_id FROM asset_assignments WHERE assign_id = $assign_id AND return_date IS NULL");
    if ($res && $row = $res->fetch_assoc()) {
        $asset_id = (int)$row['asset_id'];
        $emp_id = (int)$row['emp_id'];

        // Step 2: Mark the asset as returned
        $conn->query("UPDATE asset_assignments SET return_date = NOW() WHERE assign_id = $assign_id");
        $conn->query("UPDATE assets SET status = 'Available' WHERE asset_id = $asset_id");

        // Step 3: Notify the returning employee
        $msg = "You have successfully returned the asset.";
        $conn->query("INSERT INTO notifications (emp_id, message, status, created_at)
                      VALUES ($emp_id, '".$conn->real_escape_string($msg)."', 'unread', NOW())");

        // Step 4: Check for next employee in queue
        $nextQ = $conn->query("
            SELECT ar.request_id, e.emp_id, e.emp_name, e.department
            FROM asset_requests ar
            JOIN employees e ON ar.emp_id = e.emp_id
            WHERE ar.asset_id = $asset_id AND ar.status = 'pending'
            ORDER BY ar.request_date ASC
            LIMIT 1
        ");

        if ($nextQ && $nextQ->num_rows > 0) {
            $nextEmp = $nextQ->fetch_assoc();
            $next_emp = (int)$nextEmp['emp_id'];
            $next_req_id = (int)$nextEmp['request_id'];

            // Step 5: Assign asset to next employee
            $conn->query("INSERT INTO asset_assignments (emp_id, asset_id, assign_date)
                          VALUES ($next_emp, $asset_id, NOW())");

            // Step 6: Update asset and request status
            $conn->query("UPDATE assets SET status = 'Assigned' WHERE asset_id = $asset_id");
            $conn->query("UPDATE asset_requests SET status = 'approved' WHERE request_id = $next_req_id");

            // Step 7: Notify the next employee
            $msg = "Your request #$next_req_id has been approved. Asset has been assigned to you.";
            $conn->query("INSERT INTO notifications (emp_id, message, status, created_at)
                          VALUES ($next_emp, '".$conn->real_escape_string($msg)."', 'unread', NOW())");
        }
    }
}

// Fetch currently assigned assets
$res = $conn->query("
    SELECT a.asset_id, a.asset_name, a.asset_type, a.serial_number,
           aa.assign_id, aa.emp_id AS assigned_emp, e.emp_name AS assigned_to,
           (
             SELECT CONCAT(emp_name, ' (', department, ')')
             FROM employees emp
             JOIN asset_requests r ON r.emp_id = emp.emp_id
             WHERE r.asset_id = a.asset_id AND r.status = 'pending'
             ORDER BY r.request_date ASC
             LIMIT 1
           ) AS next_in_queue
    FROM assets a
    JOIN asset_assignments aa ON a.asset_id = aa.asset_id AND aa.return_date IS NULL
    JOIN employees e ON aa.emp_id = e.emp_id
    ORDER BY a.asset_name ASC
");

function esc($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>

<h2>Process Returns</h2>
<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Asset</th>
                <th>Type</th>
                <th>Serial</th>
                <th>Assigned To</th>
                <th>Next in Queue</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($r = $res->fetch_assoc()): ?>
                <tr>
                    <td><?= esc($r['asset_id']) ?></td>
                    <td><?= esc($r['asset_name']) ?></td>
                    <td><?= esc($r['asset_type']) ?></td>
                    <td><?= esc($r['serial_number']) ?></td>
                    <td><?= esc($r['assigned_to']) ?></td>
                    <td><?= $r['next_in_queue'] ? esc($r['next_in_queue']) : 'No pending request' ?></td>
                    <td>
                        <form method="post" onsubmit="return confirm('Process this return?');">
                            <input type="hidden" name="return_id" value="<?= $r['assign_id'] ?>">
                            <button type="submit" class="btn btn-sm btn-success">Process Return</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
