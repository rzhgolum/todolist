<?php
require_once 'database/pdo.php';
require_once 'routes.php';


$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$handler = get_route($method, $path);

header('Content-Type: application/json');
if ($handler) {
    $handler();
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Not Found']);
}
?>