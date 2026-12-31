<?php
require_once "../auth.php";
require_once "../Model/Tourist.php";
header("Content-Type: application/json");
echo json_encode(["exists" => (bool)findByUsername(input($_GET, "username"))]);
