<?php
/**
 * Funciones Comunes
 * Agenda Personal 3C
 * Desarrollado por: Axel Mamani
 */

// Función para renderizar plantillas
function renderTemplate($template, $data = []) {
    $content = file_get_contents($template);
    
    foreach ($data as $key => $value) {
        $content = str_replace('{$' . $key . '}', $value, $content);
    }
    
    return $content;
}

// Función para generar menú HTML
function generarMenu($menu_items, $path) {
    $menu_html = '';
    foreach ($menu_items as $item) {
        $menu_html .= '<a href="' . $item['url'] . '">' . $item['name'] . '</a> ';
    }
    return $menu_html;
}

// Función para validar sesión
function validarSesion() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    if (!isset($_SESSION['nivel']) || !isset($_SESSION['ci'])) {
        header("Location: /pages/login.php");
        exit();
    }
}

// Función para obtener datos del usuario actual
function obtenerUsuarioActual() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    return [
        'ci' => $_SESSION['ci'] ?? '',
        'nombre' => $_SESSION['usuario'] ?? '',
        'nivel' => $_SESSION['nivel'] ?? 0
    ];
}

// Función para verificar permisos
function tienePermiso($nivel_requerido) {
    $usuario = obtenerUsuarioActual();
    return $usuario['nivel'] >= $nivel_requerido;
}

// Función para subir archivos
function subirArchivo($archivo, $directorio = null) {
    if (!isset($archivo) || $archivo['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    // Si no se proporciona directorio, usar el por defecto relativo al proyecto
    if ($directorio === null) {
        $directorio = __DIR__ . '/../uploads/fotos/';
    }
    
    // Normalizar la ruta del directorio
    $directorio = rtrim($directorio, '/\\') . DIRECTORY_SEPARATOR;
    
    // Crear directorio si no existe
    if (!file_exists($directorio)) {
        if (!mkdir($directorio, 0777, true)) {
            error_log("Error al crear directorio: " . $directorio);
            return false;
        }
    }
    
    // Validar tipo de archivo por extensión y MIME type
    $tipos_permitidos_ext = ['jpg', 'jpeg', 'png', 'gif'];
    $tipos_permitidos_mime = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    
    $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
    $tipo_mime = $archivo['type'];
    
    // Validar extensión
    if (!in_array($extension, $tipos_permitidos_ext)) {
        error_log("Extensión no permitida: " . $extension);
        return false;
    }
    
    // Validar MIME type
    if (!in_array($tipo_mime, $tipos_permitidos_mime)) {
        error_log("Tipo MIME no permitido: " . $tipo_mime);
        return false;
    }
    
    // Validar tamaño (máximo 5MB)
    $tamanio_max = 5 * 1024 * 1024; // 5MB
    if ($archivo['size'] > $tamanio_max) {
        error_log("Archivo muy grande: " . $archivo['size']);
        return false;
    }
    
    // Generar nombre único
    $nombre_archivo = uniqid('foto_') . '_' . time() . '.' . $extension;
    $ruta_completa = $directorio . $nombre_archivo;
    
    // Mover archivo subido
    if (move_uploaded_file($archivo['tmp_name'], $ruta_completa)) {
        return $nombre_archivo;
    }
    
    error_log("Error al mover archivo subido");
    return false;
}

// Función para limpiar datos de entrada
function limpiarDatos($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Función para mostrar mensajes
function mostrarMensaje($mensaje, $tipo = 'info') {
    $clases = [
        'success' => 'alert-success',
        'error' => 'alert-danger',
        'warning' => 'alert-warning',
        'info' => 'alert-info'
    ];
    
    $clase = $clases[$tipo] ?? 'alert-info';
    
    return "<div class='alert {$clase}'>{$mensaje}</div>";
}
?>
