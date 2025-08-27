<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduNote - Sistema de Gestión Educativa</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Sidebar CSS -->
    <link href="<?= asset('css/sidebar.css') ?>" rel="stylesheet">
    
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 0;
            margin-bottom: 3rem;
        }
        
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .stats-section {
            background: #f8f9fa;
            padding: 3rem 0;
            margin: 3rem 0;
        }
        
        .stat-item {
            text-align: center;
            padding: 2rem;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            font-size: 1.1rem;
            color: #6c757d;
            font-weight: 500;
        }
        
        .welcome-card {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .quick-actions {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .action-btn {
            display: flex;
            align-items: center;
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 10px;
            text-decoration: none;
            color: #333;
            background: #f8f9fa;
            transition: all 0.3s ease;
        }
        
        .action-btn:hover {
            background: #667eea;
            color: white;
            transform: translateX(10px);
        }
        
        .action-btn i {
            font-size: 1.5rem;
            margin-right: 1rem;
        }
    </style>
</head>
<body>
    <div class="app-layout">
        <!-- Incluir la sidebar -->
        <?php include BASE_PATH . '/app/views/components/sidebar.php'; ?>
        
        <!-- Contenido principal -->
        <div class="main-content">
            <!-- Hero Section -->
            <div class="hero-section">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <h1 class="display-4 fw-bold mb-3">
                                ¡Bienvenido a EduNote!
                            </h1>
                            <p class="lead mb-4">
                                Sistema integral de gestión educativa que te permite administrar cursos, 
                                profesores, estudiantes y generar reportes de manera eficiente.
                            </p>
                            <div class="d-flex gap-3">
                                <a href="<?= url('dashboard') ?>" class="btn btn-light btn-lg">
                                    <i class="bi bi-speedometer2"></i> Ir al Dashboard
                                </a>
                                <a href="<?= url('cursos') ?>" class="btn btn-outline-light btn-lg">
                                    <i class="bi bi-book"></i> Ver Cursos
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-4 text-center">
                            <i class="bi bi-mortarboard-fill" style="font-size: 8rem; opacity: 0.8;"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contenido principal -->
            <div class="container">
                <!-- Tarjeta de bienvenida -->
                <div class="welcome-card">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3 class="mb-2">¡Hola, <?= currentUserName() ?>!</h3>
                            <p class="mb-0">Bienvenido de vuelta al sistema. Aquí tienes un resumen de las actividades recientes.</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <small>Último acceso: <?= formatDateTime(date('Y-m-d H:i:s')) ?></small>
                        </div>
                    </div>
                </div>
                
                <!-- Estadísticas rápidas -->
                <div class="stats-section">
                    <div class="container">
                        <h2 class="text-center mb-5">Estadísticas del Sistema</h2>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="stat-item">
                                    <div class="stat-number">156</div>
                                    <div class="stat-label">Estudiantes</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-item">
                                    <div class="stat-number">12</div>
                                    <div class="stat-label">Cursos Activos</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-item">
                                    <div class="stat-number">8</div>
                                    <div class="stat-label">Profesores</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-item">
                                    <div class="stat-number">95%</div>
                                    <div class="stat-label">Asistencia</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Características principales -->
                <div class="row mb-5">
                    <div class="col-12">
                        <h2 class="text-center mb-5">Características Principales</h2>
                    </div>
                    <div class="col-lg-4">
                        <div class="feature-card text-center">
                            <div class="feature-icon">
                                <i class="bi bi-book"></i>
                            </div>
                            <h4>Gestión de Cursos</h4>
                            <p class="text-muted">
                                Administra todos los cursos de manera eficiente. 
                                Crea, edita y organiza el contenido académico.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="feature-card text-center">
                            <div class="feature-icon">
                                <i class="bi bi-people"></i>
                            </div>
                            <h4>Gestión de Usuarios</h4>
                            <p class="text-muted">
                                Controla profesores y estudiantes. 
                                Asigna roles y permisos de manera sencilla.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="feature-card text-center">
                            <div class="feature-icon">
                                <i class="bi bi-graph-up"></i>
                            </div>
                            <h4>Reportes y Análisis</h4>
                            <p class="text-muted">
                                Genera reportes detallados y visualiza 
                                el progreso académico de los estudiantes.
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Acciones rápidas -->
                <div class="row">
                    <div class="col-lg-8">
                        <div class="quick-actions">
                            <h4 class="mb-4">
                                <i class="bi bi-lightning text-warning"></i>
                                Acciones Rápidas
                            </h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <a href="<?= url('cursos') ?>" class="action-btn">
                                        <i class="bi bi-plus-circle text-primary"></i>
                                        <div>
                                            <strong>Nuevo Curso</strong>
                                            <small class="d-block text-muted">Crear un nuevo curso</small>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <a href="<?= url('estudiantes') ?>" class="action-btn">
                                        <i class="bi bi-person-plus text-success"></i>
                                        <div>
                                            <strong>Registrar Estudiante</strong>
                                            <small class="d-block text-muted">Agregar nuevo estudiante</small>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <a href="<?= url('profesores') ?>" class="action-btn">
                                        <i class="bi bi-person-workspace text-info"></i>
                                        <div>
                                            <strong>Gestionar Profesores</strong>
                                            <small class="d-block text-muted">Administrar personal docente</small>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <a href="<?= url('reportes') ?>" class="action-btn">
                                        <i class="bi bi-file-earmark-text text-warning"></i>
                                        <div>
                                            <strong>Generar Reporte</strong>
                                            <small class="d-block text-muted">Crear reportes académicos</small>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="quick-actions">
                            <h4 class="mb-4">
                                <i class="bi bi-clock-history text-primary"></i>
                                Actividad Reciente
                            </h4>
                            <div class="activity-item d-flex align-items-center mb-3">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="bi bi-person-plus"></i>
                                </div>
                                <div class="ms-3">
                                    <div class="fw-bold">Nuevo estudiante</div>
                                    <small class="text-muted">María González registrada</small>
                                </div>
                            </div>
                            <div class="activity-item d-flex align-items-center mb-3">
                                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="bi bi-check-circle"></i>
                                </div>
                                <div class="ms-3">
                                    <div class="fw-bold">Curso completado</div>
                                    <small class="text-muted">Matemáticas Básicas</small>
                                </div>
                            </div>
                            <div class="activity-item d-flex align-items-center">
                                <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="bi bi-calendar"></i>
                                </div>
                                <div class="ms-3">
                                    <div class="fw-bold">Evento programado</div>
                                    <small class="text-muted">Reunión de padres</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Sidebar JS -->
    <script src="<?= asset('js/sidebar.js') ?>"></script>
</body>
</html>
