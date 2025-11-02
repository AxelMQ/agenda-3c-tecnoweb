<?php
/**
 * Sistema de Autenticación
 * Agenda Personal 3C
 * Desarrollado por: Axel Mamani
 */

require_once __DIR__ . '/../config/database.php';

// Función para autenticar usuario
function autenticarUsuario($ci, $password) {
    try {
        $pdo = conectarDB();
        
        $stmt = $pdo->prepare("
            SELECT p.*, g.grup_cod, g.grup_name 
            FROM persona p 
            JOIN permiso pr ON p.per_cod = pr.per_cod 
            JOIN grupo g ON pr.grup_cod = g.grup_cod 
            WHERE p.per_cod = ? AND pr.perm_pass = ? AND pr.perm_est = true
        ");
        
        $stmt->execute([$ci, $password]);
        $usuario = $stmt->fetch();
        
        if ($usuario) {
            // Iniciar sesión
            if (session_status() == PHP_SESSION_NONE) {
                session_start();
            }
            
            $_SESSION['nivel'] = $usuario['grup_cod'];
            $_SESSION['ci'] = trim($usuario['per_cod']);
            $_SESSION['usuario'] = trim($usuario['per_nom']) . ' ' . trim($usuario['per_appm']);
            $_SESSION['grupo'] = $usuario['grup_name'];
            
            return true;
        }
        
        return false;
    } catch(PDOException $e) {
        error_log("Error de autenticación: " . $e->getMessage());
        return false;
    }
}

// Función para cerrar sesión
function cerrarSesion() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    session_unset();
    session_destroy();
}

// Función para verificar si es propietario
function esPropietario() {
    $usuario = obtenerUsuarioActual();
    return $usuario['nivel'] == 2;
}

// Función para verificar si es amigo
function esAmigo() {
    $usuario = obtenerUsuarioActual();
    return $usuario['nivel'] == 1;
}

// Función para obtener todos los usuarios
function obtenerUsuarios() {
    try {
        $pdo = conectarDB();
        $stmt = $pdo->query("SELECT * FROM persona ORDER BY per_nom, per_appm");
        return $stmt->fetchAll();
    } catch(PDOException $e) {
        error_log("Error al obtener usuarios: " . $e->getMessage());
        return [];
    }
}

// Función para agregar nuevo usuario
function agregarUsuario($datos) {
    try {
        $pdo = conectarDB();
        $pdo->beginTransaction();
        
        // Insertar persona
        $stmt = $pdo->prepare("
            INSERT INTO persona (per_cod, per_nom, per_appm, per_prof, per_telf, per_cel, per_email, per_dir, per_fnac, per_lnac, per_est) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, true)
        ");
        
        $stmt->execute([
            $datos['ci'],
            $datos['nombre'],
            $datos['apellido'],
            $datos['profesion'],
            $datos['telefono'],
            $datos['celular'],
            $datos['email'],
            $datos['direccion'],
            $datos['fecha_nac'],
            $datos['lugar_nac']
        ]);
        
        // Insertar permiso (por defecto como amigo)
        $stmt = $pdo->prepare("
            INSERT INTO permiso (per_cod, grup_cod, perm_pass, perm_fini, perm_ffin, perm_est) 
            VALUES (?, 1, ?, ?, ?, true)
        ");
        
        $fecha_inicio = date("Y-m-d");
        $fecha_fin = date("Y-m-d", strtotime("+365 days"));
        
        $stmt->execute([
            $datos['ci'],
            $datos['password'],
            $fecha_inicio,
            $fecha_fin
        ]);
        
        $pdo->commit();
        return true;
        
    } catch(PDOException $e) {
        $pdo->rollback();
        error_log("Error al agregar usuario: " . $e->getMessage());
        return false;
    }
}

// Función para obtener un amigo por CI
function obtenerAmigo($per_cod) {
    try {
        $pdo = conectarDB();
        $stmt = $pdo->prepare("SELECT * FROM persona WHERE per_cod = ?");
        $stmt->execute([$per_cod]);
        return $stmt->fetch();
    } catch(PDOException $e) {
        error_log("Error al obtener amigo: " . $e->getMessage());
        return false;
    }
}

// Función para listar amigos (personas con grupo 1 - Amigos)
function listarAmigos() {
    try {
        $pdo = conectarDB();
        $stmt = $pdo->prepare("
            SELECT p.* 
            FROM persona p
            JOIN permiso pr ON p.per_cod = pr.per_cod
            WHERE pr.grup_cod = 1 AND p.per_est = true
            ORDER BY p.per_nom, p.per_appm
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch(PDOException $e) {
        error_log("Error al listar amigos: " . $e->getMessage());
        return [];
    }
}

// Función para actualizar datos de un amigo
function actualizarAmigo($per_cod, $datos) {
    try {
        $pdo = conectarDB();
        $pdo->beginTransaction();
        
        // Preparar campos a actualizar
        $campos = [];
        $valores = [];
        
        if (isset($datos['nombre'])) {
            $campos[] = "per_nom = ?";
            $valores[] = $datos['nombre'];
        }
        if (isset($datos['telefono'])) {
            $campos[] = "per_telf = ?";
            $valores[] = $datos['telefono'];
        }
        if (isset($datos['celular'])) {
            $campos[] = "per_cel = ?";
            $valores[] = $datos['celular'];
        }
        if (isset($datos['email'])) {
            $campos[] = "per_email = ?";
            $valores[] = $datos['email'];
        }
        if (isset($datos['foto'])) {
            $campos[] = "per_foto = ?";
            $valores[] = $datos['foto'];
        }
        
        if (empty($campos)) {
            return false;
        }
        
        $valores[] = $per_cod;
        
        $sql = "UPDATE persona SET " . implode(", ", $campos) . " WHERE per_cod = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($valores);
        
        $pdo->commit();
        return true;
        
    } catch(PDOException $e) {
        $pdo->rollback();
        error_log("Error al actualizar amigo: " . $e->getMessage());
        return false;
    }
}
?>
