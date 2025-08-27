<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduNote - Gestión de Cursos</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Sidebar CSS -->
    <link href="<?= asset('css/sidebar.css') ?>" rel="stylesheet">
    
    <style>
        .course-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
        }
        
        .course-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .course-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        
        .course-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .course-subtitle {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .course-status {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        
        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }
        
        .course-stats {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .stat-item {
            text-align: center;
            flex: 1;
        }
        
        .stat-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: #667eea;
        }
        
        .stat-label {
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        .course-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .filter-section {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .search-box {
            position: relative;
        }
        
        .search-box input {
            padding-left: 2.5rem;
            border-radius: 25px;
        }
        
        .search-box i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }
        
        .stats-overview {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .overview-item {
            text-align: center;
        }
        
        .overview-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .overview-label {
            font-size: 1rem;
            opacity: 0.9;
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
                        <h1 class="h3 mb-0">Gestión de Cursos</h1>
                        <p class="text-muted">Administra todos los cursos del sistema</p>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCourseModal">
                            <i class="bi bi-plus-circle"></i> Nuevo Curso
                        </button>
                        <button class="btn btn-outline-secondary">
                            <i class="bi bi-download"></i> Exportar
                        </button>
                    </div>
                </div>
                
                <!-- Estadísticas generales -->
                <div class="stats-overview">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="overview-item">
                                <div class="overview-number">12</div>
                                <div class="overview-label">Total de Cursos</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="overview-item">
                                <div class="overview-number">8</div>
                                <div class="overview-label">Cursos Activos</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="overview-item">
                                <div class="overview-number">156</div>
                                <div class="overview-label">Estudiantes</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="overview-item">
                                <div class="overview-number">8</div>
                                <div class="overview-label">Profesores</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Filtros y búsqueda -->
                <div class="filter-section">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="search-box">
                                <i class="bi bi-search"></i>
                                <input type="text" class="form-control" placeholder="Buscar cursos...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select">
                                <option value="">Todos los estados</option>
                                <option value="active">Activos</option>
                                <option value="inactive">Inactivos</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select">
                                <option value="">Todas las categorías</option>
                                <option value="math">Matemáticas</option>
                                <option value="science">Ciencias</option>
                                <option value="history">Historia</option>
                                <option value="literature">Literatura</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- Lista de cursos -->
                <div class="row">
                    <!-- Curso 1 -->
                    <div class="col-lg-6">
                        <div class="course-card">
                            <div class="course-header">
                                <div>
                                    <div class="course-title">Matemáticas Básicas</div>
                                    <div class="course-subtitle">Prof. María Rodríguez</div>
                                </div>
                                <span class="course-status status-active">Activo</span>
                            </div>
                            
                            <div class="course-stats">
                                <div class="stat-item">
                                    <div class="stat-number">25</div>
                                    <div class="stat-label">Estudiantes</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">85%</div>
                                    <div class="stat-label">Asistencia</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">4.2</div>
                                    <div class="stat-label">Promedio</div>
                                </div>
                            </div>
                            
                            <p class="text-muted mb-3">
                                Curso fundamental de matemáticas para estudiantes de primer año. 
                                Cubre álgebra básica, geometría y estadística.
                            </p>
                            
                            <div class="course-actions">
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Ver
                                </button>
                                <button class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i> Editar
                                </button>
                                <button class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-people"></i> Estudiantes
                                </button>
                                <button class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-graph-up"></i> Reportes
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Curso 2 -->
                    <div class="col-lg-6">
                        <div class="course-card">
                            <div class="course-header">
                                <div>
                                    <div class="course-title">Física Avanzada</div>
                                    <div class="course-subtitle">Prof. Carlos López</div>
                                </div>
                                <span class="course-status status-active">Activo</span>
                            </div>
                            
                            <div class="course-stats">
                                <div class="stat-item">
                                    <div class="stat-number">18</div>
                                    <div class="stat-label">Estudiantes</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">92%</div>
                                    <div class="stat-label">Asistencia</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">4.5</div>
                                    <div class="stat-label">Promedio</div>
                                </div>
                            </div>
                            
                            <p class="text-muted mb-3">
                                Curso avanzado de física que incluye mecánica cuántica, 
                                termodinámica y electromagnetismo.
                            </p>
                            
                            <div class="course-actions">
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Ver
                                </button>
                                <button class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i> Editar
                                </button>
                                <button class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-people"></i> Estudiantes
                                </button>
                                <button class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-graph-up"></i> Reportes
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Curso 3 -->
                    <div class="col-lg-6">
                        <div class="course-card">
                            <div class="course-header">
                                <div>
                                    <div class="course-title">Historia Universal</div>
                                    <div class="course-subtitle">Prof. Ana García</div>
                                </div>
                                <span class="course-status status-active">Activo</span>
                            </div>
                            
                            <div class="course-stats">
                                <div class="stat-item">
                                    <div class="stat-number">30</div>
                                    <div class="stat-label">Estudiantes</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">78%</div>
                                    <div class="stat-label">Asistencia</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">3.8</div>
                                    <div class="stat-label">Promedio</div>
                                </div>
                            </div>
                            
                            <p class="text-muted mb-3">
                                Exploración de la historia mundial desde la antigüedad 
                                hasta la era moderna con enfoque en eventos clave.
                            </p>
                            
                            <div class="course-actions">
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Ver
                                </button>
                                <button class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i> Editar
                                </button>
                                <button class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-people"></i> Estudiantes
                                </button>
                                <button class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-graph-up"></i> Reportes
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Curso 4 -->
                    <div class="col-lg-6">
                        <div class="course-card">
                            <div class="course-header">
                                <div>
                                    <div class="course-title">Literatura Española</div>
                                    <div class="course-subtitle">Prof. Luis Martínez</div>
                                </div>
                                <span class="course-status status-inactive">Inactivo</span>
                            </div>
                            
                            <div class="course-stats">
                                <div class="stat-item">
                                    <div class="stat-number">22</div>
                                    <div class="stat-label">Estudiantes</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">65%</div>
                                    <div class="stat-label">Asistencia</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">3.5</div>
                                    <div class="stat-label">Promedio</div>
                                </div>
                            </div>
                            
                            <p class="text-muted mb-3">
                                Análisis de obras literarias españolas desde el Siglo de Oro 
                                hasta la literatura contemporánea.
                            </p>
                            
                            <div class="course-actions">
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Ver
                                </button>
                                <button class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i> Editar
                                </button>
                                <button class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-people"></i> Estudiantes
                                </button>
                                <button class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-graph-up"></i> Reportes
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Paginación -->
                <nav aria-label="Navegación de cursos" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">Anterior</a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">Siguiente</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    
    <!-- Modal para agregar curso -->
    <div class="modal fade" id="addCourseModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nuevo Curso</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nombre del Curso</label>
                                    <input type="text" class="form-control" placeholder="Ej: Matemáticas Básicas">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Profesor</label>
                                    <select class="form-select">
                                        <option value="">Seleccionar profesor</option>
                                        <option value="1">María Rodríguez</option>
                                        <option value="2">Carlos López</option>
                                        <option value="3">Ana García</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Categoría</label>
                                    <select class="form-select">
                                        <option value="">Seleccionar categoría</option>
                                        <option value="math">Matemáticas</option>
                                        <option value="science">Ciencias</option>
                                        <option value="history">Historia</option>
                                        <option value="literature">Literatura</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Estado</label>
                                    <select class="form-select">
                                        <option value="active">Activo</option>
                                        <option value="inactive">Inactivo</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea class="form-control" rows="3" placeholder="Descripción del curso"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Fecha de Inicio</label>
                                    <input type="date" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Fecha de Fin</label>
                                    <input type="date" class="form-control">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary">Crear Curso</button>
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
