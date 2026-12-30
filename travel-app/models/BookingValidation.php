<?php
require_once __DIR__ . "/DocumentRules.php";

// Model: check the actual booking data before any INSERT or UPDATE.
function validateBooking($data, $packages, $methods, $submittedCountry) {
    $errors = [];
    if (!preg_match('/^[\p{L}\p{M} .\x27-]{2,100}$/uD', $data["traveler"]) ||
        !preg_match('/\p{L}/u', $data["traveler"])) {
        $errors["traveler"] = "Enter a valid full name (2–100 characters).";
    }
    if (!preg_match('/^(\+?88)?01[3-9][0-9]{8}$/D', $data["phone"])) {
        $errors["phone"] = "Enter a valid Bangladesh mobile number.";
    }
    if (strlen($data["email"]) > 190 || !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Enter a valid email address.";
    }
    if (!preg_match('/^.{0,1200}$/usD', $data["request"])) {
        $errors["request"] = "Special request must be valid text up to 1200 characters.";
    }
    if (!isset($packages[$data["package"]])) {
        $errors["package"] = "Select a valid tour package.";
    }
    if (!validTravelDate($data["date"])) {
        $errors["date"] = "Choose today or a later valid travel date.";
    }
    if (!preg_match('/^[0-9]+$/D', $data["guests"]) || (int) $data["guests"] < 1 || (int) $data["guests"] > 20) {
        $errors["guests"] = "Enter a whole number from 1 to 20 travelers.";
    }
    if (!isset($methods[$data["payment"]])) {
        $errors["payment"] = "Select a payment method.";
    }
    if ($data["document_type"] === "passport" && $submittedCountry !== "" && $submittedCountry !== "BD") {
        $errors["document_type"] = "Only Bangladesh Passport is supported.";
    }
    validateDocumentNumber($data["document_type"], $data["issuing_country"], $data["document_number"], $errors);
    return $errors;
}

function validTravelDate($value) {
    if (!preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $value)) { return false; }
    $parts = explode("-", $value);
    $year = (int) $parts[0];
    $month = (int) $parts[1];
    $day = (int) $parts[2];
    return $year >= 1000 && checkdate($month, $day, $year) && $value >= date("Y-m-d");
}

