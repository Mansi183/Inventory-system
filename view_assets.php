<?php
include 'db.php';
include 'includes/auth_check_admin.php';

// Fetch all assets
$res = $conn->query("SELECT * FROM assets ORDER BY created_at DESC");

include 'includes/header_admin.php';
?>

<h2>Assets</h2>
<a class="btn btn-primary mb-3" href="add_asset.php">Add Asset</a>

<table class="table table-striped table-bordered">
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Type</th>
      <th>Serial</th>
      <th>Status</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($r = $res->fetch_assoc()): ?>
      <tr>
        <td><?= $r['asset_id'] ?></td>
        <td><?= esc($r['asset_name']) ?></td>
        <td><?= esc($r['asset_type']) ?></td>
        <td><?= esc($r['serial_number']) ?></td>
        <td><?= esc($r['status']) ?></td>
        <td>
          <a class="btn btn-sm btn-warning" href="edit_asset.php?id=<?= $r['asset_id'] ?>">Edit</a>
          <a class="btn btn-sm btn-danger"
             href="delete_asset.php?id=<?= $r['asset_id'] ?>"
             onclick="return confirm('Are you sure you want to delete this asset?');">
             Delete
          </a>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<?php include 'includes/footer.php'; ?>
