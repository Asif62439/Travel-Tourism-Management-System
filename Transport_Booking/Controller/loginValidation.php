
<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/User.php";

$username = textInput($_POST, "username");
$password = $_POST["password"] ?? "";
$user = null;

if (is_string($password)) {
    $user = authenticateUser($username, $password);
}

if (!$user) {
    $_SESSION["LoginError"] = "Wrong username or password.";
    $_SESSION["LoginUsername"] = $username;
    header("Location: ../View/login.php");
    exit;
}

session_regenerate_id(true);
$_SESSION = [];
$_SESSION["UserId"] = $user["id"];
$_SESSION["Username"] = $user["username"];

if (isset($_POST["rememberUsername"])) {
    setcookie("RememberedUsername", $user["username"],
        time() + 86400 * 7, $modulePath, "", false, true);
} else {
    setcookie("RememberedUsername", "", time() - 3600,
        $modulePath, "", false, true);
}

header("Location: ../View/dashboard.php");
exit;
