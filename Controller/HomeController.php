<?php
// Shared Controller: Returns live MySQL stats & available blood stock as JSON for index.html
require_once __DIR__ . "/../Model/db.php";

header("Content-Type: application/json");

$db = new Database();
$stats = $db->getAdminStats();
$stock = $db->searchInventory("", "", true);

echo json_encode([
    "ok" => true,
    "stats" => $stats,
    "stock" => $stock
]);
