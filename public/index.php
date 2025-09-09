<?php
require __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use Controllers\UserController;

header('Content-Type: application/json');

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$controller = new UserController();

$method = $_SERVER['REQUEST_METHOD'];
$path = $_SERVER['REQUEST_URI'];
$input = json_decode(file_get_contents('php://input'), true);

if (str_contains($path, '/create') && $method === 'POST') {
    echo json_encode($controller->create($input));
    exit;
}

if (str_contains($path, '/login') && $method === 'POST') {
    echo json_encode($controller->login($input));
    exit;
}

if (str_contains($path, '/user') && $method === 'GET') {
    $id = $_GET['id'] ?? 0;
    echo json_encode($controller->get((int)$id));
    exit;
}

if (str_contains($path, '/update') && $method === 'PUT') {
    echo json_encode($controller->update((int)$input['id'], $input));
    exit;
}

if (str_contains($path, '/delete') && $method === 'DELETE') {
    $id = $_GET['id'] ?? 0;
    echo json_encode($controller->delete((int)$id));
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Invalid endpoint']);
