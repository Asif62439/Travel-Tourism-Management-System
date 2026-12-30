<?php
// Issue and verify the admin recovery code.

// 128 random bits; the readable hyphens are not part of the saved hash.
function newTourRecoveryCode() {
    return strtoupper(bin2hex(random_bytes(16)));
}

function showTourRecoveryCode($code, $afterReset = false) {
    $displayCode = implode("-", str_split($code, 8));
    require __DIR__ . "/../views/admin-recovery-code.php";
}

// The recovery form accepts the saved code instead of the old credentials.
function showAdminRecovery($error = "", $username = "") {
    $account = getTourAdmin();
    if (!$account) { adminHome(); }
    $hasRecovery = !empty($account["recovery_hash"]);
    require __DIR__ . "/../views/admin-recovery.php";
}

function recoverTourAdmin() {
    postOnly();
    $username = textInput($_POST, "username");
    $password = $_POST["password"] ?? "";
    $account = getTourAdmin();
    if (!$account || empty($account["recovery_hash"])) {
        showAdminRecovery();
        return;
    }
    if (($_SESSION["TourRecoveryRetry"] ?? 0) > time()) {
        showAdminRecovery("Wait one minute before trying again.", $username);
        return;
    }
    $error = adminCredentialsError($username, $password, $_POST["confirm_password"] ?? "");
    if ($error !== "") {
        showAdminRecovery($error, $username);
        return;
    }
    $code = strtoupper(str_replace(["-", " "], "", textInput($_POST, "recovery_code")));
    if (!preg_match('/^[A-F0-9]{32}$/D', $code) || !password_verify($code, $account["recovery_hash"])) {
        $_SESSION["TourRecoveryAttempts"] = ($_SESSION["TourRecoveryAttempts"] ?? 0) + 1;
        if ($_SESSION["TourRecoveryAttempts"] >= 5) {
            $_SESSION["TourRecoveryRetry"] = time() + 60;
            $_SESSION["TourRecoveryAttempts"] = 0;
        }
        showAdminRecovery("Incorrect recovery code.", $username);
        return;
    }

    $newCode = newTourRecoveryCode();
    if (!resetTourAdmin($username, $password, $newCode, $account["recovery_hash"])) {
        showAdminRecovery("Could not reset the account. Please try again.", $username);
        return;
    }
    // A reset logs out this browser; the changed password hash also
    // invalidates every other admin login without removing traveler bookings.
    unset($_SESSION["TourAdminId"], $_SESSION["TourAdminVersion"],
        $_SESSION["TourRecoveryRetry"], $_SESSION["TourRecoveryAttempts"],
        $_SESSION["TourAdminRetry"], $_SESSION["TourAdminAttempts"]);
    session_regenerate_id(true);
    showTourRecoveryCode($newCode, true);
}

