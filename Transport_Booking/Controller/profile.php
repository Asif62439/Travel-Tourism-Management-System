<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
require_once __DIR__ . "/../Model/User.php";

$user = getUser($_SESSION["UserId"]);
if (!$user) { die("Account not found."); }

$errors = [];
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    postOnly();

    $name = textInput($_POST, "name");
    $username = textInput($_POST, "username");
    $email = textInput($_POST, "email");
    $phone = textInput($_POST, "phone");
    $password = $_POST["password"] ?? "";

    if (!preg_match("/^[a-zA-Z ]{3,100}$/D", $name)) {
        $errors["name"] = "Use at least three letters (letters and spaces only).";
    }
    if (!preg_match("/^[A-Za-z0-9_]{3,50}$/D", $username)) {
        $errors["username"] = "Use 3 to 50 letters, numbers or underscores.";
    } else {
        $other = findUser("username", $username);
        if ($other && (int) $other["id"] !== (int) $user["id"]) {
            $errors["username"] = "Username already exists.";
        }
    }
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Enter a valid email address.";
    }
    if (!preg_match("/^01[3-9][0-9]{8}$/D", $phone)) {
        $errors["phone"] = "Enter a valid Bangladesh phone number.";
    }
    if (!is_string($password) || ($password !== "" &&
        (strlen($password) < 6 || strlen($password) > 8 ||
         strpos($password, "\0") !== false))) {
        $errors["password"] = "Use a password of 6 to 8 characters.";
    }

    if (empty($errors)) {
        $hash = $password === "" ? $user["password_hash"]
            : password_hash($password, PASSWORD_DEFAULT);

        if (updateUser($user["id"], $name, $username, $email, $phone, $hash)) {
            $_SESSION["Username"] = $username;
            $_SESSION["DashboardMessage"] = "Profile updated.";
            header("Location: ../View/dashboard.php");
            exit;
        }
        $message = "Update failed. Please try again.";
    }

    $user = array_merge($user, compact("name", "username", "email", "phone"));
}

require __DIR__ . "/../View/update.php";
