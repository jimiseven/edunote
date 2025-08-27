<?php
// Archivo de debug para EduNote

echo "<h1>Debug de EduNote</h1>";

// Paso 1: Verificar que PHP funciona
echo "<h2>Paso 1: PHP funciona</h2>";
echo "✅ PHP está funcionando<br>";

// Paso 2: Verificar la ruta base
echo "<h2>Paso 2: Ruta base</h2>";
define('BASE_PATH', dirname(__DIR__));
echo "BASE_PATH: " . BASE_PATH . "<br>";

// Paso 3: Verificar archivos
echo "<h2>Paso 3: Verificar archivos</h2>";
$files = [
    BASE_PATH . '/app/helpers/functions.php',
    BASE_PATH . '/config/database.php',
    BASE_PATH . '/.env'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        echo "✅ " . basename($file) . " existe<br>";
    } else {
        echo "❌ " . basename($file) . " NO existe<br>";
    }
}

// Paso 4: Probar cargar funciones
echo "<h2>Paso 4: Cargar funciones</h2>";
try {
    require_once BASE_PATH . '/app/helpers/functions.php';
    echo "✅ Funciones cargadas correctamente<br>";
} catch (Exception $e) {
    echo "❌ Error cargando funciones: " . $e->getMessage() . "<br>";
}

// Paso 5: Probar cargar base de datos
echo "<h2>Paso 5: Cargar base de datos</h2>";
try {
    require_once BASE_PATH . '/config/database.php';
    echo "✅ Configuración de BD cargada<br>";
} catch (Exception $e) {
    echo "❌ Error cargando BD: " . $e->getMessage() . "<br>";
}

// Paso 6: Verificar variables de entorno
echo "<h2>Paso 6: Variables de entorno</h2>";
if (function_exists('env')) {
    echo "APP_DEBUG: " . (env('APP_DEBUG') ?? 'no definido') . "<br>";
    echo "APP_URL: " . (env('APP_URL') ?? 'no definido') . "<br>";
} else {
    echo "❌ Función env() no disponible<br>";
}

echo "<h2>Debug completado</h2>";
?>
