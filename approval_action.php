<?php
require_once "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $action = $_POST['action'] ?? null;

    if ($id && in_array($action, ['Approved','Rejected'])) {
        $stmt = $conn->prepare("UPDATE documents SET status = ? WHERE id = ?");
        $success = $stmt->execute([$action, $id]);

        if ($success) {
            echo json_encode(["status" => "success", "message" => "Document $action successfully"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to update document"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid request"]);
    }
}
?>
