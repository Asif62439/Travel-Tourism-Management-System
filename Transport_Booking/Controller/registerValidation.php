
<?php
require_once __DIR__ . "/../auth.php";
postOnly();

require_once __DIR__ . "/../Model/User.php";

$name = textInput($_POST, "name");
$username = textInput($_POST, "username");
$email = textInput($_POST, "email");
$phone = textInput($_POST, "phone");
$password = $_POST["password"] ?? "";

$errors = [];

if (!preg_match("/^[a-zA-Z ]{3,100}$/D", $name)) {
    $errors["name"] = "Use at least three letters (letters and spaces only).";
}

if (!preg_match("/^[A-Za-z0-9_]{3,50}$/D", $username)) {
    $errors["username"] = "Use 3 to 50 letters, numbers or underscores.";
} elseif (usernameExists($username)) {
    $errors["username"] = "Username already exists.";
}

if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Enter a valid email address.";
}

if (!preg_match("/^01[3-9][0-9]{8}$/D", $phone)) {
    $errors["phone"] = "Enter a valid Bangladesh phone number.";
}

if (!is_string($password) || strlen($password) < 6 ||
    strlen($password) > 8 || strpos($password, "\0") !== false) {
    $errors["password"] = "Use a password of 6 to 8 characters.";
}

if (empty($errors)) {
    $hash = password_hash($password, PASSWORD_DEFAULT);

    if (registerUser($name, $username, $email, $phone, $hash)) {
        $_SESSION["LoginMessage"] = "Registration successful. Please log in.";
        header("Location: ../View/login.php");
        exit;
    }

    $errors["Form"] = "Could not save. Check the username.";
}

require __DIR__ . "/../View/register.php";
