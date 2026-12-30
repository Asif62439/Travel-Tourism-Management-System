<?php
require_once __DIR__ . "/../models/Tour.php";
require_once __DIR__ . "/../models/BookingValidation.php";
require_once __DIR__ . "/../models/PassportUpload.php";

// An archived package is hidden from new travelers, but its existing booking
// can still be edited or cancelled using the saved price and title.
function bookingPackageChoices($packages, $editing) {
    if ($editing && !isset($packages[$editing["package_slug"]])) {
        $packages[$editing["package_slug"]] = [
            "id" => $editing["package_id"],
            "title" => $editing["package_title"],
            "price" => $editing["unit_price"],
            "active" => 0
        ];
    }
    return $packages;
}

function listPackages($errors = [], $old = null, $editing = null, $formToken = null) {
    $packages = getPackages();
    $bookingPackages = bookingPackageChoices($packages, $editing);
    $methods = getPaymentMethods();
    $search = textInput($_GET, "search");
    $searchError = !preg_match('/^.{0,100}$/usD', $search);
    if ($searchError) { $search = ""; }
    $matches = $search === "" ? $packages : getPackages($search);

    $booking = null;
    if ($formToken === null) {
        $formToken = newBookingFormToken((int) ($editing["id"] ?? 0));
    }
    $rememberedPackage = textInput($_COOKIE, "shoreline_package");
    $remembered = isset($packages[$rememberedPackage]);
    $myBookings = [];
    foreach ($_SESSION["TourBookings"] ?? [] as $id => $owned) {
        $record = getTourBooking((int) $id);
        if ($record) { $myBookings[] = $record; }
        else { unset($_SESSION["TourBookings"][$id]); }
    }
    $notice = $_SESSION["TourNotice"] ?? "";
    unset($_SESSION["TourNotice"]);
    // Show registration only for a valid Book now link, an edit, or form errors.
    $chosen = textInput($_GET, "package");
    $showForm = $old !== null || isset($packages[$chosen]);
    if ($old === null) {
        if ($chosen === "") {
            $chosen = $rememberedPackage;
        }
        $old = ["package" => isset($packages[$chosen]) ? $chosen : "",
            "guests" => "1", "remember" => $remembered ? "yes" : ""];
        // A receipt is pending for its own booking, even with two open tabs.
        $id = filter_var(textInput($_GET, "receipt"), FILTER_VALIDATE_INT,
            ["options" => ["min_range" => 1]]);
        if ($id && isset($_SESSION["TourPendingReceipts"][$id])) {
            unset($_SESSION["TourPendingReceipts"][$id]);
            if (isset($_SESSION["TourBookings"][$id])) { $booking = getTourBooking($id); }
        }
    }
    require __DIR__ . "/../views/packages.php";
}

function searchPackagesJson() {
    header("Content-Type: application/json; charset=UTF-8");
    header("Cache-Control: no-store");
    $search = textInput($_GET, "search");
    if (!preg_match('/^.{0,100}$/usD', $search)) {
        http_response_code(400);
        echo json_encode(["error" => "Search must be valid text up to 100 characters."]);
        return;
    }
    $results = [];
    foreach (getPackages($search) as $package) {
        $results[] = ["slug" => $package["slug"], "name" => $package["name"],
            "region" => $package["region"]];
    }
    echo json_encode($results);
}

// A booking ID alone is not enough: the session must own this booking.
function ownedBooking($value) {
    $id = ownTourBookingId($value);
    $booking = getTourBooking($id);
    if (!$booking) {
        http_response_code(404);
        exit("Booking not found.");
    }
    return $booking;
}

function bookTour() {
    postOnly();
    saveBooking();
}

function updateTour() {
    postOnly();
    $editing = ownedBooking(textInput($_POST, "booking_id"));
    saveBooking($editing);
}

