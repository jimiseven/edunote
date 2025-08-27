<?php
/**
 * EduNote - Versión Funcional sin Dependencias Externas
 */

// Definir la ruta base de la aplicación
define('BASE_PATH', dirname(__DIR__));

// Configurar el manejo de errores
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Iniciar la sesión
session_start();

// Configurar el timezone
date_default_timezone_set('America/Mexico_City');

// Cargar variables de entorno manualmente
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

// Establecer valores por defecto
if (!isset($_ENV['APP_DEBUG'])) $_ENV['APP_DEBUG'] = 'true';
if (!isset($_ENV['APP_URL'])) $_ENV['APP_URL'] = 'http://localhost/edunote';

// Función env() simple
function env($key, $default = null) {
    return $_ENV[$key] ?? $default;
}

// Función url() simple
function url($path = '') {
    $baseUrl = env('APP_URL', 'http://localhost/edunote');
    return rtrim($baseUrl, '/') . '/' . ltrim($path, '/');
}

// Función asset() simple
function asset($path) {
    return url('public/' . ltrim($path, '/'));
}

// Función e() para escapar HTML
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Router simple
$requestUri = $_SERVER['REQUEST_URI'];
$basePath = '/edunote/public/';
$path = str_replace($basePath, '', $requestUri);
$path = trim($path, '/');

if (empty($path)) {
    $path = 'home';
}

// Definir rutas
$routes = [
    'home' => 'home.php',
    'login' => 'auth/login.php',
    'dashboard' => 'dashboard/index.php',
    'cursos' => 'modules/cursos/index.php',
    'profesores' => 'modules/profesores/index.php',
    'estudiantes' => 'modules/estudiantes/index.php',
    'reportes' => 'modules/reportes/index.php'
];

// Cargar la vista correspondiente
if (isset($routes[$path])) {
    $viewFile = BASE_PATH . '/app/views/' . $routes[$path];
    if (file_exists($viewFile)) {
        include $viewFile;
    } else {
        echo "<h1>404 - Vista no encontrada</h1>";
        echo "<p>No se encontró la vista: " . e($routes[$path]) . "</p>";
    }
} else {
    echo "<h1>404 - Página no encontrada</h1>";
    echo "<p>La ruta '" . e($path) . "' no existe.</p>";
    echo "<p><a href='" . url() . "'>Volver al inicio</a></p>";
}
?>
