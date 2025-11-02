<?php
/**
 * Sistema de Almacenamiento en JSON
 * Agenda Personal 3C
 * Desarrollado por: Axel Mamani
 */

define('JSON_DATA_FILE', __DIR__ . '/../database/data.json');

// Función para leer datos del JSON
function leerDatosJSON() {
    if (!file_exists(JSON_DATA_FILE)) {
        // Crear archivo vacío si no existe
        $datos_iniciales = [
            'personas' => [],
            'grupos' => [],
            'permisos' => []
        ];
        guardarDatosJSON($datos_iniciales);
        return $datos_iniciales;
    }
    
    $contenido = file_get_contents(JSON_DATA_FILE);
    $datos = json_decode($contenido, true);
    
    if ($datos === null) {
        return [
            'personas' => [],
            'grupos' => [],
            'permisos' => []
        ];
    }
    
    return $datos;
}

// Función para guardar datos en JSON
function guardarDatosJSON($datos) {
    // Crear directorio si no existe
    $directorio = dirname(JSON_DATA_FILE);
    if (!file_exists($directorio)) {
        mkdir($directorio, 0777, true);
    }
    
    $json = json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents(JSON_DATA_FILE, $json, LOCK_EX);
    return true;
}

// Función para autenticar usuario desde JSON
function autenticarUsuarioJSON($ci, $password) {
    $datos = leerDatosJSON();
    
    // Buscar persona con ese CI
    $persona = null;
    foreach ($datos['personas'] as $p) {
        if ($p['per_cod'] == $ci) {
            $persona = $p;
            break;
        }
    }
    
    if (!$persona) {
        return false;
    }
    
    // Buscar permiso válido
    foreach ($datos['permisos'] as $permiso) {
        if ($permiso['per_cod'] == $ci && 
            $permiso['perm_pass'] == $password && 
            $permiso['perm_est'] == true) {
            
            // Buscar grupo
            $grupo = null;
            foreach ($datos['grupos'] as $g) {
                if ($g['grup_cod'] == $permiso['grup_cod']) {
                    $grupo = $g;
                    break;
                }
            }
            
            if ($grupo) {
                // Iniciar sesión
                if (session_status() == PHP_SESSION_NONE) {
                    session_start();
                }
                
                $_SESSION['nivel'] = $permiso['grup_cod'];
                $_SESSION['ci'] = trim($persona['per_cod']);
                $_SESSION['usuario'] = trim($persona['per_nom']) . ' ' . trim($persona['per_appm']);
                $_SESSION['grupo'] = $grupo['grup_name'];
                
                return true;
            }
        }
    }
    
    return false;
}

// Función para obtener un amigo por CI desde JSON
function obtenerAmigoJSON($per_cod) {
    $datos = leerDatosJSON();
    
    foreach ($datos['personas'] as $persona) {
        if ($persona['per_cod'] == $per_cod && $persona['per_est'] == true) {
            return $persona;
        }
    }
    
    return false;
}

// Función para listar amigos desde JSON
function listarAmigosJSON() {
    $datos = leerDatosJSON();
    $amigos = [];
    
    // Obtener CIs de usuarios con grupo 1 (Amigos)
    $ci_amigos = [];
    foreach ($datos['permisos'] as $permiso) {
        if ($permiso['grup_cod'] == 1 && $permiso['perm_est'] == true) {
            $ci_amigos[] = $permiso['per_cod'];
        }
    }
    
    // Filtrar personas que son amigos
    foreach ($datos['personas'] as $persona) {
        if (in_array($persona['per_cod'], $ci_amigos) && $persona['per_est'] == true) {
            $amigos[] = $persona;
        }
    }
    
    // Ordenar por nombre
    usort($amigos, function($a, $b) {
        return strcmp($a['per_nom'], $b['per_nom']);
    });
    
    return $amigos;
}

