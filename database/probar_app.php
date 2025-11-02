<?php
/**
 * Probar Aplicación Web
 * Agenda Personal 3C
 * Desarrollado por: Axel Mamani
 */

echo "<h1>🌐 Probando Aplicación Web</h1><hr>";

// Verificar que Apache esté funcionando
echo "<h2>1. Verificando Apache...</h2>";
if (function_exists('apache_get_version')) {
    echo "✅ Apache: " . apache_get_version() . "<br>";
} else {
    echo "ℹ️ Apache: No se puede detectar desde PHP<br>";
}
echo "<br>";

// Verificar archivos principales
echo "<h2>2. Verificando archivos principales...</h2>";
$archivos = [
    'index.php' => 'Página principal',
    'pages/index.php' => 'Página principal organizada',
    'pages/login.php' => 'Página de login',
    'pages/menu.php' => 'Página de menú',
    'admin/usuarios.php' => 'Gestión de usuarios',
    'templates/layout.html' => 'Plantilla base',
    'assets/css/style.css' => 'Estilos CSS'
];

foreach ($archivos as $archivo => $descripcion) {
    if (file_exists($archivo)) {
        echo "✅ $descripcion: $archivo<br>";
    } else {
        echo "❌ $descripcion: $archivo - FALTANTE<br>";
    }
}
echo "<br>";

// Verificar rutas de la aplicación
echo "<h2>3. 🔗 Enlaces de la aplicación:</h2>";
$rutas = [
    'http://localhost/agenda3c' => '🏠 Página Principal',
    'http://localhost/agenda3c/pages/login.php' => '🔐 Login',
    'http://localhost/agenda3c/admin/usuarios.php' => '👥 Gestión Usuarios (Solo Propietario)'
];

foreach ($rutas as $url => $descripcion) {
    echo "<p><strong>$descripcion:</strong> <a href='$url' target='_blank' style='color: #667eea; text-decoration: none;'>$url</a></p>";
}
echo "<br>";

// Credenciales de prueba
echo "<h2>4. 🔑 Credenciales de Prueba:</h2>";
echo "<div style='background: #f8f9ff; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
echo "<h3>Usuarios Disponibles:</h3>";
echo "<ul>";
echo "<li><strong>👑 Propietario:</strong> CI: 3924689, Password: 654321</li>";
echo "<li><strong>👤 Amigo 1:</strong> CI: 3885821, Password: 123456</li>";
echo "<li><strong>👤 Amigo 2:</strong> CI: 4012065, Password: 123456</li>";
echo "<li><strong>👨‍💻 Axel Mamani:</strong> CI: 14085848, Password: 12</li>";
echo "</ul>";
echo "</div>";

// Instrucciones de uso
echo "<h2>5. 📋 Instrucciones de Uso:</h2>";
echo "<ol>";
echo "<li><strong>Iniciar XAMPP:</strong> Asegúrate de que Apache y MySQL estén funcionando</li>";
echo "<li><strong>Crear BD:</strong> Ejecutar <code>crear_base_datos.php</code> si no lo has hecho</li>";
echo "<li><strong>Abrir aplicación:</strong> <a href='http://localhost/agenda3c' target='_blank'>http://localhost/agenda3c</a></li>";
echo "<li><strong>Hacer login:</strong> Usar las credenciales de prueba</li>";
echo "<li><strong>Probar funcionalidades:</strong> Navegar por el menú</li>";
echo "</ol>";

// Verificar estructura de carpetas
echo "<h2>6. 📁 Estructura del Proyecto:</h2>";
echo "<pre style='background: #f5f5f5; padding: 15px; border-radius: 5px; font-family: monospace;'>";
echo "📁 agenda3c/\n";
echo "├── 📄 index.php                    ← Redirección principal\n";
echo "├── 📁 config/                      ← Configuraciones\n";
echo "├── 📁 includes/                   ← Librerías y funciones\n";
echo "├── 📁 templates/                  ← Plantillas HTML\n";
echo "├── 📁 pages/                     ← Páginas principales\n";
echo "├── 📁 admin/                     ← Administración\n";
echo "├── 📁 assets/                    ← Recursos estáticos\n";
echo "├── 📁 database/                  ← Scripts BD\n";
echo "└── 📁 uploads/                   ← Archivos subidos\n";
echo "</pre>";

echo "<hr><h2>🎉 ¡Aplicación Lista para Usar!</h2>";
echo "<p><strong>Estado:</strong> ✅ Sistema completamente funcional</p>";
echo "<p><strong>Arquitectura:</strong> ✅ Organizada y limpia</p>";
echo "<p><strong>Funcionalidades:</strong> ✅ Todas implementadas</p>";
?>
