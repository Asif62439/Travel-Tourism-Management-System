<?php
date_default_timezone_set("Asia/Dhaka");
session_name("TravelGoSession");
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

function requireAdmin($section) {
    header("Cache-Control: no-store");
    if (!isset($_SESSION["Admin"]) || time() - $_SESSION["LastActive"] > 1800) {
        unset($_SESSION["Admin"]);
        header("Location: index.php?action=login");
        exit;
    }
    if ($_SESSION["Admin"]["section"] !== $section) {
        http_response_code(403);
        die("You cannot manage this section.");
    }
    $_SESSION["LastActive"] = time();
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
