<?php
/**
 * EduNote - Versión de Prueba sin Composer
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

echo "<h1>EduNote - Sistema de Gestión Educativa</h1>";
echo "<p>¡Bienvenido al sistema!</p>";
echo "<p>Fecha y hora: " . date('Y-m-d H:i:s') . "</p>";
echo "<p>PHP Version: " . phpversion() . "</p>";

// Probar cargar funciones
try {
    require_once BASE_PATH . '/app/helpers/functions.php';
    echo "<p>✅ Funciones auxiliares cargadas</p>";
    
    // Probar algunas funciones
    if (function_exists('env')) {
        echo "<p>✅ Función env() disponible</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error cargando funciones: " . $e->getMessage() . "</p>";
}

// Probar cargar base de datos
try {
    require_once BASE_PATH . '/config/database.php';
    echo "<p>✅ Configuración de BD cargada</p>";
    
    // Probar conexión a BD
    if (function_exists('db')) {
        echo "<p>✅ Función db() disponible</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error cargando BD: " . $e->getMessage() . "</p>";
}

// Cargar variables de entorno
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
    echo "<p>✅ Variables de entorno cargadas</p>";
}

echo "<hr>";
echo "<h2>Enlaces de Prueba:</h2>";
echo "<ul>";
echo "<li><a href='hello.php'>Hello World</a></li>";
echo "<li><a href='simple-test.php'>Prueba Simple</a></li>";
echo "<li><a href='debug.php'>Debug Completo</a></li>";
echo "<li><a href='info.php'>Info de PHP</a></li>";
echo "</ul>";

echo "<hr>";
echo "<h2>Variables de Entorno:</h2>";
echo "<ul>";
echo "<li>APP_DEBUG: " . ($_ENV['APP_DEBUG'] ?? 'no definido') . "</li>";
echo "<li>APP_URL: " . ($_ENV['APP_URL'] ?? 'no definido') . "</li>";
echo "<li>DB_HOST: " . ($_ENV['DB_HOST'] ?? 'no definido') . "</li>";
echo "<li>DB_NAME: " . ($_ENV['DB_NAME'] ?? 'no definido') . "</li>";
echo "</ul>";
?>
