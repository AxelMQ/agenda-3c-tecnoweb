<?php
/**
 * Página de Login
 * Agenda Personal 3C
 * Desarrollado por: Axel Mamani
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/paths.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

$titulo = "Iniciar Sesión - Agenda Personal 3C";
$path = obtenerRutaBase();

// Procesar login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ci = limpiarDatos($_POST['ci']);
    $password = limpiarDatos($_POST['password']);
    
    if (autenticarUsuario($ci, $password)) {
        header("Location: " . path('pages/menu.php'));
        exit();
    } else {
        $mensaje = mostrarMensaje("Credenciales incorrectas. Verifica tu CI y contraseña.", "error");
    }
}

// Generar menú
$menu_items = [
    ['name' => 'Inicio', 'url' => path('pages/index.php')],
    ['name' => 'Ingreso', 'url' => path('pages/login.php')]
];

$menu = generarMenu($menu_items, $path);

$body = '
<div class="login-container">
    <div class="login-header">
        <div class="login-icon">🔐</div>
        <h1>Iniciar Sesión</h1>
        <p>Accede a tu agenda personal de forma segura</p>
    </div>
    
    ' . (isset($mensaje) ? $mensaje : '') . '
    
    <div class="login-form-container">
        <form method="post" action="" class="login-form">
            <div class="form-group">
                <label for="ci">Usuario (CI)</label>
                <input type="text" id="ci" name="ci" placeholder="Ingresa tu número de CI" required>
            </div>
            
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña" required>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-login">
                    🚀 Ingresar
                </button>
                <button type="reset" class="btn-reset">
                    🔄 Limpiar
                </button>
            </div>
        </form>
    </div>
    
    <div class="credentials-section">
        <div class="credentials-header">
            <h3>📋 Credenciales de Prueba</h3>
            <p>Usa cualquiera de estas credenciales para probar el sistema</p>
        </div>
        
        <div class="credentials-grid">
            <div class="credential-card owner">
                <div class="credential-badge">Propietario</div>
                <div class="credential-header">
                    <div class="credential-avatar">👑</div>
                    <div class="credential-title">
                        <h3>Propietario</h3>
                        <span class="credential-role">Administrador</span>
                    </div>
                </div>
                <div class="credential-info">
                    <div class="credential-field">
                        <span class="field-label">CI:</span>
                        <span class="field-value" data-value="3924689">3924689</span>
                        <button class="btn-copy" onclick="copyToClipboard(\'3924689\')">
                            📋 Copiar
                        </button>
                    </div>
                    <div class="credential-field">
                        <span class="field-label">Pass:</span>
                        <span class="field-value" data-value="654321">654321</span>
                        <button class="btn-copy" onclick="copyToClipboard(\'654321\')">
                            📋 Copiar
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="credential-card friend">
                <div class="credential-badge">Amigo</div>
                <div class="credential-header">
                    <div class="credential-avatar">👤</div>
                    <div class="credential-title">
                        <h3>Amigo 1</h3>
                        <span class="credential-role">Usuario</span>
                    </div>
                </div>
                <div class="credential-info">
                    <div class="credential-field">
                        <span class="field-label">CI:</span>
                        <span class="field-value" data-value="3885821">3885821</span>
                        <button class="btn-copy" onclick="copyToClipboard(\'3885821\')">
                            📋 Copiar
                        </button>
                    </div>
                    <div class="credential-field">
                        <span class="field-label">Pass:</span>
                        <span class="field-value" data-value="123456">123456</span>
                        <button class="btn-copy" onclick="copyToClipboard(\'123456\')">
                            📋 Copiar
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="credential-card friend">
                <div class="credential-badge">Amigo</div>
                <div class="credential-header">
                    <div class="credential-avatar">👤</div>
                    <div class="credential-title">
                        <h3>Amigo 2</h3>
                        <span class="credential-role">Usuario</span>
                    </div>
                </div>
                <div class="credential-info">
                    <div class="credential-field">
                        <span class="field-label">CI:</span>
                        <span class="field-value" data-value="4012065">4012065</span>
                        <button class="btn-copy" onclick="copyToClipboard(\'4012065\')">
                            📋 Copiar
                        </button>
                    </div>
                    <div class="credential-field">
                        <span class="field-label">Pass:</span>
                        <span class="field-value" data-value="123456">123456</span>
                        <button class="btn-copy" onclick="copyToClipboard(\'123456\')">
                            📋 Copiar
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="credential-card developer">
                <div class="credential-badge">Desarrollador</div>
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
                        <span class="field-value" data-value="14085848">14085848</span>
                        <button class="btn-copy" onclick="copyToClipboard(\'14085848\')">
                            📋 Copiar
                        </button>
                    </div>
                    <div class="credential-field">
                        <span class="field-label">Pass:</span>
                        <span class="field-value" data-value="12">12</span>
                        <button class="btn-copy" onclick="copyToClipboard(\'12\')">
                            📋 Copiar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    var button = event.target;
    var originalText = button.innerHTML;
    button.innerHTML = "OK Copiado";
    button.style.background = "linear-gradient(45deg, #28a745, #20c997)";
    
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(function() {
            showNotification("Copiado: " + text, "success");
        }, function(err) {
            console.error("Error al copiar: ", err);
            fallbackCopyTextToClipboard(text);
        });
    } else {
        fallbackCopyTextToClipboard(text);
    }
    
    setTimeout(function() {
        button.innerHTML = originalText;
        button.style.background = "linear-gradient(45deg, #667eea, #764ba2)";
    }, 2000);
}

function fallbackCopyTextToClipboard(text) {
    var textArea = document.createElement("textarea");
    textArea.value = text;
    textArea.style.top = "0";
    textArea.style.left = "0";
    textArea.style.position = "fixed";
    textArea.style.opacity = "0";
    
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    
    try {
        var successful = document.execCommand("copy");
        if (successful) {
            showNotification("Copiado: " + text, "success");
        } else {
            showNotification("No se pudo copiar", "error");
        }
    } catch (err) {
        console.error("Error al copiar", err);
        showNotification("Error al copiar", "error");
    }
    
    document.body.removeChild(textArea);
}

function showNotification(message, type) {
    var notificationContainer = document.getElementById("notification-container");
    if (!notificationContainer) {
        notificationContainer = document.createElement("div");
        notificationContainer.id = "notification-container";
        notificationContainer.style.position = "fixed";
        notificationContainer.style.top = "20px";
        notificationContainer.style.right = "20px";
        notificationContainer.style.zIndex = "10000";
        document.body.appendChild(notificationContainer);
    }
    
    var notification = document.createElement("div");
    notification.className = "notification notification-" + type;
    notification.innerHTML = "<div style=\"padding: 15px; background: white; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); margin: 10px 0;\">" + message + "</div>";
    
    notificationContainer.appendChild(notification);
    
    setTimeout(function() {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 3000);
}

document.addEventListener("DOMContentLoaded", function() {
    var ciInput = document.getElementById("ci");
    var passwordInput = document.getElementById("password");
    
    document.querySelectorAll(".field-value").forEach(function(element) {
        element.addEventListener("click", function() {
            var value = this.getAttribute("data-value");
            var fieldLabel = this.parentElement.querySelector(".field-label").textContent;
            
            if (fieldLabel.includes("CI:")) {
                ciInput.value = value;
                ciInput.focus();
                showNotification("CI agregado: " + value, "info");
            } else if (fieldLabel.includes("Pass:")) {
                passwordInput.value = value;
                passwordInput.focus();
                showNotification("Contraseña agregada: " + value, "info");
            }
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
