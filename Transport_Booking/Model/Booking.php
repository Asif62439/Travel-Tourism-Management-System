<?php
require_once __DIR__ . "/Database.php";

function addBooking($b) {
    global $conn;
    $stmt = $conn->prepare(
        "INSERT INTO transport_bookings (user_id, transport_type, transport_class, from_city,
        to_city, travel_date, passengers, full_name, email, phone,
        nationality, nid, payment, comment, photo)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    if (!$stmt) { return 0; }
    $stmt->bind_param("isssssissssssss", $b["userId"], $b["transportType"],
        $b["transportClass"], $b["from"], $b["to"], $b["travelDate"],
        $b["passengers"], $b["fullName"], $b["email"], $b["phone"],
        $b["nationality"], $b["nid"], $b["payment"], $b["comment"],
        $b["photo"]);
    $id = $stmt->execute() ? $stmt->insert_id : 0;
    $stmt->close();
    return $id;
}

function bookingExists($nid, $travelDate) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT id FROM transport_bookings WHERE nid = ? AND travel_date = ?");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("ss", $nid, $travelDate);
    if (!$stmt->execute()) { databaseError(); }
    $result = $stmt->get_result();
    if (!$result) { databaseError(); }
    $exists = $result->num_rows > 0;
    $stmt->close();
    return $exists;
}

function getUserBookings($userId) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM transport_bookings WHERE user_id = ? ORDER BY id DESC");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("i", $userId);
    if (!$stmt->execute()) { databaseError(); }
    $result = $stmt->get_result();
    if (!$result) { databaseError(); }
    $stmt->close();
    return $result;
}

function searchUserBookings($userId, $search) {
    global $conn;

 $stmt = $conn->prepare(
        "SELECT id, transport_type, from_city, to_city, travel_date
         FROM transport_bookings
         WHERE user_id = ?
         AND (transport_type LIKE ? OR from_city LIKE ?
         OR to_city LIKE ? OR travel_date LIKE ?)
         ORDER BY id DESC"
 );

    if (!$stmt) { databaseError(); }

    $keyword = "%" . $search . "%";
    $stmt->bind_param("issss", $userId, $keyword, $keyword, $keyword, $keyword);

    if (!$stmt->execute()) { databaseError(); }

    $result = $stmt->get_result();
    if (!$result) { databaseError(); }

    $stmt->close();
    return $result;
}

function getBookingForUser($id, $userId) {
    global $conn;

    $stmt = $conn->prepare(
        "SELECT * FROM transport_bookings WHERE id = ? AND user_id = ?"
    );

 if (!$stmt) { databaseError(); }

    $stmt->bind_param("ii", $id, $userId);

if (!$stmt->execute()) { databaseError(); }

    $result = $stmt->get_result();
if (!$result) { databaseError(); }

    $booking = $result->fetch_assoc();
    $stmt->close();

    return $booking;
}

function updateUserBooking($id, $userId, $travelDate, $passengers,
    $fullName, $email, $phone) {

    global $conn;

    $stmt = $conn->prepare(
        "UPDATE transport_bookings
         SET travel_date = ?, passengers = ?, full_name = ?,
             email = ?, phone = ?
         WHERE id = ? AND user_id = ?"
    );

 if (!$stmt) { return false; }

    $stmt->bind_param("sisssii", $travelDate, $passengers,
        $fullName, $email, $phone, $id, $userId);

    $ok = $stmt->execute();
    $stmt->close();

    return $ok;
}

function deleteUserBooking($id, $userId) {
    global $conn;

    $stmt = $conn->prepare(
        "DELETE FROM transport_bookings WHERE id = ? AND user_id = ?"
    );

if (!$stmt) { return false; }

    $stmt->bind_param("ii", $id, $userId);

    $ok = $stmt->execute();
    $stmt->close();

    return $ok;
}

