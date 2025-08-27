<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduNote - Dashboard</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Sidebar CSS -->
    <link href="<?= asset('css/sidebar.css') ?>" rel="stylesheet">
    
    <style>
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
        }
        
        .stats-card.success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }
        
        .stats-card.warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .stats-card.info {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        .stats-icon {
            font-size: 2.5rem;
            opacity: 0.8;
        }
        
        .stats-number {
            font-size: 2rem;
            font-weight: bold;
            margin: 0.5rem 0;
        }
        
        .stats-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .recent-activity {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .activity-item {
            display: flex;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1.1rem;
        }
        
        .activity-content {
            flex: 1;
        }
        
        .activity-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        .activity-time {
            font-size: 0.85rem;
            color: #6c757d;
        }
        
        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        
        .progress-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        
        .progress-item {
            margin-bottom: 1rem;
        }
        
        .progress-item:last-child {
            margin-bottom: 0;
        }
        
        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        
        .progress-bar {
            height: 8px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="app-layout">
        <!-- Incluir la sidebar -->
        <?php include BASE_PATH . '/app/views/components/sidebar.php'; ?>
        
        <!-- Contenido principal -->
        <div class="main-content">
            <!-- Header -->
            <div class="container-fluid p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h3 mb-0">Dashboard</h1>
                        <p class="text-muted">Bienvenido al sistema de gestión educativa</p>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-primary">
                            <i class="bi bi-plus-circle"></i> Nuevo Curso
                        </button>
                        <button class="btn btn-primary">
                            <i class="bi bi-download"></i> Reporte
                        </button>
                    </div>
                </div>
                
                <!-- Estadísticas -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="stats-number">156</div>
                                    <div class="stats-label">Estudiantes</div>
                                </div>
                                <div class="stats-icon">
                                    <i class="bi bi-people"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card success">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="stats-number">12</div>
                                    <div class="stats-label">Cursos Activos</div>
                                </div>
                                <div class="stats-icon">
                                    <i class="bi bi-book"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card warning">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="stats-number">8</div>
                                    <div class="stats-label">Profesores</div>
                                </div>
                                <div class="stats-icon">
                                    <i class="bi bi-person-workspace"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card info">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="stats-number">95%</div>
                                    <div class="stats-label">Asistencia</div>
                                </div>
                                <div class="stats-icon">
                                    <i class="bi bi-graph-up"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Contenido principal -->
                <div class="row">
                    <div class="col-md-8">
                        <!-- Gráfico de asistencia -->
                        <div class="chart-container">
                            <h5 class="mb-3">
                                <i class="bi bi-graph-up text-primary"></i>
                                Asistencia por Mes
                            </h5>
                            <div style="height: 300px; background: #f8f9fa; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                <div class="text-center text-muted">
                                    <i class="bi bi-bar-chart" style="font-size: 3rem;"></i>
                                    <p class="mt-2">Gráfico de Asistencia</p>
                                    <small>Aquí se mostraría el gráfico real</small>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Actividad reciente -->
                        <div class="recent-activity">
                            <h5 class="mb-3">
                                <i class="bi bi-clock-history text-primary"></i>
                                Actividad Reciente
                            </h5>
                            
                            <div class="activity-item">
                                <div class="activity-icon bg-primary text-white">
                                    <i class="bi bi-person-plus"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Nuevo estudiante registrado</div>
                                    <div class="activity-time">María González se registró en el curso de Matemáticas</div>
                                </div>
                                <small class="text-muted">Hace 5 min</small>
                            </div>
                            
                            <div class="activity-item">
                                <div class="activity-icon bg-success text-white">
                                    <i class="bi bi-check-circle"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Asignación completada</div>
                                    <div class="activity-time">Prof. Rodríguez asignado al curso de Física</div>
                                </div>
                                <small class="text-muted">Hace 15 min</small>
                            </div>
                            
                            <div class="activity-item">
                                <div class="activity-icon bg-warning text-white">
                                    <i class="bi bi-exclamation-triangle"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Recordatorio de evaluación</div>
                                    <div class="activity-time">Evaluación de Historia programada para mañana</div>
                                </div>
                                <small class="text-muted">Hace 1 hora</small>
                            </div>
                            
                            <div class="activity-item">
                                <div class="activity-icon bg-info text-white">
                                    <i class="bi bi-file-earmark-text"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Reporte generado</div>
                                    <div class="activity-time">Reporte mensual de asistencia disponible</div>
                                </div>
                                <small class="text-muted">Hace 2 horas</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <!-- Progreso de cursos -->
                        <div class="progress-card">
                            <h5 class="mb-3">
                                <i class="bi bi-book text-primary"></i>
                                Progreso de Cursos
                            </h5>
                            
                            <div class="progress-item">
                                <div class="progress-label">
                                    <span>Matemáticas</span>
                                    <span>85%</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar bg-primary" style="width: 85%"></div>
                                </div>
                            </div>
                            
                            <div class="progress-item">
                                <div class="progress-label">
                                    <span>Física</span>
                                    <span>72%</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar bg-success" style="width: 72%"></div>
                                </div>
                            </div>
                            
                            <div class="progress-item">
                                <div class="progress-label">
                                    <span>Historia</span>
                                    <span>60%</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar bg-warning" style="width: 60%"></div>
                                </div>
                            </div>
                            
                            <div class="progress-item">
                                <div class="progress-label">
                                    <span>Literatura</span>
                                    <span>45%</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar bg-info" style="width: 45%"></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Próximos eventos -->
                        <div class="recent-activity">
                            <h5 class="mb-3">
                                <i class="bi bi-calendar-event text-primary"></i>
                                Próximos Eventos
                            </h5>
                            
                            <div class="activity-item">
                                <div class="activity-icon bg-danger text-white">
                                    <i class="bi bi-calendar"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Reunión de Padres</div>
                                    <div class="activity-time">15 de Septiembre, 18:00</div>
                                </div>
                            </div>
                            
                            <div class="activity-item">
                                <div class="activity-icon bg-primary text-white">
                                    <i class="bi bi-calendar"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Examen Final</div>
                                    <div class="activity-time">20 de Septiembre, 09:00</div>
                                </div>
                            </div>
                            
                            <div class="activity-item">
                                <div class="activity-icon bg-success text-white">
                                    <i class="bi bi-calendar"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Ceremonia de Graduación</div>
                                    <div class="activity-time">25 de Septiembre, 19:00</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Acciones rápidas -->
                        <div class="recent-activity">
                            <h5 class="mb-3">
                                <i class="bi bi-lightning text-warning"></i>
                                Acciones Rápidas
                            </h5>
                            
                            <div class="d-grid gap-2">
                                <a href="<?= url('cursos') ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-plus-circle"></i> Nuevo Curso
                                </a>
                                <a href="<?= url('estudiantes') ?>" class="btn btn-outline-success btn-sm">
                                    <i class="bi bi-person-plus"></i> Registrar Estudiante
                                </a>
                                <a href="<?= url('profesores') ?>" class="btn btn-outline-info btn-sm">
                                    <i class="bi bi-person-workspace"></i> Gestionar Profesores
                                </a>
                                <a href="<?= url('reportes') ?>" class="btn btn-outline-warning btn-sm">
                                    <i class="bi bi-file-earmark-text"></i> Generar Reporte
                                </a>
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
