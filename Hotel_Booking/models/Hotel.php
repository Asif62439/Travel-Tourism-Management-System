<?php
require_once __DIR__ . "/Database.php";

function databaseError() {
    http_response_code(500);
    die("Database operation failed.");
}

require_once __DIR__ . "/Room.php";

function getHotels($search = "") {
    global $conn;
    $pattern = "%" . $search . "%";
    $stmt = $conn->prepare(
        "SELECT * FROM hotels
         WHERE name LIKE ? ORDER BY id");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("s", $pattern);
    if (!$stmt->execute()) { databaseError(); }
    $result = $stmt->get_result();
    $hotels = [];
    while ($row = $result->fetch_assoc()) {
        $hotels[$row["id"]] = $row;
    }
    $stmt->close();
    return $hotels;
}

function getHotel($id) {
    $hotels = getHotels();
    return $hotels[$id] ?? null;
}

function createBooking($data) {
    global $conn;
    $conn->begin_transaction();

    $stmt = $conn->prepare(
        "INSERT INTO customers (full_name, email, phone) VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("sss", $data["full_name"], $data["email"], $data["phone"]);
    if (!$stmt->execute()) { $conn->rollback(); databaseError(); }
    $customerId = $conn->insert_id;
    $stmt->close();

    $stmt = $conn->prepare(
        "INSERT INTO bookings (customer_id, hotel_id, room_type, checkin,
         checkout, adults, children, payment, requests, total)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) { $conn->rollback(); databaseError(); }
    $stmt->bind_param("iisssiissi", $customerId, $data["hotel_id"],
        $data["room_type"], $data["checkin"], $data["checkout"],
        $data["adults"], $data["children"], $data["payment"],
        $data["requests"], $data["total"]);
    if (!$stmt->execute()) { $conn->rollback(); databaseError(); }
    $bookingId = $conn->insert_id;
    $stmt->close();
    $conn->commit();
    return $bookingId;
}

function getBooking($id) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT b.*, c.full_name FROM bookings b
         JOIN customers c ON c.id = b.customer_id WHERE b.id = ?");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("i", $id);
    if (!$stmt->execute()) { databaseError(); }
    $booking = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $booking;
}
