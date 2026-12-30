<?php
date_default_timezone_set("Asia/Dhaka");
session_name("ShorelineTourSession");
session_set_cookie_params(["path" => "/", "httponly" => true, "samesite" => "Lax"]);
session_start();

function csrfToken() {
    if (!isset($_SESSION["CsrfToken"])) {
        $_SESSION["CsrfToken"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["CsrfToken"];
}

function checkCsrf() {
    $token = $_POST["csrf"] ?? "";
    if (!is_string($token) || !hash_equals(csrfToken(), $token)) {
        http_response_code(403);
        die("Invalid form request. Reload the page and try again.");
    }
}

function postOnly() {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        exit("POST required.");
    }
    // PHP discards the entire multipart body if post_max_size is exceeded.
    if (empty($_POST) && empty($_FILES) && (int) ($_SERVER["CONTENT_LENGTH"] ?? 0) > 0) {
        http_response_code(413);
        exit("The form upload could not be read. Use a JPG or PNG up to 2 MB, then reopen the booking form.");
    }
    checkCsrf();
}

function textInput($source, $key) {
    $value = $source[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

// No login: a session may manage only the booking IDs it created.
function ownTourBookingId($value) {
    $id = filter_var($value, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    if (!$id || !isset($_SESSION["TourBookings"][$id])) {
        http_response_code(403);
        exit("This booking is not available in your current browser session.");
    }
    return $id;
}

// A form token is separate from CSRF and can be used for one successful save.
// Multiple open booking forms have independent tokens.
function newBookingFormToken($bookingId = 0) {
    if (!isset($_SESSION["TourForms"])) { $_SESSION["TourForms"] = []; }
    while (count($_SESSION["TourForms"]) >= 50) { array_shift($_SESSION["TourForms"]); }
    $token = bin2hex(random_bytes(16));
    $_SESSION["TourForms"][$token] = $bookingId;
    return $token;
}

function bookingFormToken($bookingId = 0) {
    $token = textInput($_POST, "booking_token");
    if ($token === "" || ($_SESSION["TourForms"][$token] ?? null) !== $bookingId) {
        $_SESSION["TourNotice"] = "This booking form was already submitted or expired. Open Book now or Edit booking again.";
        header("Location: index.php#my-bookings", true, 303);
        exit;
    }
    return $token;
}
