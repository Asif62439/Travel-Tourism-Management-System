<?php
require_once __DIR__ . "/../models/Admin.php";

function login() {
    $error = "";
    $username = textInput($_COOKIE, "last_username");
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        checkCsrf();
        $username = textInput($_POST, "username");
        $password = $_POST["password"] ?? "";
        $admin = $username === "" ? null : findAdmin($username);
        if ($admin && is_string($password) && password_verify($password, $admin["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["Admin"] = ["username" => $admin["username"], "section" => $admin["section"]];
            $_SESSION["LastActive"] = time();
            setcookie("last_username", $admin["username"], time() + 86400 * 7, "/", "", false, true);
            // Each member adds their own section and admin page here
            $pages = ["hotel" => "index.php?action=rooms"];
            header("Location: " . ($pages[$admin["section"]] ?? "index.php"));
            exit;
        }
        sleep(1); // slows down password guessing
        $error = "Wrong username or password.";
    }
    require __DIR__ . "/../views/login.php";
}

function logout() {
    postOnly();
    $_SESSION = [];
    session_destroy();
    header("Location: index.php?action=login");
    exit;
}
