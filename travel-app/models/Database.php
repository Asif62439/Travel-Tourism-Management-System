<?php
// One MySQLi connection, shared by all model functions.
mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect("localhost", "root", "", "travelgo");

if (!$conn) {
    http_response_code(500);
    die("Database connection failed. Start MySQL and import database.sql.");
}

if (!mysqli_set_charset($conn, "utf8mb4")) {
    databaseError();
}

function databaseError() {
    http_response_code(500);
    die("Database operation failed. Check the database setup.");
}
