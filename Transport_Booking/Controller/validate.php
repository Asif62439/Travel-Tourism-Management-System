
<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
postOnly();
require_once __DIR__ . "/../Model/Booking.php";

date_default_timezone_set("Asia/Dhaka");

$transportType = textInput($_POST, "transportType");
$transportClass = textInput($_POST, "transportClass");
$from = textInput($_POST, "from");
$to = textInput($_POST, "to");
$travelDate = textInput($_POST, "travelDate");
$passengers = textInput($_POST, "passengers");
$fullName = textInput($_POST, "fullName");
$email = textInput($_POST, "email");
$phone = textInput($_POST, "phone");
$nationality = textInput($_POST, "nationality");
$nid = textInput($_POST, "nid");
$payment = textInput($_POST, "payment");
$comment = textInput($_POST, "comment");

$errors = [];

$cities = ["Dhaka", "Chattogram", "Sylhet", "Rajshahi", "Khulna", "Cox's Bazar"];
$classes = ["Economy", "Business", "AC", "Non-AC", "Sleeping Coach"];

if (!in_array($transportType, ["bus", "train", "flight"], true)) {
    $errors["transportType"] = "*Please select transport type";
}

if (!in_array($transportClass, $classes, true)) {
    $errors["transportClass"] = "*Please select class";
}

if (!in_array($from, $cities, true)) {
    $errors["from"] = "*Please select departure";
}

if (!in_array($to, $cities, true)) {
    $errors["to"] = "*Please select destination";
} elseif ($from === $to) {
    $errors["to"] = "*Departure and destination cannot be same";
}

$date = DateTime::createFromFormat("Y-m-d", $travelDate);

if (!$date || $date->format("Y-m-d") !== $travelDate) {
    $errors["travelDate"] = "*Please select travel date";
} elseif ($travelDate < date("Y-m-d")) {
    $errors["travelDate"] = "*Travel date cannot be in the past";
}

if (!preg_match("/^[1-5]$/D", $passengers)) {
    $errors["passengers"] = "*Enter 1 to 5 passengers";
}

if (!preg_match("/^[a-zA-Z ]{3,100}$/D", $fullName)) {
    $errors["fullName"] = "*Use at least three letters (letters and spaces only)";
}

if (strlen($email) > 254 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "*Please enter a valid email";
}

if (!preg_match("/^01[3-9][0-9]{8}$/D", $phone)) {
    $errors["phone"] = "*Please enter a valid Bangladesh phone number";
}

if (!in_array($nationality, ["Bangladeshi", "Other"], true)) {
    $errors["nationality"] = "*Please select nationality";
}

if (!preg_match("/^[0-9]{8,10}$/D", $nid)) {
    $errors["nid"] = "*NID/Passport must be 8 to 10 digits";
}

if (!in_array($payment, ["bKash", "Nagad", "Card", "Cash"], true)) {
    $errors["payment"] = "*Please select payment method";
}

if (strlen($comment) > 300) {
    $errors["comment"] = "*Comment is too long";
}

if (!isset($_POST["terms"])) {
    $errors["terms"] = "*Please accept Terms and Conditions";
}

if (!isset($errors["nid"]) && !isset($errors["travelDate"]) &&
    bookingExists($nid, $travelDate)) {
    $errors["nid"] = "*This NID already has a booking on that date";
}


// Optional photo: validate before moving it.

$uploadedName = "";
$photo = $_FILES["photo"] ?? null;

if ($photo !== null && $photo["error"] !== UPLOAD_ERR_NO_FILE) {

    if ($photo["error"] !== UPLOAD_ERR_OK ||
        !is_string($photo["tmp_name"]) ||
        !is_uploaded_file($photo["tmp_name"])) {

        $errors["photo"] = "Upload failed.";

    } elseif ($photo["size"] > 2 * 1024 * 1024) {

        $errors["photo"] = "Maximum size is 2 MB.";

    } else {

        $type = mime_content_type($photo["tmp_name"]);

        if ($type === "image/jpeg") {
            $extension = ".jpg";
        } elseif ($type === "image/png") {
            $extension = ".png";
        } else {
            $errors["photo"] = "Only JPG or PNG allowed.";
        }

        if (empty($errors)) {
            $uploadedName = bin2hex(random_bytes(16)) . $extension;
            $destination = __DIR__ . "/../uploads/" . $uploadedName;

            if (!move_uploaded_file($photo["tmp_name"], $destination)) {
                $errors["photo"] = "Could not save photo.";
            }
        }
    }
}


if (empty($errors)) {

    $booking = [
        "transportType" => $transportType,
        "transportClass" => $transportClass,
        "from" => $from,
        "to" => $to,
        "travelDate" => $travelDate,
        "passengers" => $passengers,
        "fullName" => $fullName,
        "email" => $email,
        "phone" => $phone,
        "nationality" => $nationality,
        "nid" => $nid,
        "payment" => $payment,
        "comment" => $comment,
        "photo" => $uploadedName,
        "userId" => $_SESSION["UserId"]
    ];

    $id = addBooking($booking);

    if ($id) {
        $_SESSION["DashboardMessage"] = "Booking confirmed. Booking No: " . $id;
        header("Location: ../View/dashboard.php");
        exit;
    }

    // Remove only the newly uploaded file if INSERT fails.
    if ($uploadedName !== "") {
        unlink($destination);
    }

    $errors["Form"] = "Could not save the booking. Please try again.";
}

require __DIR__ . "/../View/transport.php";
