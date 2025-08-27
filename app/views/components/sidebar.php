<?php
/**
 * Sidebar Component - EduNote
 */

// Obtener la ruta actual para marcar el menú activo
$currentPath = $_SERVER['REQUEST_URI'] ?? '';
$currentPath = str_replace('/edunote/public/', '', $currentPath);
$currentPath = trim($currentPath, '/');

if (empty($currentPath)) {
    $currentPath = 'home';
}

// Función para verificar si el menú está activo
function isActive($path) {
    global $currentPath;
    return $currentPath === $path ? 'active' : '';
}

// Función para obtener el icono del menú
function getMenuIcon($module) {
    $icons = [
        'home' => 'bi-house-door',
        'cursos' => 'bi-book',
        'panel' => 'bi-speedometer2',
        'profesores' => 'bi-person-workspace',
        'estudiantes' => 'bi-people',
        'reportes' => 'bi-graph-up',
        'asignacion' => 'bi-person-gear',
        'informacion' => 'bi-info-circle'
    ];
    
    return $icons[$module] ?? 'bi-circle';
}
?>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <!-- Logo y Título -->
    <div class="sidebar-header">
        <div class="sidebar-brand">
            <i class="bi bi-mortarboard-fill text-primary"></i>
            <span class="brand-text">EduNote</span>
        </div>
        <button class="btn btn-link sidebar-toggle" id="sidebarToggle">
            <i class="bi bi-list"></i>
        </button>
    </div>

    <!-- Menú Principal -->
    <nav class="sidebar-nav">
        <ul class="nav flex-column">
            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link <?= isActive('home') ?>" href="<?= url() ?>">
                    <i class="bi <?= getMenuIcon('home') ?>"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            <!-- Panel de Control -->
            <li class="nav-item">
                <a class="nav-link <?= isActive('panel') ?>" href="<?= url('panel') ?>">
                    <i class="bi <?= getMenuIcon('panel') ?>"></i>
                    <span class="nav-text">Panel de Control</span>
                </a>
            </li>

            <!-- Separador -->
            <li class="nav-divider">
                <span>Gestión Académica</span>
            </li>

            <!-- Cursos -->
            <li class="nav-item">
                <a class="nav-link <?= isActive('cursos') ?>" href="<?= url('cursos') ?>">
                    <i class="bi <?= getMenuIcon('cursos') ?>"></i>
                    <span class="nav-text">Cursos</span>
                    <span class="badge bg-primary ms-auto">12</span>
                </a>
            </li>

            <!-- Asignación de Profesores -->
            <li class="nav-item">
                <a class="nav-link <?= isActive('asignacion') ?>" href="<?= url('asignacion') ?>">
                    <i class="bi <?= getMenuIcon('asignacion') ?>"></i>
                    <span class="nav-text">Asignación de Profesores</span>
                </a>
            </li>

            <!-- Separador -->
            <li class="nav-divider">
                <span>Gestión de Usuarios</span>
            </li>

            <!-- Profesores -->
            <li class="nav-item">
                <a class="nav-link <?= isActive('profesores') ?>" href="<?= url('profesores') ?>">
                    <i class="bi <?= getMenuIcon('profesores') ?>"></i>
                    <span class="nav-text">Profesores</span>
                    <span class="badge bg-success ms-auto">8</span>
                </a>
            </li>

            <!-- Información de Estudiantes -->
            <li class="nav-item">
                <a class="nav-link <?= isActive('estudiantes') ?>" href="<?= url('estudiantes') ?>">
                    <i class="bi <?= getMenuIcon('estudiantes') ?>"></i>
                    <span class="nav-text">Información de Estudiantes</span>
                    <span class="badge bg-info ms-auto">156</span>
                </a>
            </li>

            <!-- Separador -->
            <li class="nav-divider">
                <span>Reportes y Análisis</span>
            </li>

            <!-- Reportes -->
            <li class="nav-item">
                <a class="nav-link <?= isActive('reportes') ?>" href="<?= url('reportes') ?>">
                    <i class="bi <?= getMenuIcon('reportes') ?>"></i>
                    <span class="nav-text">Reportes</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Footer de la Sidebar -->
    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">
                <i class="bi bi-person-circle"></i>
            </div>
            <div class="user-details">
                <div class="user-name"><?= currentUserName() ?></div>
                <div class="user-role"><?= ucfirst($_SESSION['user_role'] ?? 'Usuario') ?></div>
            </div>
        </div>
        <div class="sidebar-actions">
            <a href="<?= url('profile') ?>" class="btn btn-sm btn-outline-light" title="Perfil">
                <i class="bi bi-person"></i>
            </a>
            <a href="<?= url('logout') ?>" class="btn btn-sm btn-outline-danger" title="Cerrar Sesión">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<!-- Overlay para móviles -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>
