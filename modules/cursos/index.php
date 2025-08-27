<?php
/**
 * Módulo de Cursos - EduNote
 */

// Verificar autenticación
if (!isAuthenticated()) {
    redirect(url('login'));
}

// Verificar permisos
if (!isAdmin() && !isTeacher()) {
    setFlashMessage('error', 'No tienes permisos para acceder a esta sección');
    redirect(url());
}

// Obtener lista de cursos
try {
    $db = db();
    $cursos = $db->fetchAll("
        SELECT c.*, p.nombre as profesor_nombre, 
               COUNT(e.id) as total_estudiantes
        FROM cursos c
        LEFT JOIN profesores p ON c.profesor_id = p.id
        LEFT JOIN curso_estudiante e ON c.id = e.curso_id
        GROUP BY c.id
        ORDER BY c.nombre
    ");
} catch (Exception $e) {
    logError('Error obteniendo cursos: ' . $e->getMessage());
    $cursos = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Cursos - EduNote</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= asset('css/style.css') ?>" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="<?= url() ?>">
                <strong>EduNote</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="<?= url('cursos') ?>">Cursos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('profesores') ?>">Profesores</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('estudiantes') ?>">Estudiantes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('reportes') ?>">Reportes</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <?= e(currentUserName()) ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= url('dashboard') ?>">Dashboard</a></li>
                            <li><a class="dropdown-item" href="<?= url('profile') ?>">Perfil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= url('logout') ?>">Cerrar Sesión</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container py-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Gestión de Cursos</h1>
                <p class="text-muted">Administra los cursos de la institución</p>
            </div>
            <?php if (isAdmin()): ?>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#cursoModal">
                    <i class="bi bi-plus-circle"></i> Nuevo Curso
                </button>
            <?php endif; ?>
        </div>

        <!-- Search and Filters -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" id="searchInput" placeholder="Buscar cursos...">
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex gap-2">
                    <select class="form-select" id="filterProfesor">
                        <option value="">Todos los profesores</option>
                        <!-- Options will be populated via AJAX -->
                    </select>
                    <select class="form-select" id="filterEstado">
                        <option value="">Todos los estados</option>
                        <option value="activo">Activo</option>
                        <option value="inactivo">Inactivo</option>
                        <option value="finalizado">Finalizado</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Courses Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="sortable" style="cursor: pointer;">
                                    Nombre <i class="bi bi-arrow-down-up"></i>
                                </th>
                                <th>Profesor</th>
                                <th>Horario</th>
                                <th>Estudiantes</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($cursos)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox display-4"></i>
                                        <p class="mt-2">No hay cursos registrados</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($cursos as $curso): ?>
                                    <tr>
                                        <td>
                                            <strong><?= e($curso['nombre']) ?></strong>
                                            <br>
                                            <small class="text-muted"><?= e($curso['codigo']) ?></small>
                                        </td>
                                        <td><?= e($curso['profesor_nombre'] ?? 'Sin asignar') ?></td>
                                        <td>
                                            <?= e($curso['horario']) ?>
                                            <br>
                                            <small class="text-muted"><?= e($curso['aula']) ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary"><?= $curso['total_estudiantes'] ?></span>
                                        </td>
                                        <td>
                                            <?php
                                            $estadoClass = [
                                                'activo' => 'success',
                                                'inactivo' => 'secondary',
                                                'finalizado' => 'warning'
                                            ];
                                            $estadoClass = $estadoClass[$curso['estado']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?= $estadoClass ?>">
                                                <?= ucfirst($curso['estado']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary" 
                                                        onclick="verCurso(<?= $curso['id'] ?>)"
                                                        title="Ver detalles">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <?php if (isAdmin()): ?>
                                                    <button class="btn btn-outline-warning" 
                                                            onclick="editarCurso(<?= $curso['id'] ?>)"
                                                            title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <button class="btn btn-outline-danger btn-delete" 
                                                            onclick="eliminarCurso(<?= $curso['id'] ?>)"
                                                            title="Eliminar">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Modal -->
    <div class="modal fade" id="cursoModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Nuevo Curso</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="cursoForm" data-validate>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre del Curso *</label>
                                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="codigo" class="form-label">Código *</label>
                                    <input type="text" class="form-control" id="codigo" name="codigo" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="profesor_id" class="form-label">Profesor</label>
                                    <select class="form-select" id="profesor_id" name="profesor_id">
                                        <option value="">Seleccionar profesor</option>
                                        <!-- Options will be populated via AJAX -->
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="estado" class="form-label">Estado *</label>
                                    <select class="form-select" id="estado" name="estado" required>
                                        <option value="activo">Activo</option>
                                        <option value="inactivo">Inactivo</option>
                                        <option value="finalizado">Finalizado</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="horario" class="form-label">Horario</label>
                                    <input type="text" class="form-control" id="horario" name="horario" 
                                           placeholder="Ej: Lunes y Miércoles 10:00-12:00">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="aula" class="form-label">Aula</label>
                                    <input type="text" class="form-control" id="aula" name="aula">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= asset('js/app.js') ?>"></script>
    <script>
        // Course management functions
        function verCurso(id) {
            // Implement view course functionality
            console.log('Ver curso:', id);
        }

        function editarCurso(id) {
            // Implement edit course functionality
            console.log('Editar curso:', id);
        }

        function eliminarCurso(id) {
            if (confirm('¿Estás seguro de que quieres eliminar este curso?')) {
                // Implement delete course functionality
                console.log('Eliminar curso:', id);
            }
        }

        // Form submission
        document.getElementById('cursoForm').addEventListener('submit', function(e) {
            e.preventDefault();
            // Implement form submission
            console.log('Formulario enviado');
        });
    </script>
</body>
</html>
