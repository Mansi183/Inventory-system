<?php
require_once 'db.php';
require_once 'includes/auth_check_admin.php';

// --- Filter handling ---
$filter = $_GET['filter'] ?? '';
$allowedFilters = ['assigned', 'available', ''];
if (!in_array($filter, $allowedFilters, true)) {
    $filter = '';
}

$where = '';
if ($filter === 'assigned') {
    // Show only actively assigned assets
    $where = "WHERE aa.assign_id IS NOT NULL AND aa.return_date IS NULL";
} elseif ($filter === 'available') {
    // Show never-assigned or returned assets
    $where = "WHERE aa.assign_id IS NULL OR aa.return_date IS NOT NULL";
}

// --- Main query ---
$sql = "
    SELECT
        a.asset_name,
        a.asset_type,
        e.emp_name,
        e.department,
        aa.assign_date,
        aa.return_date,
        CASE
            WHEN aa.assign_id IS NOT NULL AND aa.return_date IS NULL THEN 'Assigned'
            ELSE 'Available'
        END AS status
    FROM assets a
    LEFT JOIN asset_assignments aa ON a.asset_id = aa.asset_id
    LEFT JOIN employees e ON aa.emp_id = e.emp_id
    $where
    ORDER BY aa.assign_date DESC
";

$res = $conn->query($sql);

include 'includes/header_admin.php';
?>

<h2>Admin Report</h2>

<form method="get" class="mb-3">
  <select name="filter" class="form-select w-auto d-inline">
    <option value="" <?= $filter === '' ? 'selected' : '' ?>>All</option>
    <option value="assigned" <?= $filter === 'assigned' ? 'selected' : '' ?>>Assigned</option>
    <option value="available" <?= $filter === 'available' ? 'selected' : '' ?>>Available</option>
  </select>
  <button type="submit" class="btn btn-secondary">Apply</button>
  <a class="btn btn-success" href="reports.php?export=csv&filter=<?= urlencode($filter) ?>">Export CSV</a>
</form>

<?php
// --- CSV Export ---
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="admin_report.csv"');

    $out = fopen('php://output', 'w');
    fputcsv($out, ['Asset', 'Type', 'Employee', 'Department', 'Assign Date', 'Return Date', 'Status']);

    $res2 = $conn->query($sql);
    while ($r = $res2->fetch_assoc()) {
        fputcsv($out, [
            $r['asset_name'] ?? '',
            $r['asset_type'] ?? '',
            $r['emp_name'] ?? '',
            $r['department'] ?? '',
            $r['assign_date'] ?? '',
            $r['return_date'] ?: '',  // leave blank if null
            $r['status'] ?? ''
        ]);
    }
    fclose($out);
    exit;
}
?>

<table class="table">
  <thead>
    <tr>
      <th>Asset</th>
      <th>Type</th>
      <th>Employee</th>
      <th>Department</th>
      <th>Assign Date</th>
      <th>Return Date</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($r = $res->fetch_assoc()): ?>
      <tr>
        <td><?= esc($r['asset_name'] ?? '') ?></td>
        <td><?= esc($r['asset_type'] ?? '') ?></td>
        <td><?= esc($r['emp_name'] ?? '') ?></td>
        <td><?= esc($r['department'] ?? '') ?></td>
        <td><?= esc($r['assign_date'] ?? '') ?></td>
        <td><?= $r['return_date'] ? esc($r['return_date']) : '' ?></td>
        <td><?= esc($r['status'] ?? '') ?></td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<?php include 'includes/footer.php'; ?>
