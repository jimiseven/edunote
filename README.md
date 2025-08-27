# EduNote

Sistema de gestión educativa para administrar cursos, profesores, estudiantes y reportes.

## Estructura del Proyecto

```
/edunote/
│
├── app/
│   ├── controllers/     # Controladores de la aplicación
│   ├── models/         # Modelos de datos
│   ├── views/          # Vistas y plantillas
│   └── helpers/        # Funciones auxiliares
│
├── config/             # Archivos de configuración
│
├── modules/            # Módulos específicos
│   ├── cursos/         # Gestión de cursos
│   ├── panel/          # Panel de administración
│   ├── profesores/     # Gestión de profesores
│   ├── estudiantes/    # Gestión de estudiantes
│   └── reportes/       # Generación de reportes
│
├── public/             # Archivos públicos
│   ├── css/           # Hojas de estilo
│   ├── js/            # JavaScript
│   ├── bootstrap/     # Framework Bootstrap
│   ├── img/           # Imágenes
│   └── index.php      # Punto de entrada
│
├── vendor/            # Dependencias de terceros
│
├── .env               # Variables de entorno
├── .htaccess         # Configuración de Apache
└── README.md         # Este archivo
```

## Requisitos del Sistema

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Apache con mod_rewrite habilitado
- Composer (para gestión de dependencias)

## Instalación

1. Clona el repositorio:
```bash
git clone [url-del-repositorio]
cd edunote
```

2. Instala las dependencias:
```bash
composer install
```

3. Configura la base de datos:
   - Crea una base de datos MySQL
   - Copia el archivo `.env.example` a `.env`
   - Configura las variables de entorno en `.env`

4. Ejecuta las migraciones:
```bash
php artisan migrate
```

5. Configura el servidor web:
   - Asegúrate de que el directorio `public/` sea el document root
   - Habilita mod_rewrite en Apache

## Características

- **Gestión de Cursos**: Crear, editar y administrar cursos
- **Gestión de Profesores**: Administrar información de profesores
- **Gestión de Estudiantes**: Gestionar registros de estudiantes
- **Panel de Administración**: Dashboard con estadísticas
- **Reportes**: Generación de reportes académicos
- **Autenticación**: Sistema de login y control de acceso

## Módulos

### Cursos
- Creación y edición de cursos
- Asignación de profesores
- Gestión de horarios
- Control de cupos

### Panel
- Dashboard principal
- Estadísticas generales
- Acceso rápido a funciones

### Profesores
- Registro de profesores
- Gestión de perfiles
- Asignación de cursos

### Estudiantes
- Registro de estudiantes
- Historial académico
- Inscripción a cursos

### Reportes
- Reportes de asistencia
- Calificaciones
- Estadísticas académicas

## Desarrollo

### Estructura MVC
El proyecto sigue el patrón Model-View-Controller:

- **Models**: Lógica de negocio y acceso a datos
- **Views**: Presentación de datos al usuario
- **Controllers**: Manejo de requests y coordinación

### Convenciones de Nomenclatura
- Clases: PascalCase (ej: `UserController`)
- Métodos: camelCase (ej: `getUserData`)
- Variables: camelCase (ej: `$userName`)
- Archivos: PascalCase para clases, lowercase para otros

## Contribución

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

## Soporte

Para soporte técnico, contacta a:
- Email: soporte@edunote.com
- Documentación: [URL de la documentación]

## Changelog

### v1.0.0
- Versión inicial del sistema
- Módulos básicos implementados
- Sistema de autenticación
