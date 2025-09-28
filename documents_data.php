<?php
require_once "db.php";

$status = $_GET['status'] ?? 'All';

$sql = "SELECT d.id, r.fullname, d.doc_type, d.status, d.created_at
        FROM documents d
        JOIN residents r ON d.resident_id = r.id";

$params = [];

if ($status !== "All") {
    $sql .= " WHERE d.status = ?";
    $params[] = $status;
}

$sql .= " ORDER BY d.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<table class="table table-hover align-middle mb-0">
  <thead class="table-light">
    <tr>
      <th>#</th>
      <th>Resident</th>
      <th>Document Type</th>
      <th>Status</th>
      <th>Date Created</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($rows)): ?>
      <?php foreach ($rows as $i => $row): ?>
        <tr class="doc-row" data-id="<?= $row['id'] ?>">
          <td><?= $i+1 ?></td>
          <td><?= htmlspecialchars($row['fullname']) ?></td>
          <td><?= htmlspecialchars($row['doc_type']) ?></td>
          <td>
            <?php 
              $badge = "secondary";
              if ($row['status'] === "Pending") $badge = "warning";
              elseif ($row['status'] === "Approved") $badge = "success";
              elseif ($row['status'] === "Rejected") $badge = "danger";
            ?>
            <span class="badge bg-<?= $badge ?>"><?= $row['status'] ?></span>
          </td>
          <td><?= $row['created_at'] ?></td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr><td colspan="5" class="text-center text-muted">No records found</td></tr>
    <?php endif; ?>
  </tbody>
</table>

<script>
$(function(){
  // When a row is clicked
  $(".doc-row").on("click", function(){
    $(".doc-row").removeClass("table-active");
    $(this).addClass("table-active");

    let id = $(this).data("id");
    $.get("document_details.php", {id: id}, function(html){
      $("#docDetails").html(html);
    });
  });
});
</script>
