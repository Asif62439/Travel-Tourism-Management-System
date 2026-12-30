<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli("localhost", "root", "", "travelgo");
$db->set_charset("utf8mb4");

function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
