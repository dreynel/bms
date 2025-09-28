<?php
require_once "db.php";

$sql = "SELECT d.id, r.fullname, d.doc_type, d.status, d.created_at
        FROM documents d
        JOIN residents r ON d.resident_id = r.id
        WHERE d.status = 'Pending'
        ORDER BY d.created_at DESC";

$stmt = $conn->query($sql);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>#</th>
      <th>Resident</th>
      <th>Document Type</th>
      <th>Status</th>
      <th>Date Created</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($rows)): ?>
      <?php foreach ($rows as $i => $row): ?>
        <tr>
          <td><?= $i+1 ?></td>
          <td><?= htmlspecialchars($row['fullname']) ?></td>
          <td><?= htmlspecialchars($row['doc_type']) ?></td>
          <td><span class="badge bg-warning"><?= $row['status'] ?></span></td>
          <td><?= $row['created_at'] ?></td>
          <td>
            <button class="btn btn-success btn-sm approve-btn" data-id="<?= $row['id'] ?>">Approve</button>
            <button class="btn btn-danger btn-sm reject-btn" data-id="<?= $row['id'] ?>">Reject</button>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr><td colspan="6" class="text-center">No pending requests</td></tr>
    <?php endif; ?>
  </tbody>
</table>
