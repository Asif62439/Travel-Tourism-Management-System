<?php
require_once __DIR__ . "/../models/Tour.php";

// Load a booking confirmation only for the current session's booking.
function downloadReceipt() {
    $refresh = $_SERVER["REQUEST_METHOD"] === "POST";
    if ($refresh) {
        postOnly();
    } elseif ($_SERVER["REQUEST_METHOD"] !== "GET") {
        http_response_code(405);
        exit("Method not allowed.");
    }
    $id = ownTourBookingId(textInput($refresh ? $_POST : $_GET, "id"));
    $booking = getTourBooking($id);
    if (!$booking) { http_response_code(404); exit("Booking not found."); }
    if (!isShortReceiptCode($booking["receipt_code"])) {
        // Replacing an old code invalidates its QR, so require an owner's
        // CSRF-protected Download PDF request, not a read-only GET.
        if (!$refresh) {
            http_response_code(409);
            exit("Open My bookings and click Download PDF to issue a new short code.");
        }
        if (!ensureReceiptCode($id, $booking["receipt_code"])) { databaseError(); }
        $booking = getTourBooking($id);
        if (!$booking || !isShortReceiptCode($booking["receipt_code"])) { databaseError(); }
    }
    $methods = getPaymentMethods();

    // Values come from the saved database record, not from form inputs.
    $receipt = [
        "id" => (int) $booking["id"],
        "traveler" => $booking["traveler"],
        "package" => $booking["package_title"],
        "date" => $booking["travel_date"],
        "guests" => (int) $booking["guests"],
        "method" => $methods[$booking["payment"]] ?? $booking["payment"],
        "paymentStatus" => tourPaymentStatus($booking["payment"]),
        "total" => "BDT " . number_format($booking["total"]),
        "code" => formattedReceiptCode($booking["receipt_code"]),
        "qrHost" => receiptLanHost()
    ];
    header("Content-Type: text/html; charset=UTF-8");
    header("Cache-Control: no-store");
    require __DIR__ . "/../views/receipt-download.php";
    exit;
}

// Verify a code and count unsuccessful attempts in the existing session.
function lookupReceipt($input, &$error) {
    $code = normalizedReceiptCode($input);
    $tooMany = "Too many incorrect attempts. Wait up to one minute and try again.";
    if (($_SESSION["TourVerifyUntil"] ?? 0) <= time()) {
        $_SESSION["TourVerifyUntil"] = time() + 60;
        $_SESSION["TourVerifyFailures"] = 0;
    }
    if (($_SESSION["TourVerifyFailures"] ?? 0) >= 5) {
        $error = $tooMany;
        return null;
    }

    $valid = validReceiptCode($code);
    $booking = $valid ? getBookingByReceiptCode($code) : null;
    if ($booking) {
        unset($_SESSION["TourVerifyFailures"], $_SESSION["TourVerifyUntil"]);
        return $booking;
    }

    $_SESSION["TourVerifyFailures"]++;
    if ($_SESSION["TourVerifyFailures"] >= 5) {
        $error = $tooMany;
    } elseif ($valid) {
        $error = "No current booking matches this code. It may be incorrect, replaced after editing, or cancelled.";
    } else {
        $error = "Enter the verification code printed on your PDF. Hyphens are optional.";
    }
    return null;
}

// Anyone with a receipt's random code can compare its printed details.
function verifyReceipt() {
    header("Cache-Control: no-store");
    header("Referrer-Policy: no-referrer");
    header("X-Robots-Tag: noindex, nofollow");
    $input = "";
    $verified = null;
    $error = "";
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        checkCsrf();
        $input = textInput($_POST, "receipt_code");
        $verified = lookupReceipt($input, $error);
    } elseif ($_SERVER["REQUEST_METHOD"] !== "GET") {
        http_response_code(405);
        exit("Method not allowed.");
    }
    $methods = getPaymentMethods();
    $paymentStatus = $verified ? tourPaymentStatus($verified["payment"]) : "";
    $showForm = true; // Footer links must return to the main page.
    $verificationPage = true;
    require __DIR__ . "/../views/verify.php";
}
