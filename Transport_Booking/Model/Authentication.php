
<?php
require_once __DIR__ . "/Database.php";

function authenticateStudent($username, $password) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT id, name, username, email, phone, password_hash
         FROM users
         WHERE username = ?"
    );

 if (!$stmt) {
        return null;
    }
    $stmt->bind_param("s", $username);

if (!$stmt->execute()) {
        $stmt->close();
        return null;
    }

  $result = $stmt->get_result();
 $user = $result->fetch_assoc();

    $stmt->close();
  if ($user && password_verify($password, $user["password_hash"])) {
        return $user;
    }

    return null;
}
