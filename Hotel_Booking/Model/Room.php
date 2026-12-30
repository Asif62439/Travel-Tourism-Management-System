<?php
require_once __DIR__ . "/Database.php";

function runQuery($sql, $types = "", $values = []) {
    global $conn;
    $stmt = $conn->prepare($sql);
    if (!$stmt) { databaseError(); }
    if ($types !== "") { $stmt->bind_param($types, ...$values); }
    if (!$stmt->execute() && $stmt->errno !== 1062) { databaseError(); }
    return $stmt;
}

// READ: associative array of room key => details
function getRoomTypes() {
    $result = runQuery("SELECT * FROM room_types ORDER BY price")->get_result();
    $rooms = [];
    while ($row = $result->fetch_assoc()) {
        $row["max"] = (int) $row["max_guests"];
        $rooms[$row["room_key"]] = $row;
    }
    return $rooms;
}

// CREATE (returns false if the name is already used)
function addRoom($key, $r) {
    return runQuery("INSERT INTO room_types (room_key, name, beds, max_guests, price, facilities)
        VALUES (?, ?, ?, ?, ?, ?)", "sssiis",
        [$key, $r["name"], $r["beds"], $r["max_guests"], $r["price"], $r["facilities"]])->errno === 0;
}

// UPDATE
function updateRoom($key, $r) {
    return runQuery("UPDATE room_types SET name = ?, beds = ?, max_guests = ?, price = ?,
        facilities = ? WHERE room_key = ?", "ssiiss",
        [$r["name"], $r["beds"], $r["max_guests"], $r["price"], $r["facilities"], $key])->errno === 0;
}

// DELETE (refused when a booking uses the room type)
function deleteRoom($key) {
    $used = runQuery("SELECT COUNT(*) AS total FROM bookings WHERE room_type = ?", "s", [$key])
        ->get_result()->fetch_assoc();
    if ($used["total"] > 0) { return false; }
    runQuery("DELETE FROM room_types WHERE room_key = ?", "s", [$key]);
    return true;
}
