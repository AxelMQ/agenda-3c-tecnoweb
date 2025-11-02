<?php
/**
 * Página Principal
 * Agenda Personal 3C
 * Desarrollado por: Axel Mamani
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/paths.php';
require_once __DIR__ . '/../includes/functions.php';

$titulo = "Agenda Personal 3C";
$path = 'http://localhost/agenda3c';

// Generar menú
$menu_items = [
    ['name' => 'Inicio', 'url' => path('pages/index.php')],
    ['name' => 'Ingreso', 'url' => path('pages/login.php')]
];

$menu = generarMenu($menu_items, $path);

$body = '
<div class="hero-section">
    <div class="hero-content">
        <h1 class="hero-title">🎉 ¡Bienvenido a tu Agenda Personal!</h1>
        <p class="hero-subtitle">
            Sistema de gestión de contactos con arquitectura de tres capas
        </p>
        <div class="hero-buttons">
            <a href="' . path('pages/login.php') . '" class="btn btn-primary btn-large">
                🚀 Iniciar Sesión
            </a>
            <a href="#features" class="btn btn-secondary btn-large">
                📋 Ver Funcionalidades
            </a>
        </div>
    </div>
</div>

<div id="features" class="features-section">
    <div class="container">
        <div class="features-header">
            <h2 class="section-title">🚀 Funcionalidades Principales</h2>
            <p class="features-subtitle">Descubre todas las capacidades de tu agenda personal</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-badge">👥</div>
                <div class="feature-header">
                    <div class="feature-icon">👥</div>
                    <div class="feature-title">
                        <h3>Gestión de Amigos</h3>
                        <span class="feature-category">Contactos</span>
                    </div>
                </div>
                <div class="feature-content">
                    <p>Agrega, modifica y elimina contactos de forma intuitiva</p>
                    <ul class="feature-benefits">
                        <li>✅ Lista completa de contactos</li>
                        <li>✅ Búsqueda y filtrado</li>
                        <li>✅ Edición en tiempo real</li>
                    </ul>
                </div>
                <div class="feature-footer">
                    <span class="feature-status">Disponible</span>
                </div>
            </div>
            
            <div class="feature-card">
                <div class="feature-badge">📸</div>
                <div class="feature-header">
                    <div class="feature-icon">📸</div>
                    <div class="feature-title">
                        <h3>Subir Fotos</h3>
                        <span class="feature-category">Multimedia</span>
                    </div>
                </div>
                <div class="feature-content">
                    <p>Asocia fotografías a tus contactos para identificarlos mejor</p>
                    <ul class="feature-benefits">
                        <li>✅ Subida de imágenes</li>
                        <li>✅ Redimensionamiento automático</li>
                        <li>✅ Vista previa instantánea</li>
                    </ul>
                </div>
                <div class="feature-footer">
                    <span class="feature-status">Disponible</span>
                </div>
            </div>
            
            <div class="feature-card">
                <div class="feature-badge">🔐</div>
                <div class="feature-header">
                    <div class="feature-icon">🔐</div>
                    <div class="feature-title">
                        <h3>Sistema de Login</h3>
                        <span class="feature-category">Seguridad</span>
                    </div>
                </div>
                <div class="feature-content">
                    <p>Acceso diferenciado por tipo de usuario (Propietario/Amigo)</p>
                    <ul class="feature-benefits">
                        <li>✅ Autenticación segura</li>
                        <li>✅ Roles diferenciados</li>
                        <li>✅ Sesiones persistentes</li>
                    </ul>
                </div>
                <div class="feature-footer">
                    <span class="feature-status">Disponible</span>
                </div>
            </div>
            
            <div class="feature-card">
                <div class="feature-badge">🏗️</div>
                <div class="feature-header">
                    <div class="feature-icon">🏗️</div>
                    <div class="feature-title">
                        <h3>Arquitectura 3 Capas</h3>
                        <span class="feature-category">Técnica</span>
                    </div>
                </div>
                <div class="feature-content">
                    <p>Presentación, Negocio y Datos organizados profesionalmente</p>
                    <ul class="feature-benefits">
                        <li>✅ Separación de responsabilidades</li>
                        <li>✅ Código mantenible</li>
                        <li>✅ Escalabilidad garantizada</li>
                    </ul>
                </div>
                <div class="feature-footer">
                    <span class="feature-status">Disponible</span>
                </div>
            </div>
        </div>
        
        <div class="features-footer">
            <p>💡 <strong>Nota:</strong> Todas las funcionalidades están completamente operativas</p>
        </div>
    </div>
</div>

<div class="credentials-section">
    <div class="container">
        <div class="credentials-header">
            <h2 class="section-title">🔐 Credenciales de Prueba</h2>
            <p class="credentials-subtitle">Selecciona un usuario para probar el sistema</p>
        </div>
        
        <div class="credentials-grid">
            <div class="credential-card owner">
                <div class="credential-badge">👑 ADMIN</div>
                <div class="credential-header">
                    <div class="credential-avatar">👑</div>
                    <div class="credential-title">
                        <h3>Propietario</h3>
                        <span class="credential-role">Acceso Completo</span>
                    </div>
                </div>
                <div class="credential-info">
                    <div class="credential-field">
                        <span class="field-label">CI:</span>
                        <span class="field-value">3924689</span>
                    </div>
                    <div class="credential-field">
                        <span class="field-label">Password:</span>
                        <span class="field-value">654321</span>
                    </div>
                </div>
                <div class="credential-actions">
                    <button class="btn-copy" onclick="copyCredentials(\"3924689\", \"654321\")">📋 Copiar</button>
                </div>
            </div>
            
            <div class="credential-card friend">
                <div class="credential-badge">👤 USER</div>
                <div class="credential-header">
                    <div class="credential-avatar">👤</div>
                    <div class="credential-title">
                        <h3>Amigo 1</h3>
                        <span class="credential-role">Usuario Estándar</span>
                    </div>
                </div>
                <div class="credential-info">
                    <div class="credential-field">
                        <span class="field-label">CI:</span>
                        <span class="field-value">3885821</span>
                    </div>
                    <div class="credential-field">
                        <span class="field-label">Password:</span>
                        <span class="field-value">123456</span>
                    </div>
                </div>
                <div class="credential-actions">
                    <button class="btn-copy" onclick="copyCredentials(\"3885821\", \"123456\")">📋 Copiar</button>
                </div>
            </div>
            
            <div class="credential-card friend">
                <div class="credential-badge">👤 USER</div>
                <div class="credential-header">
                    <div class="credential-avatar">👤</div>
                    <div class="credential-title">
                        <h3>Amigo 2</h3>
                        <span class="credential-role">Usuario Estándar</span>
                    </div>
                </div>
                <div class="credential-info">
                    <div class="credential-field">
                        <span class="field-label">CI:</span>
                        <span class="field-value">4012065</span>
                    </div>
                    <div class="credential-field">
                        <span class="field-label">Password:</span>
                        <span class="field-value">123456</span>
                    </div>
                </div>
                <div class="credential-actions">
                    <button class="btn-copy" onclick="copyCredentials(\"4012065\", \"123456\")">📋 Copiar</button>
                </div>
            </div>
            
            <div class="credential-card developer">
                <div class="credential-badge">👨‍💻 DEV</div>
                <div class="credential-header">
                    <div class="credential-avatar">👨‍💻</div>
                    <div class="credential-title">
                        <h3>Axel Mamani</h3>
                        <span class="credential-role">Desarrollador</span>
                    </div>
                </div>
                <div class="credential-info">
                    <div class="credential-field">
                        <span class="field-label">CI:</span>
                        <span class="field-value">14085848</span>
                    </div>
                    <div class="credential-field">
                        <span class="field-label">Password:</span>
                        <span class="field-value">12</span>
                    </div>
                </div>
                <div class="credential-actions">
                    <button class="btn-copy" onclick="copyCredentials(\"14085848\", \"12\")">📋 Copiar</button>
                </div>
            </div>
        </div>
        
        <div class="credentials-footer">
            <p>💡 <strong>Tip:</strong> Haz clic en "Copiar" para copiar las credenciales al portapapeles</p>
        </div>
    </div>
</div>

<div class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>🚀 ¿Listo para comenzar?</h2>
            <p>Inicia sesión con cualquiera de las credenciales de prueba y descubre todas las funcionalidades</p>
            <div class="cta-buttons">
                <a href="' . path('pages/login.php') . '" class="btn btn-primary btn-large">
                    🔐 Acceder al Sistema
                </a>
            </div>
            <div class="cta-features">
                <div class="cta-feature">
                    <span class="cta-icon">👥</span>
                    <span>Gestiona tus contactos</span>
                </div>
                <div class="cta-feature">
                    <span class="cta-icon">📸</span>
                    <span>Sube fotos</span>
                </div>
                <div class="cta-feature">
                    <span class="cta-icon">🔐</span>
                    <span>Acceso seguro</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Función para copiar credenciales al portapapeles
function copyCredentials(ci, password) {
    const credentials = `CI: ${ci}\nPassword: ${password}`;
    
    // Intentar usar la API moderna del portapapeles
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(credentials).then(function() {
            showNotification("✅ Credenciales copiadas al portapapeles", "success");
        }).catch(function(err) {
            fallbackCopyTextToClipboard(credentials);
        });
    } else {
        // Fallback para navegadores más antiguos
        fallbackCopyTextToClipboard(credentials);
    }
}

// Función de respaldo para copiar texto
function fallbackCopyTextToClipboard(text) {
    const textArea = document.createElement("textarea");
    textArea.value = text;
    textArea.style.position = "fixed";
    textArea.style.left = "-999999px";
    textArea.style.top = "-999999px";
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    
    try {
        const successful = document.execCommand("copy");
        if (successful) {
            showNotification("✅ Credenciales copiadas al portapapeles", "success");
        } else {
            showNotification("❌ Error al copiar. Intenta seleccionar y copiar manualmente", "error");
        }
    } catch (err) {
        showNotification("❌ Error al copiar. Intenta seleccionar y copiar manualmente", "error");
    }
    
    document.body.removeChild(textArea);
}

// Función para mostrar notificaciones
function showNotification(message, type = "info") {
    // Crear elemento de notificación
    const notification = document.createElement("div");
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    
    // Agregar estilos
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 10px;
        color: white;
        font-weight: 600;
        z-index: 10000;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        transform: translateX(100%);
        transition: transform 0.3s ease;
        max-width: 300px;
        word-wrap: break-word;
    `;
    
    // Aplicar colores según el tipo
    switch(type) {
        case "success":
            notification.style.background = "linear-gradient(45deg, #28a745, #20c997)";
            break;
        case "error":
            notification.style.background = "linear-gradient(45deg, #dc3545, #c82333)";
            break;
        case "warning":
            notification.style.background = "linear-gradient(45deg, #ffc107, #e0a800)";
            notification.style.color = "#212529";
            break;
        default:
            notification.style.background = "linear-gradient(45deg, #667eea, #764ba2)";
    }
    
    // Agregar al DOM
    document.body.appendChild(notification);
    
    // Animar entrada
    setTimeout(() => {
        notification.style.transform = "translateX(0)";
    }, 100);
    
    // Remover después de 3 segundos
    setTimeout(() => {
        notification.style.transform = "translateX(100%)";
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 3000);
}

// Función para hacer scroll hacia arriba
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
}

// Función para animar los botones de copiar al hacer hover
document.addEventListener("DOMContentLoaded", function() {
    const copyButtons = document.querySelectorAll(".btn-copy");
    copyButtons.forEach(button => {
        button.addEventListener("mouseenter", function() {
            this.style.transform = "scale(1.05)";
            this.style.boxShadow = "0 6px 20px rgba(102, 126, 234, 0.4)";
        });
        
        button.addEventListener("mouseleave", function() {
            this.style.transform = "scale(1)";
            this.style.boxShadow = "0 4px 15px rgba(102, 126, 234, 0.3)";
        });
    });
});
</script>
';

$template_data = [
    'titulo' => $titulo,
    'menu' => $menu,
    'path' => $path,
    'body' => $body,
    'user' => ''
];

echo renderTemplate(__DIR__ . '/../templates/layout.html', $template_data);
?>
