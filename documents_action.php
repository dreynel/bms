<?php
require_once "db.php";
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $resident_id = $_POST['resident_id'] ?? '';
        $doc_type = $_POST['doc_type'] ?? '';

        if ($resident_id && $doc_type) {
            $stmt = $conn->prepare("INSERT INTO documents (resident_id, doc_type) VALUES (?, ?)");
            $success = $stmt->execute([$resident_id, $doc_type]);

            if ($success) {
                echo json_encode(["status" => "success"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Failed to add document."]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "All fields are required."]);
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? '';
        if ($id) {
            $stmt = $conn->prepare("DELETE FROM documents WHERE id = ?");
            $success = $stmt->execute([$id]);

            if ($success) {
                echo json_encode(["status" => "success", "message" => "Document deleted successfully."]);
            } else {
                echo json_encode(["status" => "error", "message" => "Failed to delete document."]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Invalid document ID."]);
        }
    }
}
?>
