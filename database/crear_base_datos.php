<?php
include('../config/database.php');

echo "<h1>🗄️ Creando Base de Datos - Agenda 3C</h1><hr>";

try {
    // Conectar sin especificar base de datos para crearla
    $pdo = new PDO("mysql:host=localhost;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>1. Creando base de datos...</h2>";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS db_agenda3c");
    echo "✅ Base de datos 'db_agenda3c' creada/verificada<br>";
    
    // Conectar a la base de datos específica
    $pdo = new PDO("mysql:host=localhost;dbname=db_agenda3c;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>2. Creando tabla persona...</h2>";
    $sql_persona = "
    CREATE TABLE IF NOT EXISTS persona (
        per_cod char(14) PRIMARY KEY,
        per_nom char(150) NOT NULL,
        per_appm char(150) NOT NULL,
        per_prof char(100) NOT NULL,
        per_telf char(17) NOT NULL,
        per_cel char(17) NOT NULL,
        per_email char(50) UNIQUE NOT NULL,
        per_dir char(150) NOT NULL,
        per_fnac date NOT NULL,
        per_lnac char(150) NOT NULL,
        per_foto char(255) DEFAULT NULL,
        per_est boolean NOT NULL DEFAULT true,
        per_create timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        per_update timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql_persona);
    echo "✅ Tabla 'persona' creada/verificada<br>";
    
    echo "<h2>3. Creando tabla grupo...</h2>";
    $sql_grupo = "
    CREATE TABLE IF NOT EXISTS grupo (
        grup_cod int PRIMARY KEY,
        grup_name char(50) UNIQUE NOT NULL,
        grup_descrip char(150) NOT NULL,
        grup_est boolean NOT NULL DEFAULT true,
        grup_create timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        grup_update timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql_grupo);
    echo "✅ Tabla 'grupo' creada/verificada<br>";
    
    echo "<h2>4. Creando tabla permiso...</h2>";
    $sql_permiso = "
    CREATE TABLE IF NOT EXISTS permiso (
        per_cod char(14) NOT NULL,
        grup_cod int NOT NULL,
        perm_pass char(14) NOT NULL,
        perm_fini date NOT NULL,
        perm_ffin date NOT NULL,
        perm_est boolean NOT NULL DEFAULT true,
        perm_create timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        perm_update timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY(per_cod) REFERENCES persona(per_cod),
        FOREIGN KEY(grup_cod) REFERENCES grupo(grup_cod),
        PRIMARY KEY(per_cod, grup_cod)
    )";
    $pdo->exec($sql_permiso);
    echo "✅ Tabla 'permiso' creada/verificada<br>";
    
    echo "<h2>5. Insertando datos de prueba...</h2>";
    
    // Verificar si ya existen datos
    $stmt = $pdo->query("SELECT COUNT(*) FROM persona");
    $count = $stmt->fetchColumn();
    
    if ($count == 0) {
        // Insertar grupos
        $pdo->exec("INSERT INTO grupo VALUES (1,'Amigos','Actividades de Amigos', true, now(),now())");
        $pdo->exec("INSERT INTO grupo VALUES (2,'Propietario','Actividades del Propietario', true, now(),now())");
        echo "✅ Grupos insertados<br>";
        
        // Insertar personas
        $pdo->exec("INSERT INTO persona VALUES ('3885821','Erick','Ureña Inarra','Estudiante','3885821','770-09255','ericksaurio@yahoo.com','Santos Dumont 5to anillo','1975-01-25','Santa Cruz',NULL,true,now(),now())");
        $pdo->exec("INSERT INTO persona VALUES ('4012065', 'Jose Manuel','Colque Paulasanz','Estudiante', '33522210', '710-99465','josemanuel@gmail.com', 'Av. 1ro de Mayo #1520', '1975-05-14','Santa Cruz',NULL,true,now(),now())");
        $pdo->exec("INSERT INTO persona VALUES ('3924689', 'Evans', 'Balcazar Veizaga', 'Estudiante', '33522310', '710-76685', 'evansbv@gmail.com','Av. Humberto S. R. #220', '1975-08-29','Puerto Suarez',NULL,true,now(),now())");
        echo "✅ Personas insertadas<br>";
        
        // Insertar permisos
        $pdo->exec("INSERT INTO permiso VALUES ('3924689',2,'654321','2021-01-01','2021-12-31', true, now(),now())");
        $pdo->exec("INSERT INTO permiso VALUES ('3885821',1,'123456','2021-01-01','2021-12-31', true, now(),now())");
        $pdo->exec("INSERT INTO permiso VALUES ('4012065',1,'123456','2021-01-01','2021-12-31', true, now(),now())");
        echo "✅ Permisos insertados<br>";
    } else {
        echo "ℹ️ Los datos ya existen, no se insertaron duplicados<br>";
    }
    
    echo "<h2>6. Creando directorio de fotos...</h2>";
    if (!file_exists("fotos")) {
        mkdir("fotos", 0777, true);
        echo "✅ Directorio 'fotos' creado<br>";
    } else {
        echo "ℹ️ Directorio 'fotos' ya existe<br>";
    }
    
    echo "<hr><h2>🎉 ¡Base de datos configurada correctamente!</h2>";
    echo "<p><strong>Credenciales de prueba:</strong></p>";
    echo "<ul>";
    echo "<li><strong>Propietario:</strong> CI: 3924689, Password: 654321</li>";
    echo "<li><strong>Amigo 1:</strong> CI: 3885821, Password: 123456</li>";
    echo "<li><strong>Amigo 2:</strong> CI: 4012065, Password: 123456</li>";
    echo "</ul>";
    
} catch(PDOException $e) {
    echo "<h2>❌ Error:</h2>";
    echo "<p style='color: red;'>" . $e->getMessage() . "</p>";
}
?>
