<?php
$host = "localhost";    // Database host
$user = "root";         // DB username
$pass = "007622";             // DB password
$db   = "dbbms";  // Database name

try {
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}
?>
