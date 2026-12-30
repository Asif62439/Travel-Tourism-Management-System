<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/controllers/HotelController.php";
require_once __DIR__ . "/controllers/AuthController.php";
require_once __DIR__ . "/controllers/RoomController.php";

$action = textInput($_GET, "action");

$routes = [
    "hotel" => "showHotel", "search" => "searchHotelsJson", "book" => "bookHotel",
    "login" => "login", "logout" => "logout", "rooms" => "manageRooms",
    "room-save" => "saveRoom", "room-delete" => "removeRoom", "api-rooms" => "roomsApi"
];
$handler = $routes[$action] ?? "listHotels";
$handler();
