<?php
session_start();
header("Content-Type: application/json");

require_once "db.php";

// Check if user is logged in & is admin
if (!isset($_SESSION['user_id']) || $_SESSION['usertype'] !== 'admin') {
    echo json_encode(["status" => "error", "message" => "Unauthorized access"]);
    exit;
}

// Ensure action exists
$action = $_POST['action'] ?? '';

if ($action === "approve") {
    $id = intval($_POST['id'] ?? 0);

    if ($id > 0) {
        try {
            $stmt = $conn->prepare("UPDATE documents SET status = 'Approved' WHERE id = ?");
            $stmt->execute([$id]);

            echo json_encode(["status" => "success", "message" => "Document approved successfully"]);
        } catch (PDOException $e) {
            echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid document ID"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid action"]);
}
