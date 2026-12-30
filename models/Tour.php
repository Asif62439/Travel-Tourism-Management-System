<?php
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/Receipt.php";

// Prepared statements follow the same order: prepare, bind, execute, result.

function getPackages($search = "") {
    global $conn;
    // Treat user-entered % and _ as text, not SQL LIKE wildcards.
    // Match the beginning of a destination name, not a letter anywhere in it.
    $pattern = str_replace(["!", "%", "_"], ["!!", "!%", "!_"], $search) . "%";
    $stmt = mysqli_prepare($conn, 
        "SELECT * FROM tour_packages
         WHERE active = 1 AND (name LIKE ? ESCAPE '!' OR region = ?) ORDER BY id");
    if (!$stmt) { databaseError(); }
    mysqli_stmt_bind_param($stmt, "ss", $pattern, $search);
    if (!mysqli_stmt_execute($stmt)) { databaseError(); }
    $result = mysqli_stmt_get_result($stmt);
    if (!$result) { databaseError(); }
    $packages = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $packages[$row["slug"]] = $row;
    }
    mysqli_stmt_close($stmt);
    return $packages;
}

function getPaymentMethods() {
    return [
        "bkash" => "bKash",
        "nagad" => "Nagad",
        "card" => "Card",
        "pay-later" => "Pay later"
    ];
}

// Classroom payment status, not a real gateway transaction result.
function tourPaymentStatus($payment) {
    if (in_array($payment, ["bkash", "nagad", "card"], true)) {
        return "Successful (simulated)";
    }
    return "Pending";
}

function createTourBooking($data) {
    global $conn;
    $stmt = mysqli_prepare($conn, 
        "INSERT INTO tour_bookings (package_id, traveler, phone, email,
         special_request, travel_date, guests, payment, unit_price, total, booked_package_title, receipt_code)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) { return false; }
    mysqli_stmt_bind_param($stmt, "isssssisiiss", $data["package_id"], $data["traveler"],
        $data["phone"], $data["email"], $data["request"], $data["date"],
        $data["guests"], $data["payment"], $data["unit_price"], $data["total"], $data["booked_package_title"], $data["receipt_code"]);
    if (!mysqli_stmt_execute($stmt)) { mysqli_stmt_close($stmt); return false; }
    $id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);
    return $id;
}

function getTourBooking($id) {
    global $conn;
    $stmt = mysqli_prepare($conn, 
        "SELECT b.*, COALESCE(NULLIF(b.booked_package_title, ''), p.title) AS package_title, p.slug AS package_slug,
                d.document_type, d.document_number, d.issuing_country, d.file_name,
                (d.document_image IS NOT NULL AND OCTET_LENGTH(d.document_image) > 0) AS has_legacy_image
         FROM tour_bookings b JOIN tour_packages p ON p.id = b.package_id
         LEFT JOIN tour_documents d ON d.booking_id = b.id
         WHERE b.id = ?");
    if (!$stmt) { databaseError(); }
    mysqli_stmt_bind_param($stmt, "i", $id);
    if (!mysqli_stmt_execute($stmt)) { databaseError(); }
    $result = mysqli_stmt_get_result($stmt);
    if (!$result) { databaseError(); }
    $booking = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $booking;
}

function updateTourBooking($id, $data) {
    global $conn;
    $stmt = mysqli_prepare($conn, 
        "UPDATE tour_bookings SET package_id = ?, traveler = ?, phone = ?,
         email = ?, special_request = ?, travel_date = ?, guests = ?,
         payment = ?, unit_price = ?, total = ?, booked_package_title = ?, receipt_code = ? WHERE id = ?");
    if (!$stmt) { return false; }
    mysqli_stmt_bind_param($stmt, "isssssisiissi", $data["package_id"], $data["traveler"],
        $data["phone"], $data["email"], $data["request"], $data["date"],
        $data["guests"], $data["payment"], $data["unit_price"], $data["total"], $data["booked_package_title"], $data["receipt_code"], $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function deleteTourBooking($id) {
    global $conn;
    // The linked identity document is deleted by ON DELETE CASCADE.
    $stmt = mysqli_prepare($conn, "DELETE FROM tour_bookings WHERE id = ?");
    if (!$stmt) { return false; }
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function saveTourDocument($id, $document, $hasDocument) {
    global $conn;
    if ($hasDocument) {
        // Replacing a picture also removes the previous legacy binary image.
        $stmt = mysqli_prepare($conn, 
            "UPDATE tour_documents SET document_type = ?, document_number = ?,
             issuing_country = ?, mime_type = ?, file_name = ?, document_image = NULL
             WHERE booking_id = ?");
        if (!$stmt) { return false; }
        mysqli_stmt_bind_param($stmt, "sssssi", $document["type"], $document["number"],
            $document["country"], $document["mime"], $document["file_name"], $id);
    } else {
        $stmt = mysqli_prepare($conn, 
            "INSERT INTO tour_documents (booking_id, document_type, document_number,
             issuing_country, mime_type, file_name) VALUES (?, ?, ?, ?, ?, ?)");
        if (!$stmt) { return false; }
        mysqli_stmt_bind_param($stmt, "isssss", $id, $document["type"], $document["number"],
            $document["country"], $document["mime"], $document["file_name"]);
    }
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function updateTourDocumentDetails($id, $number, $country) {
    global $conn;
    $stmt = mysqli_prepare($conn, "UPDATE tour_documents SET document_number = ?, issuing_country = ? WHERE booking_id = ?");
    if (!$stmt) { return false; }
    mysqli_stmt_bind_param($stmt, "ssi", $number, $country, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function deleteTourDocument($id) {
    global $conn;
    $stmt = mysqli_prepare($conn, "DELETE FROM tour_documents WHERE booking_id = ?");
    if (!$stmt) { return false; }
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}


// Keep both database tables consistent, even if a document query fails.
function saveBookingAndDocument($editing, $data, $document) {
    global $conn;
    // Each successful creation or edit gets a new random verification code.
    $data["receipt_code"] = newReceiptCode();
    if (!mysqli_begin_transaction($conn)) { return false; }
    if ($editing) {
        $id = (int) $editing["id"];
        $ok = updateTourBooking($id, $data);
    } else {
        $id = createTourBooking($data);
        $ok = $id !== false && $id > 0;
    }
    if ($ok && $document !== null) {
        $ok = saveTourDocument($id, $document, isset($editing["document_type"]));
    } elseif ($ok && $editing && $data["document_type"] === "") {
        $ok = deleteTourDocument($id);
    } elseif ($ok && $editing && $data["document_type"] === "passport") {
        $ok = updateTourDocumentDetails($id, $data["document_number"], $data["issuing_country"]);
    }
    if (!$ok || !mysqli_commit($conn)) {
        mysqli_rollback($conn);
        return false;
    }
    return $id;
}
