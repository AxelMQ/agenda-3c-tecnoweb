<?php
/**
 * Verificación del Servidor del Docente
 * Agenda Personal 3C
 * Desarrollado por: Axel Mamani
 */

require_once 'config/database.php';
require_once 'config/servidor_docente.php';

echo "<h1>🔍 Verificación del Servidor</h1>";

echo "<h2>Información del Servidor:</h2>";
echo "<p><strong>HTTP_HOST:</strong> " . ($_SERVER['HTTP_HOST'] ?? 'No definido') . "</p>";
echo "<p><strong>SERVER_NAME:</strong> " . ($_SERVER['SERVER_NAME'] ?? 'No definido') . "</p>";
echo "<p><strong>DOCUMENT_ROOT:</strong> " . ($_SERVER['DOCUMENT_ROOT'] ?? 'No definido') . "</p>";

echo "<h2>Detección de Entorno:</h2>";
echo "<p><strong>¿Es servidor local?</strong> " . (strpos($_SERVER['HTTP_HOST'] ?? '', 'localhost') !== false ? '✅ SÍ' : '❌ NO') . "</p>";
echo "<p><strong>¿Es servidor del docente?</strong> " . (esServidorDocente() ? '✅ SÍ' : '❌ NO') . "</p>";

echo "<h2>Configuración de Base de Datos:</h2>";
try {
    $pdo = conectarDB();
    echo "<p style='color: green;'>✅ Conexión a la base de datos exitosa</p>";
    
    // Verificar tablas
    $stmt = $pdo->query("SHOW TABLES");
    $tablas = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "<p><strong>Tablas encontradas:</strong> " . implode(', ', $tablas) . "</p>";
    
    // Verificar datos
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM persona");
    $total = $stmt->fetch()['total'];
    echo "<p><strong>Total de personas:</strong> $total</p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error de conexión: " . $e->getMessage() . "</p>";
}

echo "<h2>Archivos y Permisos:</h2>";
echo "<p><strong>Directorio actual:</strong> " . getcwd() . "</p>";
echo "<p><strong>¿Existe assets/css/style.css?</strong> " . (file_exists('assets/css/style.css') ? '✅ SÍ' : '❌ NO') . "</p>";
echo "<p><strong>¿Existe templates/layout.html?</strong> " . (file_exists('templates/layout.html') ? '✅ SÍ' : '❌ NO') . "</p>";

echo "<h2>PHP Info:</h2>";
echo "<p><strong>Versión PHP:</strong> " . phpversion() . "</p>";
echo "<p><strong>PDO disponible:</strong> " . (extension_loaded('pdo') ? '✅ SÍ' : '❌ NO') . "</p>";
echo "<p><strong>MySQL disponible:</strong> " . (extension_loaded('pdo_mysql') ? '✅ SÍ' : '❌ NO') . "</p>";

echo "<h2>Instrucciones para el Servidor del Docente:</h2>";
echo "<ol>";
echo "<li>1. Subir todos los archivos al directorio correcto</li>";
echo "<li>2. Crear la base de datos 'db_agenda3c' en el servidor</li>";
echo "<li>3. Ejecutar el script 'database/crear_base_datos.php'</li>";
echo "<li>4. Verificar que los permisos de archivos sean correctos</li>";
echo "<li>5. Probar la aplicación con las credenciales de prueba</li>";
echo "</ol>";
?>
