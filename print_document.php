<?php
include "db.php";

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT d.*, r.fullname, r.address, r.birthdate 
                         FROM documents d 
                         LEFT JOIN residents r ON d.resident_id = r.id 
                         WHERE d.id = ?");
$stmt->execute([$id]);
$doc = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Print Document</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body onload="window.print()">
  <div class="container mt-5">
    <h2 class="text-center"><?= htmlspecialchars($doc['doc_type']) ?></h2>
    <p><b>Resident:</b> <?= htmlspecialchars($doc['fullname']) ?></p>
    <p><b>Address:</b> <?= htmlspecialchars($doc['address']) ?></p>
    <p><b>Birthdate:</b> <?= htmlspecialchars($doc['birthdate']) ?></p>
    <p><b>Status:</b> <?= htmlspecialchars($doc['status']) ?></p>
    <p><b>Date Issued:</b> <?= $doc['created_at'] ?></p>
    <hr>
    <p class="text-end">_________________________<br>Barangay Captain</p>
  </div>
</body>
</html>
