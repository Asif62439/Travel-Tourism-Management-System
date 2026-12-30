
<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
postOnly();

require_once __DIR__ . "/../Model/Booking.php";

$id = filter_var($_POST["id"] ?? 0, FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Invalid booking ID.");
}

if (!getBookingForUser($id, $_SESSION["UserId"])) {
    die("Booking not found.");
}

if (deleteUserBooking($id, $_SESSION["UserId"])) {
    $_SESSION["DashboardMessage"] = "Booking deleted.";
} else {
    $_SESSION["DashboardMessage"] = "Delete failed.";
}

header("Location: ../View/dashboard.php");
exit;
