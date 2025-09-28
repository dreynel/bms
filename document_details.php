<?php
include "db.php";

$id = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT d.*, r.fullname, r.address FROM documents d 
                        LEFT JOIN residents r ON d.resident_id = r.id 
                        WHERE d.id = ?");
$stmt->execute([$id]);
$doc = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$doc) {
  echo "<p class='text-danger'>Document not found.</p>";
  exit;
}
?>

<h4><?php echo htmlspecialchars($doc['doc_type']); ?></h4>
<p><strong>Resident:</strong> <?php echo htmlspecialchars($doc['fullname']); ?></p>
<p><strong>Status:</strong> 
  <span class="badge <?php echo ($doc['status']=='Pending'?'bg-warning':'bg-success'); ?>">
    <?php echo $doc['status']; ?>
  </span>
</p>
<p><strong>Requested At:</strong> <?php echo $doc['created_at']; ?></p>

<hr>

<div class="border p-3 bg-light rounded">
  <?php if ($doc['doc_type'] == "Barangay Clearance"): ?>
    <p>This certifies that <b><?php echo htmlspecialchars($doc['fullname']); ?></b> 
    residing at <b><?php echo htmlspecialchars($doc['address']); ?></b> 
    is a bona fide resident of this barangay.</p>
  <?php elseif ($doc['doc_type'] == "Certificate of Indigency"): ?>
    <p>This is to certify that <b><?php echo htmlspecialchars($doc['fullname']); ?></b> 
    is an indigent resident of our barangay and is in need of assistance.</p>
  <?php elseif ($doc['doc_type'] == "Barangay Business Clearance"): ?>
    <p>This certifies that <b><?php echo htmlspecialchars($doc['fullname']); ?></b> 
    has been granted clearance to operate a business within our barangay.</p>
  <?php endif; ?>
</div>

<?php if ($doc['status'] == "Approved"): ?>
  <button class="btn btn-success mt-3" onclick="window.open('print_document.php?id=<?php echo $doc['id']; ?>','_blank')">
    <i class="bi bi-printer"></i> Print
  </button>
<?php endif; ?>
