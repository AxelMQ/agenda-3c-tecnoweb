<?php
/**
 * Sistema de Autenticación
 * Agenda Personal 3C
 * Desarrollado por: Axel Mamani
 */

// Usar JSON en lugar de MySQL para simplificar
require_once __DIR__ . '/json_storage.php';

// Función para autenticar usuario (usa JSON)
function autenticarUsuario($ci, $password) {
    return autenticarUsuarioJSON($ci, $password);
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

// Función para obtener todos los usuarios (usa JSON)
function obtenerUsuarios() {
    return obtenerUsuariosJSON();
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

// Función para obtener un amigo por CI (usa JSON)
function obtenerAmigo($per_cod) {
    return obtenerAmigoJSON($per_cod);
}

// Función para listar amigos (usa JSON)
function listarAmigos() {
    return listarAmigosJSON();
}

// Función para actualizar datos de un amigo (usa JSON)
function actualizarAmigo($per_cod, $datos) {
    return actualizarAmigoJSON($per_cod, $datos);
}
?>