function saveBooking($editing = null) {
    $formToken = bookingFormToken((int) ($editing["id"] ?? 0));
    $fields = ["traveler", "phone", "email", "request", "package",
        "date", "guests", "payment", "remember", "document_type", "document_number"];
    $old = [];
    foreach ($fields as $field) {
        $old[$field] = textInput($_POST, $field);
    }

    $packages = bookingPackageChoices(getPackages(), $editing);
    $methods = getPaymentMethods();
    $old["document_number"] = strtoupper($old["document_number"]);
    // Issuing country is fixed on the server, never selected or changed by the client.
    $old["issuing_country"] = $old["document_type"] === "passport" ? "BD" : "";
    $submittedCountry = textInput($_POST, "issuing_country");
    $errors = validateBooking($old, $packages, $methods, $submittedCountry);
    $document = validateDocument($old["document_type"], $editing, $errors);
    if ($document !== null) {
        $document["number"] = $old["document_number"];
        $document["country"] = $old["issuing_country"];
    }
    if ($errors) {
        http_response_code(422);
        listPackages($errors, $old, $editing, $formToken);
        return;
    }

    // Price is read from the database, never from submitted data.
    $package = $packages[$old["package"]];
    $data = $old;
    $data["package_id"] = (int) $package["id"];
    $data["booked_package_title"] = $package["title"];
    $data["guests"] = (int) $old["guests"];
    $data["unit_price"] = (int) $package["price"];
    $data["total"] = $data["unit_price"] * $data["guests"];
    // Move a checked upload only after the entire booking form is valid.
    if ($document !== null) {
        $document["file_name"] = storePassportImage($document);
        if ($document["file_name"] === false) {
            $errors["document_image"] = "Could not save the picture. Check the private upload folder, then choose the file again.";
            http_response_code(422);
            listPackages($errors, $old, $editing, $formToken);
            return;
        }
    }

    $id = saveBookingAndDocument($editing, $data, $document);
    if ($id === false) {
        if ($document !== null) { removePassportImage($document["file_name"]); }
        databaseError();
    }

    // Consume the form token immediately after a successful database save.
    unset($_SESSION["TourForms"][$formToken]);

    // Only remove the previous picture after the database save succeeds.
    $cleanupFailed = false;
    if ($editing && ($document !== null || $old["document_type"] === "")) {
        $cleanupFailed = !removePassportImage($editing["file_name"] ?? "");
    }
    $_SESSION["TourBookings"][$id] = true;
    $_SESSION["TourPendingReceipts"][$id] = true;
    if ($editing) { $_SESSION["TourNotice"] = "Booking updated successfully."; }
    if ($cleanupFailed) { $_SESSION["TourNotice"] = "Booking saved, but the old uploaded picture could not be removed."; }

    if ($old["remember"] === "yes") {
        setcookie("shoreline_package", $old["package"], [
            "expires" => time() + 86400 * 7, "path" => "/", "httponly" => true,
            "samesite" => "Lax"
        ]);
    } else {
        setcookie("shoreline_package", "", time() - 3600, "/");
    }
    header("Location: index.php?receipt=" . $id . "#my-bookings", true, 303);
    exit;
}

function editTour() {
    $editing = ownedBooking(textInput($_GET, "id"));
    // Do not reveal or reuse unsupported documents from older versions.
    $hasPassport = ($editing["document_type"] ?? "") === "passport" &&
        ($editing["issuing_country"] ?? "") === "BD";
    $old = [
        "traveler" => $editing["traveler"],
        "phone" => $editing["phone"],
        "email" => $editing["email"],
        "request" => $editing["special_request"],
        "package" => $editing["package_slug"],
        "date" => $editing["travel_date"],
        "guests" => (string) $editing["guests"],
        "payment" => $editing["payment"],
        "remember" => textInput($_COOKIE, "shoreline_package") !== "" ? "yes" : "",
        "document_type" => $hasPassport ? "passport" : "",
        "document_number" => $hasPassport ? ($editing["document_number"] ?? "") : "",
        "issuing_country" => $hasPassport ? ($editing["issuing_country"] ?? "") : ""
    ];
    listPackages([], $old, $editing);
}

function cancelTour() {
    postOnly();
    $booking = ownedBooking(textInput($_POST, "booking_id"));
    $id = (int) $booking["id"];
    if (!deleteTourBooking($id)) { databaseError(); }
    $cleanupFailed = !removePassportImage($booking["file_name"] ?? "");
    unset($_SESSION["TourBookings"][$id]);
    unset($_SESSION["TourPendingReceipts"][$id]);
    $_SESSION["TourNotice"] = $cleanupFailed
        ? "Booking cancelled, but the uploaded picture could not be removed."
        : "Booking cancelled. Its saved document was removed.";
    header("Location: index.php#my-bookings", true, 303);
    exit;
}
