<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/controllers/AdminController.php";
require_once __DIR__ . "/controllers/AdminRecoveryController.php";
require_once __DIR__ . "/controllers/AdminPackageController.php";

header("Cache-Control: no-store");
header("Referrer-Policy: no-referrer");
$action = textInput($_GET, "action");

if ($action === "login") {
    enterTourAdmin();
} elseif ($action === "recover") {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        recoverTourAdmin();
    } elseif ($_SERVER["REQUEST_METHOD"] === "GET") {
        showAdminRecovery();
    } else {
        http_response_code(405);
        exit("Method not allowed.");
    }
} elseif ($action === "logout") {
    leaveTourAdmin();
} elseif (!isTourAdmin()) {
    showAdminLogin();
} elseif ($action === "add") {
    adminDashboard(true);
} elseif ($action === "edit") {
    $package = adminPackageById(textInput($_GET, "id"));
    adminDashboard(true, $package, $package);
} elseif ($action === "save") {
    saveAdminPackage();
} elseif ($action === "status") {
    changeAdminPackageStatus();
} else {
    adminDashboard();
}
