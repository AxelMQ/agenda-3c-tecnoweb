<?php
/**
 * Configuración de Rutas
 * Agenda Personal 3C
 * Desarrollado por: Axel Mamani
 */

// Detectar automáticamente la ruta base
function obtenerRutaBase() {
    // Si no hay HTTP_HOST (ejecutando desde línea de comandos), usar localhost
    if (!isset($_SERVER['HTTP_HOST'])) {
        return 'http://localhost/agenda3c';
    }
    
    $protocolo = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $script = $_SERVER['SCRIPT_NAME'];
    
    // Obtener el directorio base
    $directorio = dirname($script);
    
    // Si estamos en la raíz, no agregar directorio
    if ($directorio === '/' || $directorio === '\\') {
        return $protocolo . '://' . $host;
    }
    
    return $protocolo . '://' . $host . $directorio;
}

// Configuración global de rutas
$GLOBALS['base_url'] = obtenerRutaBase();
$GLOBALS['base_path'] = dirname($_SERVER['SCRIPT_NAME']);

// Función para generar URLs
function url($ruta = '') {
    global $base_url;
    return rtrim($base_url, '/') . '/' . ltrim($ruta, '/');
}

// Función para generar rutas absolutas desde la raíz del proyecto
function path($ruta = '') {
    // Detectar automáticamente el directorio base del proyecto
    if (!isset($_SERVER['SCRIPT_NAME'])) {
        // Si no hay SCRIPT_NAME (CLI), usar valor por defecto
        return '/agenda3c/' . ltrim($ruta, '/');
    }
    
    $script_path = $_SERVER['SCRIPT_NAME'];
    $script_dir = dirname($script_path);
    
    // Normalizar separadores
    $script_dir = str_replace('\\', '/', $script_dir);
    
    // Eliminar barras al inicio y final
    $script_dir = trim($script_dir, '/');
    
    if (empty($script_dir) || $script_dir === '.') {
        // Si estamos en la raíz del servidor
        return '/' . ltrim($ruta, '/');
    }
    
    // Dividir en partes
    $partes = explode('/', $script_dir);
    
    // Buscar 'agenda3c' en el path
    $idx = array_search('agenda3c', $partes);
    
    if ($idx !== false) {
        // Construir path desde la raíz hasta agenda3c
        $base_path = '/' . implode('/', array_slice($partes, 0, $idx + 1));
    } else {
        // Si no se encuentra 'agenda3c', usar todo el directorio del script
        $base_path = '/' . $script_dir;
    }
    
    // Asegurar que termine con /
    $base_path = rtrim($base_path, '/') . '/';
    
    return $base_path . ltrim($ruta, '/');
}

// Función para obtener la URL base del proyecto (sin subdirectorios)
function obtenerUrlBaseProyecto() {
    if (!isset($_SERVER['HTTP_HOST'])) {
        return 'http://localhost/agenda3c';
    }
    
    $protocolo = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    
    // Obtener el directorio del script actual
    $script_path = $_SERVER['SCRIPT_NAME'];
    $script_dir = dirname($script_path);
    
    // Normalizar separadores de directorio
    $script_dir = str_replace('\\', '/', $script_dir);
    $script_dir = trim($script_dir, '/');
    
    // Dividir el path en partes
    $partes = explode('/', $script_dir);
    
    // Si hay partes y la primera es 'agenda3c', usarla
    // Si no, buscar donde esté 'agenda3c' en el path
    $base_dir = '/agenda3c';
    
    if (!empty($partes)) {
        // Si la primera parte es 'agenda3c', usarla
        if ($partes[0] === 'agenda3c') {
            $base_dir = '/agenda3c';
        } else {
            // Buscar 'agenda3c' en cualquier parte del path
            $idx = array_search('agenda3c', $partes);
            if ($idx !== false) {
                $base_dir = '/' . implode('/', array_slice($partes, 0, $idx + 1));
            }
        }
    }
    
    return $protocolo . '://' . $host . $base_dir;
}

// Función para obtener URL de una foto
function urlFoto($nombre_foto = '') {
    if (empty($nombre_foto)) {
        return '';
    }
    return obtenerUrlBaseProyecto() . '/uploads/fotos/' . $nombre_foto;
}

// Función para incluir archivos con rutas correctas
function include_path($archivo) {
    $ruta = __DIR__ . '/../' . ltrim($archivo, '/');
    if (file_exists($ruta)) {
        return include $ruta;
    }
    return false;
}
?>
