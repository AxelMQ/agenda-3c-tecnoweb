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

// Función para agregar nuevo usuario (usa JSON)
function agregarUsuario($datos) {
    return agregarUsuarioJSON($datos);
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
