<?php
/**
 * Probar Base de Datos
 * Agenda Personal 3C
 * Desarrollado por: Axel Mamani
 */

echo "<h1>🗄️ Probando Base de Datos</h1><hr>";

try {
    // Configuración directa para la prueba
    $pdo = new PDO("mysql:host=localhost;dbname=db_agenda3c;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>1. Conectando a la base de datos...</h2>";
    echo "✅ Conexión exitosa<br><br>";
    
    echo "<h2>2. Verificando tablas...</h2>";
    $tablas = ['persona', 'grupo', 'permiso'];
    foreach ($tablas as $tabla) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$tabla'");
        if ($stmt->rowCount() > 0) {
            echo "✅ Tabla '$tabla' existe<br>";
        } else {
            echo "❌ Tabla '$tabla' NO existe<br>";
        }
    }
    echo "<br>";
    
    echo "<h2>3. Verificando datos...</h2>";
    
    // Contar personas
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM persona");
    $count_personas = $stmt->fetch()['total'];
    echo "👥 Personas en BD: $count_personas<br>";
    
    // Contar grupos
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM grupo");
    $count_grupos = $stmt->fetch()['total'];
    echo "👥 Grupos en BD: $count_grupos<br>";
    
    // Contar permisos
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM permiso");
    $count_permisos = $stmt->fetch()['total'];
    echo "🔐 Permisos en BD: $count_permisos<br><br>";
    
    echo "<h2>4. Listando usuarios...</h2>";
    $stmt = $pdo->query("SELECT p.per_cod, p.per_nom, p.per_appm, g.grup_name FROM persona p JOIN permiso pr ON p.per_cod = pr.per_cod JOIN grupo g ON pr.grup_cod = g.grup_cod");
    $usuarios = $stmt->fetchAll();
    
    if (!empty($usuarios)) {
        echo "<table style='width: 100%; border-collapse: collapse; margin: 20px 0;'>";
        echo "<tr style='background: #f0f0f0;'>";
        echo "<th style='padding: 10px; border: 1px solid #ddd;'>CI</th>";
        echo "<th style='padding: 10px; border: 1px solid #ddd;'>Nombre</th>";
        echo "<th style='padding: 10px; border: 1px solid #ddd;'>Tipo</th>";
        echo "</tr>";
        
        foreach ($usuarios as $usuario) {
            echo "<tr>";
            echo "<td style='padding: 10px; border: 1px solid #ddd;'>" . $usuario['per_cod'] . "</td>";
            echo "<td style='padding: 10px; border: 1px solid #ddd;'>" . $usuario['per_nom'] . " " . $usuario['per_appm'] . "</td>";
            echo "<td style='padding: 10px; border: 1px solid #ddd;'>" . $usuario['grup_name'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "❌ No hay usuarios en la base de datos<br>";
    }
    
    echo "<br><h2>5. Probando autenticación...</h2>";
    
    // Probar login con usuario existente
    $stmt = $pdo->prepare("SELECT p.*, g.grup_cod, g.grup_name FROM persona p JOIN permiso pr ON p.per_cod = pr.per_cod JOIN grupo g ON pr.grup_cod = g.grup_cod WHERE p.per_cod = ? AND pr.perm_pass = ?");
    $stmt->execute(['3924689', '654321']);
    $usuario = $stmt->fetch();
    
    if ($usuario) {
        echo "✅ Login del propietario funciona<br>";
        echo "👑 Usuario: " . $usuario['per_nom'] . " " . $usuario['per_appm'] . " (" . $usuario['grup_name'] . ")<br>";
    } else {
        echo "❌ Login del propietario NO funciona<br>";
    }
    
    echo "<hr><h2>🎉 ¡Base de datos funcionando correctamente!</h2>";
    echo "<p><strong>Próximo paso:</strong> <a href='http://localhost/agenda3c' target='_blank'>Probar la aplicación</a></p>";
    
} catch(Exception $e) {
    echo "<h2>❌ Error:</h2>";
    echo "<p style='color: red;'>" . $e->getMessage() . "</p>";
    echo "<p><strong>Solución:</strong> Ejecutar <code>crear_base_datos.php</code> primero</p>";
}
?>
