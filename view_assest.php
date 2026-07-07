<?php
require 'db.php';
require 'includes/auth_check_admin.php';
include 'includes/header_admin.php';

// Single query with join (no nested queries)
$sql = "SELECT 
            a.asset_id,
            a.asset_name,
            a.asset_type,
            a.serial_number,
            a.status,
            e.emp_name,
            e.department
        FROM assets a
        LEFT JOIN asset_assignments aa 
            ON a.asset_id = aa.asset_id AND aa.return_date IS NULL
        LEFT JOIN employees e 
            ON aa.emp_id = e.emp_id
        ORDER BY a.created_at DESC";

$res = $conn->query($sql);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Assets</h3>
  <a class="btn btn-sm btn-dark" href="add_asset.php">Add Asset</a>
</div>

<div class="table-responsive">
  <table class="table table-bordered table-hover align-middle">
    <thead class="table-light">
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Type</th>
        <th>Serial</th>
        <th>Status</th>
        <th>Assigned To</th>
        <th>Department</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($a = $res->fetch_assoc()): ?>
        <tr>
          <td><?= $a['asset_id'] ?></td>
          <td><?= htmlspecialchars($a['asset_name']) ?></td>
          <td><?= htmlspecialchars($a['asset_type']) ?></td>
          <td><?= htmlspecialchars($a['serial_number']) ?></td>
          <td>
            <span class="badge bg-<?= $a['status']==='Available'?'success':($a['status']==='Assigned'?'primary':'warning') ?>">
              <?= htmlspecialchars($a['status']) ?>
            </span>
          </td>
          <td><?= !empty($a['emp_name']) ? htmlspecialchars($a['emp_name']) : '—' ?></td>
          <td><?= !empty($a['department']) ? htmlspecialchars($a['department']) : '—' ?></td>
          <td class="text-nowrap">
            <a class="btn btn-sm btn-primary" href="edit_asset.php?id=<?= $a['asset_id'] ?>">Edit</a>
            <a class="btn btn-sm btn-danger" 
               href="delete_asset.php?id=<?= $a['asset_id'] ?>"
               onclick="return confirm('Are you sure you want to delete this asset?');">
               Delete
            </a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php include 'includes/footer.php'; ?>
