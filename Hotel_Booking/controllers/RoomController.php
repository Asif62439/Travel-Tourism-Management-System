<?php
require_once __DIR__ . "/../models/Hotel.php";

function manageRooms($errors = [], $old = null) {
    requireAdmin("hotel");
    $rooms = getRoomTypes();
    $editKey = textInput($_GET, "edit");
    if (!isset($rooms[$editKey])) { $editKey = ""; }
    if ($old === null) { $old = $rooms[$editKey] ?? []; }
    $message = $_SESSION["Message"] ?? "";
    unset($_SESSION["Message"]);
    require __DIR__ . "/../views/rooms.php";
}

function finish($message) {
    $_SESSION["Message"] = $message;
    header("Location: index.php?action=rooms");
    exit;
}

function saveRoom() {
    requireAdmin("hotel");
    postOnly();
    $old = [];
    foreach (["name", "beds", "max_guests", "price", "facilities"] as $field) {
        $old[$field] = textInput($_POST, $field);
    }
    $errors = [];
    foreach (["name" => 50, "beds" => 50, "facilities" => 255] as $field => $limit) {
        if (strlen($old[$field]) < 2 || strlen($old[$field]) > $limit) {
            $errors[$field] = "Enter 2 to $limit characters.";
        }
    }
    foreach (["max_guests" => [1, 20], "price" => [100, 1000000]] as $field => $range) {
        $options = ["options" => ["min_range" => $range[0], "max_range" => $range[1]]];
        if (filter_var($old[$field], FILTER_VALIDATE_INT, $options) === false) {
            $errors[$field] = "Enter a whole number from {$range[0]} to {$range[1]}.";
        }
    }

    $key = textInput($_GET, "edit");
    $editing = $key !== "";
    if ($editing && !isset(getRoomTypes()[$key])) { finish("Room type not found."); }
    if (!$editing) {
        $key = substr(trim(preg_replace("/[^a-z0-9]+/", "-", strtolower($old["name"])), "-"), 0, 20);
        if ($key === "") { $errors["name"] = "Use English letters or numbers."; }
    }

    if (empty($errors)) {
        $saved = $editing ? updateRoom($key, $old) : addRoom($key, $old);
        if ($saved) { finish($editing ? "Room type updated." : "Room type added."); }
        $errors["name"] = "A room type with this name already exists.";
    }
    manageRooms($errors, $old);
}

function removeRoom() {
    requireAdmin("hotel");
    postOnly();
    finish(deleteRoom(textInput($_POST, "room_key"))
        ? "Room type deleted." : "Cannot delete: bookings use this room type.");
}

// Read-only JSON API
function roomsApi() {
    header("Content-Type: application/json; charset=UTF-8");
    echo json_encode(array_values(getRoomTypes()));
}
