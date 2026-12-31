<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
postOnly();

require_once __DIR__ . "/../Model/User.php";

if (deleteUserAccount($_SESSION["UserId"])) {

    $_SESSION = [];
    session_destroy();

    header("Location: ../View/login.php");
    exit;

} else {

    $_SESSION["DashboardMessage"] = "Account deletion failed.";

    header("Location: ../View/dashboard.php");
    exit;
}
