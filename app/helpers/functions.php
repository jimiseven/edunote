<?php
/**
 * Funciones auxiliares para EduNote
 */

// Función para obtener variables de entorno
function env($key, $default = null) {
    return $_ENV[$key] ?? $default;
}

// Función para generar URLs
function url($path = '') {
    $baseUrl = env('APP_URL', 'http://localhost/edunote');
    return rtrim($baseUrl, '/') . '/' . ltrim($path, '/');
}

// Función para generar URLs de assets
function asset($path) {
    return url('public/' . ltrim($path, '/'));
}

// Función para escapar HTML
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Función para obtener el nombre del usuario actual
function currentUserName() {
    return $_SESSION['user_name'] ?? 'Usuario Demo';
}

// Función para obtener el rol del usuario actual
function currentUserRole() {
    return $_SESSION['user_role'] ?? 'Usuario';
}

// Función para verificar si el usuario está autenticado
function isAuthenticated() {
    return isset($_SESSION['user_id']);
}

// Función para verificar si el usuario tiene un rol específico
function hasRole($role) {
    return currentUserRole() === $role;
}

// Función para formatear fechas
function formatDate($date, $format = 'd/m/Y') {
    if (!$date) return '';
    return date($format, strtotime($date));
}

// Función para formatear fechas con hora
function formatDateTime($date, $format = 'd/m/Y H:i') {
    if (!$date) return '';
    return date($format, strtotime($date));
}

// Función para generar un token CSRF
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Función para verificar token CSRF
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Función para redirigir
function redirect($path) {
    header("Location: " . url($path));
    exit;
}

// Función para obtener la URL actual
function currentUrl() {
    return $_SERVER['REQUEST_URI'] ?? '';
}

// Función para verificar si la URL actual coincide con un patrón
function isCurrentUrl($path) {
    $currentPath = currentUrl();
    $basePath = '/edunote/public/';
    $currentPath = str_replace($basePath, '', $currentPath);
    $currentPath = trim($currentPath, '/');
    
    return $currentPath === $path;
}

// Función para generar un slug
function slugify($text) {
    // Reemplazar caracteres especiales
    $text = str_replace(['á', 'é', 'í', 'ó', 'ú', 'ñ'], ['a', 'e', 'i', 'o', 'u', 'n'], $text);
    $text = str_replace(['Á', 'É', 'Í', 'Ó', 'Ú', 'Ñ'], ['A', 'E', 'I', 'O', 'U', 'N'], $text);
    
    // Convertir a minúsculas
    $text = strtolower($text);
    
    // Reemplazar espacios y caracteres especiales con guiones
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    
    return trim($text, '-');
}

// Función para truncar texto
function truncate($text, $length = 100, $suffix = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }
    
    return substr($text, 0, $length) . $suffix;
}

// Función para formatear números
function formatNumber($number, $decimals = 0) {
    return number_format($number, $decimals, ',', '.');
}

// Función para formatear moneda
function formatCurrency($amount, $currency = 'MXN') {
    $symbols = [
        'MXN' => '$',
        'USD' => '$',
        'EUR' => '€'
    ];
    
    $symbol = $symbols[$currency] ?? $currency;
    return $symbol . formatNumber($amount, 2);
}

// Función para generar un ID único
function generateId($prefix = '') {
    return $prefix . uniqid() . '_' . time();
}

// Función para validar email
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Función para limpiar datos de entrada
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Función para obtener la extensión de un archivo
function getFileExtension($filename) {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}

// Función para verificar si un archivo es una imagen
function isImage($filename) {
    $extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    return in_array(getFileExtension($filename), $extensions);
}

// Función para obtener el tamaño de archivo formateado
function formatFileSize($bytes) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    
    for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
        $bytes /= 1024;
    }
    
    return round($bytes, 2) . ' ' . $units[$i];
}

// Función para generar un color aleatorio
function randomColor() {
    $colors = [
        '#3498db', '#e74c3c', '#2ecc71', '#f39c12', '#9b59b6',
        '#1abc9c', '#e67e22', '#34495e', '#16a085', '#c0392b'
    ];
    
    return $colors[array_rand($colors)];
}

// Función para obtener el tiempo transcurrido
function timeAgo($datetime) {
    $time = time() - strtotime($datetime);
    
    $units = [
        31536000 => 'año',
        2592000 => 'mes',
        604800 => 'semana',
        86400 => 'día',
        3600 => 'hora',
        60 => 'minuto',
        1 => 'segundo'
    ];
    
    foreach ($units as $unit => $label) {
        if ($time >= $unit) {
            $number = floor($time / $unit);
            $plural = $number > 1 ? 's' : '';
            return "hace $number $label$plural";
        }
    }
    
    return 'ahora mismo';
}

// Función para verificar si es un día laboral
function isWorkday($date = null) {
    if (!$date) {
        $date = date('Y-m-d');
    }
    
    $dayOfWeek = date('N', strtotime($date));
    return $dayOfWeek >= 1 && $dayOfWeek <= 5; // Lunes a Viernes
}

// Función para obtener el día de la semana en español
function getDayName($date = null) {
    if (!$date) {
        $date = date('Y-m-d');
    }
    
    $days = [
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
        6 => 'Sábado',
        7 => 'Domingo'
    ];
    
    $dayOfWeek = date('N', strtotime($date));
    return $days[$dayOfWeek] ?? '';
}

// Función para obtener el mes en español
function getMonthName($date = null) {
    if (!$date) {
        $date = date('Y-m-d');
    }
    
    $months = [
        1 => 'Enero',
        2 => 'Febrero',
        3 => 'Marzo',
        4 => 'Abril',
        5 => 'Mayo',
        6 => 'Junio',
        7 => 'Julio',
        8 => 'Agosto',
        9 => 'Septiembre',
        10 => 'Octubre',
        11 => 'Noviembre',
        12 => 'Diciembre'
    ];
    
    $month = date('n', strtotime($date));
    return $months[$month] ?? '';
}
