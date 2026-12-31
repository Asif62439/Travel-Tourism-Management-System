<?php
require_once __DIR__ . "/Database.php";
function registerUser($name, $username, $email, $phone, $hash) {
    global $conn;

    $stmt = $conn->prepare("INSERT INTO users
        (name, username, email, phone, password_hash)
        VALUES (?, ?, ?, ?, ?)");

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("sssss", $name, $username, $email, $phone, $hash);

    $ok = $stmt->execute();
    $stmt->close();

    return $ok;
}
function findUser($column, $value) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM users WHERE $column = ?");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("s", $value);
    if (!$stmt->execute()) { databaseError(); }
    $result = $stmt->get_result();
    if (!$result) { databaseError(); }
    $user = $result->fetch_assoc();
    $stmt->close();
    return $user;
}

function usernameExists($username) { return findUser("username", $username) !== null; }
function getUser($id) { return findUser("id", (string) $id); }
function authenticateUser($username, $password) {
    $user = findUser("username", $username);
    return $user && password_verify($password, $user["password_hash"]) ? $user : null;
}

function updateUserProfile($id, $name, $username, $email, $phone, $password) {
    global $conn;

    $stmt = $conn->prepare(
        "SELECT id FROM users WHERE username = ? AND id != ?"
    );

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("si", $username, $id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $stmt->close();
        return false;
    }

    $stmt->close();

    if ($password !== "") {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "UPDATE users
             SET name = ?, username = ?, email = ?, phone = ?,
                 password_hash = ?
             WHERE id = ?"
        );

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "sssssi",
            $name,
            $username,
            $email,
            $phone,
            $hash,
            $id
        );

    } else {

        $stmt = $conn->prepare(
            "UPDATE users
             SET name = ?, username = ?, email = ?, phone = ?
             WHERE id = ?"
        );

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "ssssi",
            $name,
            $username,
            $email,
            $phone,
            $id
        );
    }

    $ok = $stmt->execute();
    $stmt->close();

    return $ok;
}


function deleteUserAccount($id) {
    global $conn;

    $conn->begin_transaction();

    $stmt = $conn->prepare(
        "DELETE FROM bookings WHERE user_id = ?"
    );

    if (!$stmt) {
        $conn->rollback();
        return false;
    }

    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    $stmt->close();

    if (!$ok) {
        $conn->rollback();
        return false;
    }

    $stmt = $conn->prepare(
        "DELETE FROM users WHERE id = ?"
    );

    if (!$stmt) {
        $conn->rollback();
        return false;
    }

    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    $stmt->close();

    if (!$ok) {
        $conn->rollback();
        return false;
    }

    $conn->commit();

    return true;
}
