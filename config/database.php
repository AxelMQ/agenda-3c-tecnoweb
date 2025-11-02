<?php
/**
 * Configuración de Base de Datos
 * Agenda Personal 3C
 * Desarrollado por: Axel Mamani
 */

// Detectar si estamos en servidor local o remoto
$es_local = (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false || 
             strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false);

if ($es_local) {
    // Configuración para XAMPP local
    $db_config = [
        'driver' => 'mysql',
        'host' => 'localhost',
        'username' => 'root',
        'password' => '',
        'database' => 'db_agenda3c',
        'charset' => 'utf8'
    ];
} else {
    // Configuración para servidor remoto (del docente)
    $db_config = [
        'driver' => 'mysql',
        'host' => 'localhost', // o la IP del servidor
        'username' => 'tu_usuario_servidor',
        'password' => 'tu_password_servidor',
        'database' => 'db_agenda3c',
        'charset' => 'utf8'
    ];
}

// Función para conectar a la base de datos
function conectarDB() {
    global $db_config;
    
    try {
        $dsn = "mysql:host={$db_config['host']};dbname={$db_config['database']};charset={$db_config['charset']}";
        $pdo = new PDO($dsn, $db_config['username'], $db_config['password']);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch(PDOException $e) {
        die("Error de conexión: " . $e->getMessage());
    }
}

// Función para verificar conexión
function verificarConexion() {
    try {
        $pdo = conectarDB();
        return true;
    } catch(Exception $e) {
        return false;
    }
}
?>
