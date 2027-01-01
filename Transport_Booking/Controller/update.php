
<?php
require_once __DIR__ . "/../auth.php";
requireLogin();

$id = filter_var($_GET["id"] ?? 0, FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Invalid booking ID.");
}

require_once __DIR__ . "/../Model/Booking.php";

$booking = getBookingForUser($id, $_SESSION["UserId"]);

if (!$booking) {
    die("Booking not found.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    postOnly();

    $travelDate = textInput($_POST, "travelDate");
    $passengers = textInput($_POST, "passengers");
    $fullName = textInput($_POST, "fullName");
    $email = textInput($_POST, "email");
    $phone = textInput($_POST, "phone");

    $date = DateTime::createFromFormat("Y-m-d", $travelDate);

    if (!$date || $date->format("Y-m-d") !== $travelDate ||
        $travelDate < date("Y-m-d")) {

        $message = "Enter a valid future travel date.";

    } elseif (!preg_match("/^[1-5]$/D", $passengers)) {

        $message = "Enter 1 to 5 passengers.";

    } elseif (!preg_match("/^[a-zA-Z ]{3,100}$/D", $fullName)) {

        $message = "Enter a valid name.";

    } elseif (strlen($email) > 254 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Enter a valid email.";

    } elseif (!preg_match("/^01[3-9][0-9]{8}$/D", $phone)) {

        $message = "Enter a valid phone number.";

    } elseif (updateUserBooking($id, $_SESSION["UserId"],
        $travelDate, (int)$passengers, $fullName, $email, $phone)) {

        $_SESSION["DashboardMessage"] = "Booking updated.";
        header("Location: ../View/dashboard.php");
        exit;

    } else {
        $message = "Update failed. Please try again.";
    }

    $booking["travel_date"] = $travelDate;
    $booking["passengers"] = $passengers;
    $booking["full_name"] = $fullName;
    $booking["email"] = $email;
    $booking["phone"] = $phone;

} elseif ($_SERVER["REQUEST_METHOD"] !== "GET") {

    http_response_code(405);
    exit("Method not allowed.");

}

require __DIR__ . "/../View/update.php";
