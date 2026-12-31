<?php
require_once "../auth.php"; postOnly();
require_once "../Model/Tourist.php";
$old = [];
foreach (["name","email","age","dob","gender","destination","travelType","travelDate","username","contactName","relationship","emergencyPhone","address","city","country","hotelType","transportType","budget"] as $k) $old[$k] = input($_POST, $k);
$pass = input($_POST, "password");
$errors = [];
$date = fn($v) => ($d = DateTime::createFromFormat("Y-m-d", $v)) && $d->format("Y-m-d") === $v;
if (!validName($old["name"])){
     $errors[] = "Enter a valid name.";
}


if (!filter_var($old["email"], FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Enter a valid email.";
}
if ($old["age"] < 1 || $old["age"] > 120) {
    $errors[] = "Age must be 1-120.";
}
if (!$date($old["dob"]) || $old["dob"] > date("Y-m-d")) {
    $errors[] = "Enter a valid date of birth.";
}

if (!in_array($old["gender"], GENDERS) ||
    !in_array($old["destination"], DESTINATIONS) ||
    !in_array($old["travelType"], TYPES)) {
    $errors[] = "Select gender, destination and travel type.";
}
if (!$date($old["travelDate"]) || $old["travelDate"] < date("Y-m-d")) {
    $errors[] = "Travel date cannot be in the past.";
}

if (!preg_match("/^[A-Za-z0-9_]{3,50}$/", $old["username"])) {
    $errors[] = "Username: 3-50 letters, numbers or _.";
} elseif (findByUsername($old["username"])) {
    $errors[] = "Username already exists.";
}
if (strlen($pass) < 6 || strlen($pass) > 72) {
    $errors[] = "Password must be 6-72 characters.";
}
if (!preg_match('/[A-Z]/', $pass) || !preg_match('/[!@#$%^&*]/', $pass)) {
    $errors[] = "Password needs an uppercase letter and a special character.";
}
if ($pass !== input($_POST, "confirmPassword")) {
    $errors[] = "Passwords do not match.";
}
if (!isset($_POST["terms"])) {
    $errors[] = "Accept the terms.";
}
if (!validName($old["contactName"]) || !in_array($old["relationship"], RELATIONS)) {
    $errors[] = "Enter a valid contact name and relationship.";
}
if (!preg_match("/^01[0-9]{9}$/", $old["emergencyPhone"])) {
    $errors[] = "Phone must be 11 digits starting with 01.";
}

if ($old["address"] === "" || mb_strlen($old["address"]) > 200 ||
    !validName($old["city"]) || mb_strlen($old["city"]) > 50 ||
    !validName($old["country"]) || mb_strlen($old["country"]) > 50) {
    $errors[] = "Enter a valid address, city and country.";
}
if (!in_array($old["hotelType"], HOTEL_TYPES) ||
    !in_array($old["transportType"], TRANSPORT_TYPES) ||
    !ctype_digit($old["budget"]) || $old["budget"] < 1 || $old["budget"] > 10000000) {
    $errors[] = "Select hotel type, transport and a valid budget.";
}

if ($errors) {
    $_SESSION["errors"] = $errors;
    $_SESSION["old"] = $old;
    go("register.php");
}

$conn->begin_transaction();
addTourist([
    "name"          => $old["name"],
    "email"         => $old["email"],
    "age"           => $old["age"],
    "dob"           => $old["dob"],
    "gender"        => $old["gender"],
    "destination"   => $old["destination"],
    "travel_type"   => $old["travelType"],
    "travel_date"   => $old["travelDate"],
    "username"      => $old["username"],
    "password_hash" => password_hash($pass, PASSWORD_DEFAULT),
    "contact_name"  => $old["contactName"],
    "relationship"  => $old["relationship"],
    "phone"         => $old["emergencyPhone"]
]);
$id = $conn->insert_id;
run("INSERT INTO tourist_addresses (tourist_id, address, city, country) VALUES (?, ?, ?, ?)",
    [$id, $old["address"], $old["city"], $old["country"]]);
run("INSERT INTO travel_preferences (tourist_id, hotel_type, transport_type, budget) VALUES (?, ?, ?, ?)",
    [$id, $old["hotelType"], $old["transportType"], $old["budget"]]);
$conn->commit();
$_SESSION["message"] = "Account created. Please log in.";
go("login.php");