<?php
require_once __DIR__ . "/Database.php";

function getAdminPackages() {
    global $conn;
    $result = mysqli_query($conn, "SELECT * FROM tour_packages ORDER BY active DESC, id");
    if (!$result) { databaseError(); }
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getAdminPackage($id) {
    global $conn;
    $stmt = mysqli_prepare($conn, "SELECT * FROM tour_packages WHERE id = ?");
    if (!$stmt) { databaseError(); }
    mysqli_stmt_bind_param($stmt, "i", $id);
    if (!mysqli_stmt_execute($stmt)) { databaseError(); }
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    return $row;
}

function addTourPackage($data) {
    global $conn;
    // The slug is stable even after editing the package title.
    $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($data["name"])), "-");
    $slug = (substr($slug, 0, 35) ?: "package") . "-" . bin2hex(random_bytes(5));
    $stmt = mysqli_prepare($conn, "INSERT INTO tour_packages
        (slug, name, region, duration, price, title, included, itinerary, image, image_alt)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) { return false; }
    mysqli_stmt_bind_param($stmt, "ssssisssss", $slug, $data["name"], $data["region"],
        $data["duration"], $data["price"], $data["title"], $data["included"],
        $data["itinerary"], $data["image"], $data["image_alt"]);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function editTourPackage($id, $data) {
    global $conn;
    $stmt = mysqli_prepare($conn, "UPDATE tour_packages SET name = ?, region = ?,
        duration = ?, price = ?, title = ?, included = ?, itinerary = ?, image = ?,
        image_alt = ? WHERE id = ?");
    if (!$stmt) { return false; }
    mysqli_stmt_bind_param($stmt, "sssisssssi", $data["name"], $data["region"],
        $data["duration"], $data["price"], $data["title"], $data["included"],
        $data["itinerary"], $data["image"], $data["image_alt"], $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

// Soft delete: hide the package rather than deleting bookings that reference it.
function setTourPackageActive($id, $active) {
    global $conn;
    $stmt = mysqli_prepare($conn, "UPDATE tour_packages SET active = ? WHERE id = ?");
    if (!$stmt) { return false; }
    mysqli_stmt_bind_param($stmt, "ii", $active, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}
