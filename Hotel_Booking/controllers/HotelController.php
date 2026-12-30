<?php
require_once __DIR__ . "/../models/Hotel.php";

function listHotels($errors = [], $old = null) {
    $hotels = getHotels();
    $rooms = getRoomTypes();
    $search = textInput($_GET, "search");
    $matches = $search === "" ? $hotels : getHotels($search);

    if ($old === null) {
        // Fill the form from the "remember me" cookie (JSON)
        $old = json_decode(textInput($_COOKIE, "guest"), true);
        if (!is_array($old)) { $old = []; }
        $old["hotel"] = textInput($_GET, "hotel");
    }
    require __DIR__ . "/../views/hotels.php";
}

function showHotel() {
    $id = filter_var($_GET["id"] ?? 0, FILTER_VALIDATE_INT);
    $hotel = $id ? getHotel($id) : null;
    if (!$hotel) {
        http_response_code(404);
        die("Hotel not found.");
    }

    // Session: keep the last 3 viewed hotels
    $viewed = $_SESSION["Viewed"] ?? [];
    unset($viewed[$id]);
    $viewed[$id] = $hotel["name"];
    $_SESSION["Viewed"] = array_slice($viewed, -3, null, true);

    $booking = null;
    if (isset($_SESSION["Confirmed"])) {
        $booking = getBooking($_SESSION["Confirmed"]);
        unset($_SESSION["Confirmed"]);
    }
    $rooms = getRoomTypes();
    require __DIR__ . "/../views/hotel.php";
}

function searchHotelsJson() {
    header("Content-Type: application/json; charset=UTF-8");
    header("Cache-Control: no-store");
    $search = textInput($_GET, "search");
    if (strlen($search) > 100) {
        http_response_code(400);
        echo json_encode(["error" => "Search is too long."]);
        return;
    }
    $matches = [];
    foreach (getHotels($search) as $hotel) {
        $matches[] = ["id" => (int) $hotel["id"], "name" => $hotel["name"],
            "city" => $hotel["city"]];
    }
    echo json_encode($matches);
}

function validDate($value) {
    $date = DateTime::createFromFormat("!Y-m-d", $value);
    return $date && $date->format("Y-m-d") === $value ? $date : null;
}

function bookHotel() {
    postOnly();
    $fields = ["full_name", "email", "phone", "hotel", "room_type", "checkin",
        "checkout", "adults", "children", "payment", "requests", "terms", "remember"];
    $old = [];
    foreach ($fields as $field) {
        $old[$field] = textInput($_POST, $field);
    }
    $old["requests"] = str_replace("\r\n", "\n", $old["requests"]);

    $rooms = getRoomTypes();
    $errors = [];

    if (strlen($old["full_name"]) > 100 ||
        !preg_match("/^[\\p{L}\\p{M} .'-]{3,}$/u", $old["full_name"])) {
        $errors["full_name"] = "Enter at least 3 letters, without numbers.";
    }
    if (strlen($old["email"]) > 190 ||
        !filter_var($old["email"], FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Enter a valid email address.";
    }
    if (!preg_match("/^01[0-9]{9}$/", $old["phone"])) {
        $errors["phone"] = "Phone must be 11 digits and start with 01.";
    }

    $hotelId = 0;
    foreach (getHotels() as $hotel) {
        if ($hotel["slug"] === $old["hotel"]) { $hotelId = (int) $hotel["id"]; }
    }
    if (!$hotelId) { $errors["hotel"] = "Please select a hotel."; }
    if (!isset($rooms[$old["room_type"]])) {
        $errors["room_type"] = "Please select a room type.";
    }

    $in = validDate($old["checkin"]);
    $out = validDate($old["checkout"]);
    if (!$in || $in < new DateTime("today")) {
        $errors["checkin"] = "Choose today or a later date.";
    }
    if (!$out || ($in && $out <= $in)) {
        $errors["checkout"] = "Check-out must be after the check-in date.";
    }

    $children = $old["children"] === "" ? "0" : $old["children"];
    if (!ctype_digit($old["adults"]) || $old["adults"] < 1) {
        $errors["adults"] = "Adults must be a whole number, at least 1.";
    }
    if (!ctype_digit($children)) {
        $errors["children"] = "Children must be 0 or more.";
    }
    if (!isset($errors["adults"]) && !isset($errors["children"]) &&
        isset($rooms[$old["room_type"]]) &&
        $old["adults"] + $children > $rooms[$old["room_type"]]["max"]) {
        $errors["adults"] = "Too many guests for this room type.";
    }

    if (!in_array($old["payment"], ["cash", "card", "mobile"], true)) {
        $errors["payment"] = "Please choose a payment method.";
    }
    if (strlen($old["requests"]) > 1200) {
        $errors["requests"] = "Request is too long.";
    }
    if ($old["terms"] !== "yes") {
        $errors["terms"] = "You must agree to the terms.";
    }

    if (!empty($errors)) {
        listHotels($errors, $old);
        return;
    }

    $data = $old;
    $data["hotel_id"] = $hotelId;
    $data["adults"] = (int) $old["adults"];
    $data["children"] = (int) $children;
    $data["total"] = $in->diff($out)->days * $rooms[$old["room_type"]]["price"];
    $_SESSION["Confirmed"] = createBooking($data);

    if ($old["remember"] === "yes") {
        $guest = json_encode(["full_name" => $old["full_name"],
            "email" => $old["email"], "phone" => $old["phone"]]);
        setcookie("guest", $guest, time() + 86400 * 7, "/", "", false, true);
    } else {
        setcookie("guest", "", time() - 3600, "/", "", false, true);
    }
    header("Location: index.php?action=hotel&id=" . $hotelId);
    exit;
}
