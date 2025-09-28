<?php
require_once "db.php";

$where = "";
$params = [];

if (isset($_GET['filter'])) {
    $filter = $_GET['filter'];
    if ($filter === "daily") {
        $where = "WHERE DATE(d.created_at) = CURDATE()";
    } elseif ($filter === "monthly" && !empty($_GET['month']) && !empty($_GET['year'])) {
        $where = "WHERE MONTH(d.created_at) = ? AND YEAR(d.created_at) = ?";
        $params[] = $_GET['month'];
        $params[] = $_GET['year'];
    } elseif ($filter === "yearly" && !empty($_GET['year'])) {
        $where = "WHERE YEAR(d.created_at) = ?";
        $params[] = $_GET['year'];
    } elseif ($filter === "range" && !empty($_GET['start']) && !empty($_GET['end'])) {
        $where = "WHERE DATE(d.created_at) BETWEEN ? AND ?";
        $params[] = $_GET['start'];
        $params[] = $_GET['end'];
    }
}

$sql = "SELECT d.id, d.doc_type, d.status, d.created_at, r.fullname
        FROM documents d
        JOIN residents r ON d.resident_id = r.id
        $where
        ORDER BY d.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$docs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Resident Name</th>
            <th>Document Type</th>
            <th>Status</th>
            <th>Date Requested</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($docs): ?>
            <?php foreach ($docs as $row): ?>
              <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['fullname']) ?></td>
                <td><?= htmlspecialchars($row['doc_type']) ?></td>
                <td>
                  <?php $badgeClass = $row['status'] === 'Approved' ? 'success' : 'warning'; ?>
                  <span class="badge bg-<?= $badgeClass ?>">
                    <?= htmlspecialchars($row['status']) ?>
                  </span>
                </td>
                <td><?= htmlspecialchars($row['created_at']) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="text-center text-muted">No documents found</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
