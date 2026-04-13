<?php

require_once __DIR__ . "/../src/controllers/CustomerController.php";
require_once __DIR__ . "/../DB/db.php";

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($requestUri === '/customers') {
    $conn = DB::connect();
    CustomerController::index($conn);
} else {
    echo "<h1>404 Not Found</h1>";
}