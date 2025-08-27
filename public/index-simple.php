<?php
/**
 * EduNote - Versión Simplificada para Pruebas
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
} catch (Exception $e) {
    echo "<p>❌ Error cargando funciones: " . $e->getMessage() . "</p>";
}

// Probar cargar base de datos
try {
    require_once BASE_PATH . '/config/database.php';
    echo "<p>✅ Configuración de BD cargada</p>";
} catch (Exception $e) {
    echo "<p>❌ Error cargando BD: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h2>Enlaces de Prueba:</h2>";
echo "<ul>";
echo "<li><a href='simple-test.php'>Prueba Simple</a></li>";
echo "<li><a href='debug.php'>Debug Completo</a></li>";
echo "<li><a href='test.php'>Test Original</a></li>";
echo "</ul>";
?>
