<?php
require_once __DIR__ . "/Database.php";

// One local teaching-demo administrator. Passwords are never stored as text.
function getTourAdmin() {
    global $conn;
    $result = mysqli_query($conn, "SELECT id, username, password_hash, recovery_hash FROM tour_admins WHERE id = 1");
    if (!$result) { databaseError(); }
    return mysqli_fetch_assoc($result);
}

function createTourAdmin($username, $password, $code) {
    global $conn;
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $recoveryHash = password_hash($code, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, "INSERT INTO tour_admins (id, username, password_hash, recovery_hash) VALUES (1, ?, ?, ?)");
    if (!$stmt) { return false; }
    mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $recoveryHash);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

// An authenticated admin can issue a recovery code. Do not overwrite a
// code or password changed by another request since the account was read.
function saveTourRecoveryCode($account, $code) {
    global $conn;
    $hash = password_hash($code, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, "UPDATE tour_admins SET recovery_hash = ?
        WHERE id = 1 AND BINARY password_hash = ? AND recovery_hash <=> ?");
    if (!$stmt) { return false; }
    mysqli_stmt_bind_param($stmt, "sss", $hash, $account["password_hash"], $account["recovery_hash"]);
    $ok = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1;
    mysqli_stmt_close($stmt);
    return $ok;
}

// Change the username, password and recovery code together. Checking the
// previous recovery hash makes a used code invalid even on simultaneous POSTs.
function resetTourAdmin($username, $password, $newCode, $oldHash) {
    global $conn;
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $recoveryHash = password_hash($newCode, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, "UPDATE tour_admins
        SET username = ?, password_hash = ?, recovery_hash = ?
        WHERE id = 1 AND recovery_hash = ?");
    if (!$stmt) { return false; }
    mysqli_stmt_bind_param($stmt, "ssss", $username, $passwordHash, $recoveryHash, $oldHash);
    $ok = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1;
    mysqli_stmt_close($stmt);
    return $ok;
}
