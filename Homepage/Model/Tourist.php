<?php
require_once __DIR__ . "/Database.php";

function addTourist($d) {
    global $conn;
    $stmt = $conn->prepare(
        "INSERT INTO tourists (name, email, age, dob, gender, destination,
        travel_type, travel_date, username, password_hash, contact_name,
        relationship, phone)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("sssssssssssss", $d["name"], $d["email"], $d["age"],
        $d["dob"], $d["gender"], $d["destination"], $d["travel_type"],
        $d["travel_date"], $d["username"], $d["password_hash"],
        $d["contact_name"], $d["relationship"], $d["phone"]);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function findByUsername($username) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM tourists WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function getTourist($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM tourists WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function getTourists($search = "") {
    global $conn;
    $like = "%" . $search . "%";
    $stmt = $conn->prepare(
        "SELECT * FROM tourists WHERE role = 'tourist'
        AND (name LIKE ? OR username LIKE ?) ORDER BY id"
    );
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function updateTourist($id, $name, $destination) {
    global $conn;
    $stmt = $conn->prepare(
        "UPDATE tourists SET name = ?, destination = ?
        WHERE id = ? AND role = 'tourist'"
    );
    $stmt->bind_param("ssi", $name, $destination, $id);
    return $stmt->execute();
}

function deleteTourist($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM tourists WHERE id = ? AND role = 'tourist'");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}