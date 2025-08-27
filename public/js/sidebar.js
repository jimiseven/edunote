/**
 * Sidebar JavaScript - EduNote
 */

document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const mainContent = document.querySelector('.main-content');
    
    // Estado de la sidebar
    let sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
    
    // Inicializar estado
    initSidebar();
    
    // Toggle de la sidebar
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', toggleSidebar);
    }
    
    // Cerrar sidebar en móviles al hacer clic en overlay
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', closeSidebarMobile);
    }
    
    // Cerrar sidebar en móviles al hacer clic en enlaces
    const navLinks = document.querySelectorAll('.sidebar-nav .nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                closeSidebarMobile();
            }
        });
    });
    
    // Responsive: cerrar sidebar al cambiar tamaño de ventana
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            sidebarOverlay.classList.remove('show');
        }
    });
    
    // Función para inicializar la sidebar
    function initSidebar() {
        if (sidebarCollapsed) {
            sidebar.classList.add('collapsed');
            if (mainContent) {
                mainContent.classList.add('sidebar-collapsed');
            }
        }
        
        // Agregar tooltips a los enlaces cuando está colapsada
        updateTooltips();
    }
    
    // Función para alternar la sidebar
    function toggleSidebar() {
        sidebarCollapsed = !sidebarCollapsed;
        
        if (sidebarCollapsed) {
            sidebar.classList.add('collapsed');
            if (mainContent) {
                mainContent.classList.add('sidebar-collapsed');
            }
        } else {
            sidebar.classList.remove('collapsed');
            if (mainContent) {
                mainContent.classList.remove('sidebar-collapsed');
            }
        }
        
        // Guardar estado en localStorage
        localStorage.setItem('sidebarCollapsed', sidebarCollapsed);
        
        // Actualizar tooltips
        updateTooltips();
    }
    
    // Función para cerrar sidebar en móviles
    function closeSidebarMobile() {
        sidebar.classList.remove('show');
        sidebarOverlay.classList.remove('show');
    }
    
    // Función para abrir sidebar en móviles
    function openSidebarMobile() {
        sidebar.classList.add('show');
        sidebarOverlay.classList.add('show');
    }
    
    // Función para actualizar tooltips
    function updateTooltips() {
        const navLinks = document.querySelectorAll('.sidebar-nav .nav-link');
        
        navLinks.forEach(link => {
            const text = link.querySelector('.nav-text');
            if (text) {
                const title = text.textContent.trim();
                link.setAttribute('title', title);
            }
        });
    }
    
    // Función para mostrar sidebar en móviles (para usar desde otros archivos)
    window.showSidebarMobile = openSidebarMobile;
    
    // Función para ocultar sidebar en móviles (para usar desde otros archivos)
    window.hideSidebarMobile = closeSidebarMobile;
    
    // Función para alternar sidebar (para usar desde otros archivos)
    window.toggleSidebar = toggleSidebar;
    
    // Agregar botón de toggle para móviles en el header principal
    addMobileToggleButton();
    
    // Función para agregar botón de toggle en móviles
    function addMobileToggleButton() {
        const header = document.querySelector('.main-header, .navbar, header');
        if (header && window.innerWidth <= 768) {
            const mobileToggle = document.createElement('button');
            mobileToggle.className = 'btn btn-link d-md-none';
            mobileToggle.innerHTML = '<i class="bi bi-list"></i>';
            mobileToggle.addEventListener('click', openSidebarMobile);
            
            // Insertar al inicio del header
            header.insertBefore(mobileToggle, header.firstChild);
        }
    }
    
    // Animaciones suaves para los enlaces
    const navItems = document.querySelectorAll('.nav-item');
    navItems.forEach((item, index) => {
        item.style.animationDelay = `${index * 0.1}s`;
        item.classList.add('animate-in');
    });
    
    // Efectos de hover mejorados
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(8px)';
        });
        
        link.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0)';
        });
    });
    
    // Contador de notificaciones dinámico
    updateNotificationCounts();
    
    // Función para actualizar contadores de notificaciones
    function updateNotificationCounts() {
        // Aquí puedes agregar lógica para obtener contadores reales desde el servidor
        const counters = {
            'cursos': 12,
            'profesores': 8,
            'estudiantes': 156
        };
        
        Object.keys(counters).forEach(key => {
            const link = document.querySelector(`[href*="${key}"]`);
            if (link) {
                const badge = link.querySelector('.badge');
                if (badge) {
                    badge.textContent = counters[key];
                }
            }
        });
    }
    
    // Función para resaltar el menú activo
    highlightActiveMenu();
    
    function highlightActiveMenu() {
        const currentPath = window.location.pathname;
        const navLinks = document.querySelectorAll('.nav-link');
        
        navLinks.forEach(link => {
            link.classList.remove('active');
            
            const href = link.getAttribute('href');
            if (href && currentPath.includes(href.replace(url(), ''))) {
                link.classList.add('active');
            }
        });
    }
    
    // Agregar efectos de sonido (opcional)
    addSoundEffects();
    
    function addSoundEffects() {
        const navLinks = document.querySelectorAll('.nav-link');
        
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                // Efecto visual de clic
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });
    }
    
    // Función para actualizar información del usuario
    updateUserInfo();
    
    function updateUserInfo() {
        const userName = document.querySelector('.user-name');
        const userRole = document.querySelector('.user-role');
        
        // Aquí puedes obtener información real del usuario desde el servidor
        if (userName && !userName.textContent.trim()) {
            userName.textContent = 'Usuario Demo';
        }
        
        if (userRole && !userRole.textContent.trim()) {
            userRole.textContent = 'Administrador';
        }
    }
});

// Estilos CSS adicionales para animaciones
const additionalStyles = `
    .nav-item.animate-in {
        animation: slideInLeft 0.5s ease forwards;
        opacity: 0;
        transform: translateX(-20px);
    }
    
    @keyframes slideInLeft {
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    .nav-link {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .sidebar {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
`;

// Agregar estilos al documento
const styleSheet = document.createElement('style');
styleSheet.textContent = additionalStyles;
document.head.appendChild(styleSheet);
