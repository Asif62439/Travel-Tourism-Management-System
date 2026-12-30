<?php
require_once __DIR__ . "/../auth.php";
header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");
if (!isset($_SESSION["UserId"])) {
    http_response_code(403);
    echo json_encode(["error" => "Please log in."]);
    exit;
}
require_once __DIR__ . "/../Model/Booking.php";
$nid = textInput($_GET, "nid");
$date = textInput($_GET, "date");
if (!preg_match("/^[0-9]{8,10}$/D", $nid) ||
    !preg_match("/^\d{4}-\d{2}-\d{2}$/D", $date)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid request."]);
    exit;
}
echo json_encode(["exists" => bookingExists($nid, $date)]);
