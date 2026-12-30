<?php
require_once __DIR__ . "/Database.php";

function findAdmin($username) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
    if (!$stmt) { die("Database operation failed."); }
    $stmt->bind_param("s", $username);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}
