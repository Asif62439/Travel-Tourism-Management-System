<?php
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/ReceiptLanHost.php";

// Twelve random characters; omit confusing I, O, 0 and 1.
function newReceiptCode() {
    $alphabet = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
    $code = "";
    for ($i = 0; $i < 12; $i++) {
        $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
    }
    return $code;
}

function normalizedReceiptCode($code) {
    return strtoupper(str_replace(["-", " "], "", trim($code)));
}

function isShortReceiptCode($code) {
    return preg_match('/^[A-HJ-NP-Z2-9]{12}$/D', normalizedReceiptCode((string) $code)) === 1;
}

function validReceiptCode($code) {
    // Legacy codes work until their owner issues a new confirmation.
    return preg_match('/^(?:[A-HJ-NP-Z2-9]{12}|[A-F0-9]{32})$/D', $code) === 1;
}

function formattedReceiptCode($code) {
    $code = normalizedReceiptCode($code);
    $groupSize = strlen($code) === 12 ? 4 : 8;
    return implode("-", str_split($code, $groupSize));
}

// Upgrade a missing or legacy code only when its owner requests a new PDF.
function ensureReceiptCode($id, $oldCode) {
    global $conn;
    if (isShortReceiptCode($oldCode)) { return true; }
    $code = newReceiptCode();
    // Compare the previous value (including NULL). A second simultaneous
    // download cannot overwrite a code already issued by the first request.
    $stmt = mysqli_prepare($conn,
        "UPDATE tour_bookings SET receipt_code = ? WHERE id = ? AND receipt_code <=> ?");
    if (!$stmt) { return false; }
    mysqli_stmt_bind_param($stmt, "sis", $code, $id, $oldCode);
    for ($attempt = 0; $attempt < 3; $attempt++) {
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            return true;
        }
        // The UNIQUE index safeguards the rare random-code collision.
        if (mysqli_stmt_errno($stmt) !== 1062) { break; }
        $code = newReceiptCode();
    }
    mysqli_stmt_close($stmt);
    return false;
}

// A shared code can look up only the fields that are printed on the receipt.
// Contact details, special requests, and passport data are never returned.
function getBookingByReceiptCode($code) {
    global $conn;
    $stmt = mysqli_prepare($conn, 
        "SELECT b.id, b.traveler, COALESCE(NULLIF(b.booked_package_title, ''), p.title) AS package_title, b.travel_date,
                b.guests, b.payment, b.total
         FROM tour_bookings b JOIN tour_packages p ON p.id = b.package_id
         WHERE b.receipt_code = ? LIMIT 1");
    if (!$stmt) { databaseError(); }
    mysqli_stmt_bind_param($stmt, "s", $code);
    if (!mysqli_stmt_execute($stmt)) { databaseError(); }
    $result = mysqli_stmt_get_result($stmt);
    if (!$result) { databaseError(); }
    $booking = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $booking;
}

