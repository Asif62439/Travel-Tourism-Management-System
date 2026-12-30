<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/controllers/TourController.php";
require_once __DIR__ . "/controllers/ReceiptController.php";

$action = textInput($_GET, "action");

if ($action === "search") {
    searchPackagesJson();
} elseif ($action === "book") {
    bookTour();
} elseif ($action === "edit") {
    editTour();
} elseif ($action === "update") {
    updateTour();
} elseif ($action === "verify") {
    verifyReceipt();
} elseif ($action === "receipt") {
    downloadReceipt();
} elseif ($action === "cancel") {
    cancelTour();
} else {
    listPackages();
}
