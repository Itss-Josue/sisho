<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/controllers/HotelController.php';

$controller = $_GET['controller'] ?? 'hotel';
$action     = $_GET['action'] ?? 'index';

// Crear la conexión con la BD
$pdo = Database::connect();

// Crear controlador pasándole $pdo
if ($controller === 'hotel') {
    $controllerInstance = new HotelController($pdo);
    $controllerInstance->$action();
}