// Función para actualizar amigo en JSON
function actualizarAmigoJSON($per_cod, $datos) {
    $datos_json = leerDatosJSON();
    
    // Buscar y actualizar la persona
    $encontrado = false;
    foreach ($datos_json['personas'] as &$persona) {
        if ($persona['per_cod'] == $per_cod) {
            $encontrado = true;
            
            if (isset($datos['nombre'])) {
                $persona['per_nom'] = $datos['nombre'];
            }
            if (isset($datos['telefono'])) {
                $persona['per_telf'] = $datos['telefono'];
            }
            if (isset($datos['celular'])) {
                $persona['per_cel'] = $datos['celular'];
            }
            if (isset($datos['email'])) {
                $persona['per_email'] = $datos['email'];
            }
            if (isset($datos['foto'])) {
                $persona['per_foto'] = $datos['foto'];
            }
            
            break;
        }
    }
    
    if (!$encontrado) {
        return false;
    }
    
    return guardarDatosJSON($datos_json);
}

// Función para obtener todos los usuarios desde JSON
function obtenerUsuariosJSON() {
    $datos = leerDatosJSON();
    $usuarios = $datos['personas'];
    
    // Ordenar por nombre
    usort($usuarios, function($a, $b) {
        return strcmp($a['per_nom'], $b['per_nom']);
    });
    
    return $usuarios;
}

// Función para agregar nuevo usuario en JSON
function agregarUsuarioJSON($datos) {
    $datos_json = leerDatosJSON();
    
    // Verificar si ya existe el CI
    foreach ($datos_json['personas'] as $persona) {
        if ($persona['per_cod'] == $datos['ci']) {
            return false; // Ya existe
        }
    }
    
    // Agregar nueva persona
    $nueva_persona = [
        'per_cod' => $datos['ci'],
        'per_nom' => $datos['nombre'],
        'per_appm' => $datos['apellido'],
        'per_prof' => $datos['profesion'] ?? 'Estudiante',
        'per_telf' => $datos['telefono'],
        'per_cel' => $datos['celular'],
        'per_email' => $datos['email'],
        'per_dir' => $datos['direccion'],
        'per_fnac' => $datos['fecha_nac'],
        'per_lnac' => $datos['lugar_nac'],
        'per_foto' => null,
        'per_est' => true,
        'grup_cod' => 1 // Por defecto como amigo
    ];
    
    $datos_json['personas'][] = $nueva_persona;
    
    // Agregar permiso (por defecto como amigo)
    $fecha_inicio = date("Y-m-d");
    $fecha_fin = date("Y-m-d", strtotime("+365 days"));
    
    $nuevo_permiso = [
        'per_cod' => $datos['ci'],
        'grup_cod' => 1,
        'perm_pass' => $datos['password'],
        'perm_fini' => $fecha_inicio,
        'perm_ffin' => $fecha_fin,
        'perm_est' => true
    ];
    
    $datos_json['permisos'][] = $nuevo_permiso;
    
    return guardarDatosJSON($datos_json);
}

// Función para obtener credenciales desde JSON (para mostrar en login/index)
function obtenerCredencialesParaMostrar() {
    $datos = leerDatosJSON();
    $credenciales = [];
    
    foreach ($datos['personas'] as $persona) {
        // Buscar permiso
        $permiso = null;
        foreach ($datos['permisos'] as $p) {
            if ($p['per_cod'] == $persona['per_cod'] && $p['perm_est'] == true) {
                $permiso = $p;
                break;
            }
        }
        
        if ($permiso) {
            // Buscar grupo
            $grupo = null;
            foreach ($datos['grupos'] as $g) {
                if ($g['grup_cod'] == $permiso['grup_cod']) {
                    $grupo = $g;
                    break;
                }
            }
            
            $credenciales[] = [
                'ci' => $persona['per_cod'],
                'password' => $permiso['perm_pass'],
                'nombre' => $persona['per_nom'] . ' ' . $persona['per_appm'],
                'grupo' => $grupo ? $grupo['grup_name'] : 'Usuario',
                'grup_cod' => $permiso['grup_cod']
            ];
        }
    }
    
    return $credenciales;
}
?>

