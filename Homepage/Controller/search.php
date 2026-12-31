<?php
require_once "../auth.php"; requireAdmin();
require_once "../Model/Tourist.php";
header("Content-Type: application/json");
$rows = getTourists(input($_GET, "q"));
echo json_encode(array_map(fn($r) => ["id"=>$r["id"], "name"=>$r["name"], "username"=>$r["username"]], $rows));
