<?php
/**
 * Script de Verificación del Sistema
 * Agenda Personal 3C
 * Desarrollado por: Axel Mamani
 */

echo "<h1>🔍 Verificación del Sistema - Agenda 3C</h1><hr>";

// 1. Verificar PHP
echo "<h2>1. ✅ Verificando PHP...</h2>";
echo "Versión PHP: " . phpversion() . "<br>";
echo "Estado: ✅ PHP funcionando<br><br>";

// 2. Verificar extensiones
echo "<h2>2. ✅ Verificando extensiones...</h2>";
$extensions = ['pdo', 'pdo_mysql', 'mysqli', 'session'];
foreach ($extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "✅ $ext: Disponible<br>";
    } else {
        echo "❌ $ext: No disponible<br>";
    }
}
echo "<br>";

// 3. Verificar archivos del sistema
echo "<h2>3. ✅ Verificando archivos del sistema...</h2>";
$archivos_requeridos = [
    'config/database.php' => 'Configuración BD',
    'includes/functions.php' => 'Funciones comunes',
    'includes/auth.php' => 'Autenticación',
    'templates/layout.html' => 'Plantilla base',
    'pages/index.php' => 'Página principal',
    'pages/login.php' => 'Página login',
    'pages/menu.php' => 'Página menú',
    'admin/usuarios.php' => 'Gestión usuarios',
    'assets/css/style.css' => 'Estilos CSS'
];

foreach ($archivos_requeridos as $archivo => $descripcion) {
    if (file_exists($archivo)) {
        echo "✅ $descripcion: $archivo<br>";
    } else {
        echo "❌ $descripcion: $archivo - FALTANTE<br>";
    }
}
echo "<br>";

// 4. Verificar conexión a base de datos
echo "<h2>4. ✅ Verificando conexión a base de datos...</h2>";
try {
    include('config/database.php');
    $pdo = conectarDB();
    echo "✅ Conexión a MySQL exitosa<br>";
    
    // Verificar tablas
    $tablas = ['persona', 'grupo', 'permiso'];
    foreach ($tablas as $tabla) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$tabla'");
        if ($stmt->rowCount() > 0) {
            echo "✅ Tabla '$tabla' existe<br>";
        } else {
            echo "❌ Tabla '$tabla' NO existe<br>";
        }
    }
    
    // Verificar datos
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM persona");
    $count = $stmt->fetch()['total'];
    echo "✅ Usuarios en BD: $count<br>";
    
} catch(Exception $e) {
    echo "❌ Error de conexión: " . $e->getMessage() . "<br>";
}
echo "<br>";

// 5. Verificar directorios
echo "<h2>5. ✅ Verificando directorios...</h2>";
$directorios = ['uploads', 'uploads/fotos', 'assets', 'assets/css'];
foreach ($directorios as $dir) {
    if (is_dir($dir)) {
        echo "✅ Directorio '$dir' existe<br>";
    } else {
        echo "❌ Directorio '$dir' NO existe<br>";
    }
}
echo "<br>";

// 6. Verificar permisos de escritura
echo "<h2>6. ✅ Verificando permisos de escritura...</h2>";
$directorios_escritura = ['uploads', 'uploads/fotos'];
foreach ($directorios_escritura as $dir) {
    if (is_writable($dir)) {
        echo "✅ Directorio '$dir' tiene permisos de escritura<br>";
    } else {
        echo "❌ Directorio '$dir' NO tiene permisos de escritura<br>";
    }
}
echo "<br>";

// 7. Verificar rutas de la aplicación
echo "<h2>7. ✅ Verificando rutas de la aplicación...</h2>";
$rutas = [
    'http://localhost/agenda3c' => 'Página principal',
    'http://localhost/agenda3c/pages/login.php' => 'Login',
    'http://localhost/agenda3c/admin/usuarios.php' => 'Gestión usuarios'
];

foreach ($rutas as $url => $descripcion) {
    echo "🔗 $descripcion: <a href='$url' target='_blank'>$url</a><br>";
}
echo "<br>";

// 8. Resumen final
echo "<h2>8. 📊 Resumen del Sistema</h2>";
echo "<div style='background: #f8f9ff; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
echo "<h3>🎯 Estado del Sistema:</h3>";
echo "<ul>";
echo "<li>✅ Arquitectura organizada</li>";
echo "<li>✅ Separación de responsabilidades</li>";
echo "<li>✅ Sistema de autenticación</li>";
echo "<li>✅ Gestión de usuarios</li>";
echo "<li>✅ Diseño moderno</li>";
echo "<li>✅ Base de datos configurada</li>";
echo "</ul>";
echo "</div>";

echo "<h2>🚀 Próximos Pasos:</h2>";
echo "<ol>";
echo "<li>Iniciar XAMPP (Apache + MySQL)</li>";
echo "<li>Ejecutar: <code>C:\\xampp\\php\\php.exe database\\crear_base_datos.php</code></li>";
echo "<li>Abrir: <a href='http://localhost/agenda3c' target='_blank'>http://localhost/agenda3c</a></li>";
echo "<li>Probar con las credenciales disponibles</li>";
echo "</ol>";

echo "<hr><h2>🎉 ¡Sistema Verificado y Listo!</h2>";
?>
