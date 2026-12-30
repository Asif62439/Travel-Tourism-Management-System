<?php
require_once __DIR__ . "/../models/Admin.php";

function adminHome() {
    header("Location: admin.php", true, 303);
    exit;
}

// Compare a login's version with the saved password hash. Resetting the
// password changes this version and invalidates other old admin sessions.
function isTourAdmin() {
    if (($_SESSION["TourAdminId"] ?? 0) !== 1 || !isset($_SESSION["TourAdminVersion"])) {
        return false;
    }
    $account = getTourAdmin();
    return $account && hash_equals(hash("sha256", $account["password_hash"]), $_SESSION["TourAdminVersion"]);
}

function requireTourAdmin() {
    if (!isTourAdmin()) {
        http_response_code(403);
        exit("Admin login required.");
    }
}

function localAdminSetup() {
    return in_array($_SERVER["REMOTE_ADDR"] ?? "", ["127.0.0.1", "::1", "::ffff:127.0.0.1"], true);
}

function showAdminLogin($error = "", $username = "") {
    $setup = !getTourAdmin();
    if ($setup && !localAdminSetup()) {
        http_response_code(403);
        exit("Open admin.php on the XAMPP computer using localhost to create the first admin.");
    }
    require __DIR__ . "/../views/admin-login.php";
}

// Same validation for creating an account and choosing reset credentials.
function adminCredentialsError($username, $password, $confirmation) {
    $validUsername = preg_match('/^[A-Za-z0-9_]{3,50}$/D', $username);
    $validPassword = is_string($password) && strlen($password) >= 8 &&
        strlen($password) <= 72 && strpos($password, "\0") === false;
    if (!$validUsername || !$validPassword) {
        return "Use a username of 3–50 letters, numbers or underscores and a password of 8–72 bytes.";
    }
    if ($confirmation !== $password) {
        return "Passwords do not match.";
    }
    return "";
}

// Start the admin session only after account validation succeeds.
function finishTourAdminLogin($account, $code = "") {
    session_regenerate_id(true);
    $_SESSION["TourAdminId"] = 1;
    $_SESSION["TourAdminVersion"] = hash("sha256", $account["password_hash"]);
    unset($_SESSION["TourAdminRetry"], $_SESSION["TourAdminAttempts"]);
    if ($code !== "") {
        showTourRecoveryCode($code);
        return;
    }
    adminHome();
}

// First account setup. Only the local XAMPP computer can create an admin.
function registerTourAdmin($username, $password) {
    if (!localAdminSetup()) {
        http_response_code(403);
        exit("Initial setup is available on localhost only.");
    }
    $error = adminCredentialsError($username, $password, $_POST["confirm_password"] ?? "");
    if ($error !== "") {
        showAdminLogin($error, $username);
        return;
    }

    $code = newTourRecoveryCode();
    if (!createTourAdmin($username, $password, $code)) {
        showAdminLogin("Could not create admin. Reload and try again.");
        return;
    }
    $account = getTourAdmin();
    // Make sure the saved account is still the one just created.
    if (!$account || !password_verify($password, $account["password_hash"]) ||
        !password_verify($code, $account["recovery_hash"] ?? "")) {
        showAdminLogin("Account changed. Log in again.", $username);
        return;
    }
    finishTourAdminLogin($account, $code);
}

function enterTourAdmin() {
    postOnly();
    $username = textInput($_POST, "username");
    $password = $_POST["password"] ?? "";
    $account = getTourAdmin();
    if (!$account) {
        registerTourAdmin($username, $password);
        return;
    }

    if (($_SESSION["TourAdminRetry"] ?? 0) > time()) {
        showAdminLogin("Wait one minute before trying again.", $username);
        return;
    }
    $validLogin = $username === $account["username"] && is_string($password) &&
        strlen($password) <= 72 && strpos($password, "\0") === false &&
        password_verify($password, $account["password_hash"]);
    if (!$validLogin) {
        $_SESSION["TourAdminAttempts"] = ($_SESSION["TourAdminAttempts"] ?? 0) + 1;
        if ($_SESSION["TourAdminAttempts"] >= 5) {
            $_SESSION["TourAdminRetry"] = time() + 60;
            $_SESSION["TourAdminAttempts"] = 0;
        }
        showAdminLogin("Incorrect username or password.", $username);
        return;
    }

    // Set the first code, or replace it after a password-authenticated request.
    $code = "";
    if (empty($account["recovery_hash"]) || textInput($_POST, "new_recovery_code") === "1") {
        $code = newTourRecoveryCode();
        if (!saveTourRecoveryCode($account, $code)) {
            showAdminLogin("Could not issue a recovery code. Log in again.", $username);
            return;
        }
    }
    finishTourAdminLogin($account, $code);
}

function leaveTourAdmin() {
    postOnly();
    // Keep the existing traveler's bookings in the browser session.
    unset($_SESSION["TourAdminId"], $_SESSION["TourAdminVersion"]);
    session_regenerate_id(true);
    adminHome();
}

