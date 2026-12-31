<?php
session_name("TravelGoTransportSession");
$modulePath = dirname(dirname($_SERVER["SCRIPT_NAME"])) . "/";
session_set_cookie_params([
    "path" => $modulePath,
    "httponly" => true, "samesite" => "Lax"
]);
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
function requireLogin() {
    if (!isset($_SESSION["UserId"])) {
        header("Location: ../View/login.php");
        exit;
    }
    header("Cache-Control: no-store");
}
function postOnly() {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        exit("POST required.");
    }
    checkCsrf();
}
function textInput($source, $key) {
    $value = $source[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
