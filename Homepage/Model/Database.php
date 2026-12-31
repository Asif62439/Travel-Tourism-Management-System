<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli("localhost", "root", "", "travelgo");
$conn->set_charset("utf8mb4");
function run($sql, $params = []) {
    global $conn;
    $stmt = $conn->prepare($sql);
    if ($params) $stmt->bind_param(str_repeat("s", count($params)), ...$params);
    $stmt->execute();
    return $stmt;
}
