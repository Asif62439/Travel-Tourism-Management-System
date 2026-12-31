
<?php
require_once __DIR__ . "/../auth.php";
requireLogin();

require_once __DIR__ . "/../Model/User.php";

$user = getUser($_SESSION["UserId"]);

if (!$user) {
    die("Account no longer exists.");
}

$message = "";
$errors = [];

$name = $user["name"];
$username = $user["username"];
$email = $user["email"];
$phone = $user["phone"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    postOnly();

    $name = textInput($_POST, "name");
    $username = textInput($_POST, "username");
    $email = textInput($_POST, "email");
    $phone = textInput($_POST, "phone");
    $password = $_POST["password"] ?? "";

    if (!preg_match("/^[a-zA-Z ]{3,100}$/D", $name)) {
        $errors["name"] = "Enter a valid full name.";
    }

    if (!preg_match("/^[A-Za-z0-9_]{3,50}$/D", $username)) {
        $errors["username"] = "Use 3 to 50 letters, numbers or underscores.";
    }

    if (strlen($email) > 254 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Enter a valid email address.";
    }

    if (!preg_match("/^01[3-9][0-9]{8}$/D", $phone)) {
        $errors["phone"] = "Enter a valid Bangladesh phone number.";
    }

    if (!is_string($password)) {
        $errors["password"] = "Invalid password.";
    } elseif ($password !== "" &&
        (strlen($password) < 6 || strlen($password) > 8 ||
        strpos($password, "\0") !== false)) {
        $errors["password"] = "Use a password of 6 to 8 characters.";
    }

    if (empty($errors)) {

        if (updateUserProfile(
            $_SESSION["UserId"],
            $name,
            $username,
            $email,
            $phone,
            $password
        )) {

            $_SESSION["Username"] = $username;
            $_SESSION["DashboardMessage"] = "Profile updated successfully.";

            header("Location: ../View/dashboard.php");
            exit;

        } else {
            $message = "Username already exists or update failed.";
        }
    }

    $user["name"] = $name;
    $user["username"] = $username;
    $user["email"] = $email;
    $user["phone"] = $phone;

} elseif ($_SERVER["REQUEST_METHOD"] !== "GET") {

    http_response_code(405);
    exit("Method not allowed.");

}

require __DIR__ . "/../View/update.php";
