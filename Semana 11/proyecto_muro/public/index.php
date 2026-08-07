<?php

// Activar reporte de errores en pantalla
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../app/config/Database.php';
require_once __DIR__ . '/../app/models/Publicacion.php';
require_once __DIR__ . '/../app/controllers/PublicacionController.php';

try {
    $pdo = (new Database())->conectar();
    $modelo = new Publicacion($pdo);
    $controlador = new PublicacionController($modelo);
    $controlador->procesar();
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Error de ejecución</h1>';
    echo '<p><strong>Mensaje:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>';
    echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
}