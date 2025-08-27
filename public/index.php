<?php
/**
 * EduNote - Sistema de Gestión Educativa
 * Punto de entrada principal de la aplicación
 */

// Definir la ruta base de la aplicación
define('BASE_PATH', dirname(__DIR__));

// Cargar las funciones auxiliares
require_once BASE_PATH . '/app/helpers/functions.php';

// Cargar la configuración de base de datos
require_once BASE_PATH . '/config/database.php';

// Cargar las variables de entorno manualmente si existe .env
if (file_exists(BASE_PATH . '/.env')) {
    $envFile = file_get_contents(BASE_PATH . '/.env');
    $lines = explode("\n", $envFile);
    foreach ($lines as $line) {
        $line = trim($line);
        if (!empty($line) && strpos($line, '=') !== false && !str_starts_with($line, '#')) {
            list($key, $value) = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value);
        }
    }
}

// Establecer valores por defecto si no están definidos
if (!isset($_ENV['APP_DEBUG'])) $_ENV['APP_DEBUG'] = 'true';
if (!isset($_ENV['APP_URL'])) $_ENV['APP_URL'] = 'http://localhost/edunote';

// Configurar el manejo de errores
error_reporting(E_ALL);
ini_set('display_errors', $_ENV['APP_DEBUG'] ?? '0');

// Iniciar la sesión
session_start();

// Configurar el timezone
date_default_timezone_set('America/Mexico_City');

// Simular usuario logueado para pruebas
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['user_name'] = 'Administrador Demo';
    $_SESSION['user_role'] = 'admin';
}

// Obtener la ruta actual
$requestUri = $_SERVER['REQUEST_URI'] ?? '';
$basePath = '/edunote/public/';
$path = str_replace($basePath, '', $requestUri);
$path = trim($path, '/');

if (empty($path)) {
    $path = 'home';
}

// Definir rutas
$routes = [
    'home' => 'home.php',
    'dashboard' => 'dashboard.php',
    'cursos' => 'cursos.php',
    'profesores' => 'profesores.php',
    'estudiantes' => 'estudiantes.php',
    'reportes' => 'reportes.php',
    'asignacion' => 'asignacion.php',
    'panel' => 'panel.php'
];

// Cargar la vista correspondiente
if (isset($routes[$path])) {
    $viewFile = BASE_PATH . '/app/views/' . $routes[$path];
    if (file_exists($viewFile)) {
        include $viewFile;
    } else {
        // Si no existe la vista, mostrar página de error
        include BASE_PATH . '/app/views/error/404.php';
    }
} else {
    // Ruta no encontrada
    include BASE_PATH . '/app/views/error/404.php';
}
