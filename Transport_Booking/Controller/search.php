
<?php
require_once __DIR__ . "/../auth.php";
requireLogin();

header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");

require_once __DIR__ . "/../Model/Booking.php";

$search = textInput($_GET, "search");
$bookings = [];

if ($search !== "") {
    $result = searchUserBookings($_SESSION["UserId"], $search);

    while ($row = $result->fetch_assoc()) {
        $bookings[] = [
            "id" => $row["id"],
            "transport_type" => $row["transport_type"],
            "from_city" => $row["from_city"],
            "to_city" => $row["to_city"],
            "travel_date" => $row["travel_date"]
        ];
    }
}

echo json_encode($bookings);
