<?php
include "db.php";

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action == "add") {
    try {
        $stmt = $conn->prepare("INSERT INTO residents (fullname, address, birthdate) VALUES (?, ?, ?)");
        $stmt->execute([$_POST['fullname'], $_POST['address'], $_POST['birthdate']]);
        echo "success";
    } catch (Exception $e) {
        echo $e->getMessage();
    }
}

elseif ($action == "update") {
    try {
        $stmt = $conn->prepare("UPDATE residents SET fullname=?, address=?, birthdate=? WHERE id=?");
        $stmt->execute([$_POST['fullname'], $_POST['address'], $_POST['birthdate'], $_POST['id']]);
        echo "success";
    } catch (Exception $e) {
        echo $e->getMessage();
    }
}

elseif ($action == "delete") {
    try {
        $stmt = $conn->prepare("DELETE FROM residents WHERE id=?");
        $stmt->execute([$_POST['id']]);
        echo "success";
    } catch (Exception $e) {
        echo $e->getMessage();
    }
}

elseif ($action == "get") {
    $stmt = $conn->prepare("SELECT * FROM residents WHERE id=?");
    $stmt->execute([$_GET['id']]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode($row);
}
?>
