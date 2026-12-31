<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION["id"])) {
    $scriptPath = $_SERVER["SCRIPT_NAME"];
    $position = strpos($scriptPath, "/Homepage/");
    $homepagePath = ($position === false ? "" : substr($scriptPath, 0, $position)) . "/Homepage";
    header("Location: " . $homepagePath . "/View/login.php");
    exit;
}
