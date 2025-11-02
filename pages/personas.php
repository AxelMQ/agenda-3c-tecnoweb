<?php
/**
 * Gestión de Personas/Amigos
 * Agenda Personal 3C
 * Desarrollado por: Axel Mamani
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/paths.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

// Verificar sesión
validarSesion();

$titulo = "Gestión de Amigos - Agenda Personal 3C";
$path = obtenerRutaBase();
$base_url = obtenerUrlBaseProyecto();

$usuario_actual = obtenerUsuarioActual();
$mensaje = '';

// Determinar qué acción realizar
$opcion = isset($_GET['opcion']) ? intval($_GET['opcion']) : 1;
$per_cod = isset($_GET['per_cod']) ? limpiarDatos($_GET['per_cod']) : '';

// Si es propietario, puede ver todos; si es amigo, solo su perfil
if (esPropietario()) {
    $menu_items = [
        ['name' => 'Inicio', 'url' => path('pages/index.php')],
        ['name' => 'Personas', 'url' => path('pages/personas.php')],
        ['name' => 'Usuarios', 'url' => path('admin/usuarios.php')],
        ['name' => 'Salir', 'url' => path('includes/logout.php')]
    ];
} else {
    $menu_items = [
        ['name' => 'Inicio', 'url' => path('pages/index.php')],
        ['name' => 'Personas', 'url' => path('pages/personas.php')],
        ['name' => 'Salir', 'url' => path('includes/logout.php')]
    ];
    // Los amigos solo pueden ver su propio perfil
    $opcion = 3;
    $per_cod = $usuario_actual['ci'];
}

// Procesar formulario de actualización
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'actualizar') {
    $per_cod_post = limpiarDatos($_POST['per_cod']);
    
    // Verificar permisos: propietario puede modificar cualquiera, amigo solo a sí mismo
    if (!esPropietario() && $per_cod_post != $usuario_actual['ci']) {
        $mensaje = mostrarMensaje("No tienes permisos para modificar este registro", "error");
    } else {
        $datos_actualizar = [];
        
        // Recopilar datos del formulario
        if (isset($_POST['nombre']) && !empty(trim($_POST['nombre']))) {
            $datos_actualizar['nombre'] = limpiarDatos($_POST['nombre']);
        }
        if (isset($_POST['telefono']) && !empty(trim($_POST['telefono']))) {
            $datos_actualizar['telefono'] = limpiarDatos($_POST['telefono']);
        }
        if (isset($_POST['celular']) && !empty(trim($_POST['celular']))) {
            $datos_actualizar['celular'] = limpiarDatos($_POST['celular']);
        }
        if (isset($_POST['email']) && !empty(trim($_POST['email']))) {
            $datos_actualizar['email'] = limpiarDatos($_POST['email']);
        }
        
        // Procesar foto si se subió
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
            // Validar tipo de archivo
            $tipos_permitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $tipo_archivo = $_FILES['foto']['type'];
            $tamanio_max = 5 * 1024 * 1024; // 5MB
            
            if (in_array($tipo_archivo, $tipos_permitidos) && $_FILES['foto']['size'] <= $tamanio_max) {
                // Obtener amigo actual para eliminar foto anterior si existe
                $amigo_actual = obtenerAmigo($per_cod_post);
                $foto_anterior = $amigo_actual['per_foto'] ?? null;
                
                // Subir nueva foto
                $nombre_foto = subirArchivo($_FILES['foto'], __DIR__ . '/../uploads/fotos/');
                
                if ($nombre_foto) {
                    // Eliminar foto anterior si existe
                    if ($foto_anterior && file_exists(__DIR__ . '/../uploads/fotos/' . $foto_anterior)) {
                        @unlink(__DIR__ . '/../uploads/fotos/' . $foto_anterior);
                    }
                    $datos_actualizar['foto'] = $nombre_foto;
                } else {
                    $mensaje = mostrarMensaje("Error al subir la foto. Verifique que sea una imagen válida (JPG, PNG, GIF)", "error");
                }
            } else {
                $mensaje = mostrarMensaje("Tipo de archivo no válido o muy grande. Solo se permiten imágenes JPG, PNG, GIF hasta 5MB", "error");
            }
        }
        
        // Actualizar datos
        if (!empty($datos_actualizar)) {
            if (actualizarAmigo($per_cod_post, $datos_actualizar)) {
                $mensaje = mostrarMensaje("Amigo actualizado correctamente", "success");
            } else {
                $mensaje = mostrarMensaje("Error al actualizar el amigo", "error");
            }
        } else {
            $mensaje = mostrarMensaje("No se proporcionaron datos para actualizar", "warning");
        }
        
        // Redirigir al listado después de actualizar
        header("Location: " . path('pages/personas.php') . "?mensaje=" . urlencode("Amigo actualizado correctamente"));
        exit();
    }
}

// Mostrar mensaje si viene de redirect
if (isset($_GET['mensaje'])) {
    $mensaje = mostrarMensaje(urldecode($_GET['mensaje']), "success");
}

$menu = generarMenu($menu_items, $path);

// Generar contenido según la opción
$body = '';

if ($opcion == 3 && !empty($per_cod)) {
    // Mostrar formulario de modificación
    $amigo = obtenerAmigo($per_cod);
    
    if (!$amigo) {
        $body = '<div class="alert alert-danger">Amigo no encontrado.</div>';
    } else {
        // Verificar permisos
        if (!esPropietario() && $amigo['per_cod'] != $usuario_actual['ci']) {
            $body = '<div class="alert alert-danger">No tienes permisos para modificar este registro.</div>';
        } else {
            // Obtener ruta de la foto
            $ruta_foto = '';
            $tiene_foto_actual = false;
            if (!empty($amigo['per_foto']) && file_exists(__DIR__ . '/../uploads/fotos/' . $amigo['per_foto'])) {
                $ruta_foto = urlFoto($amigo['per_foto']);
                $tiene_foto_actual = true;
            }
            
            $body = '
            <div style="max-width: 800px; margin: 0 auto;">
                <h1>✏️ Modificar Amigo</h1>
                ' . $mensaje . '
                
                <div class="card" style="margin-top: 30px;">
                    <form method="post" action="" enctype="multipart/form-data" style="padding: 20px;">
                        <input type="hidden" name="action" value="actualizar">
                        <input type="hidden" name="per_cod" value="' . htmlspecialchars($amigo['per_cod']) . '">
                        
                        <div style="text-align: center; margin-bottom: 30px;">
                            <div style="display: inline-block; position: relative;">
                                ' . ($tiene_foto_actual ? 
                                    '<img src="' . htmlspecialchars($ruta_foto) . '" 
                                          alt="Foto actual" 
                                          style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 3px solid #667eea; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">' :
                                    '<div style="width: 150px; height: 150px; border-radius: 50%; background: linear-gradient(135deg, #667eea, #764ba2); display: flex; align-items: center; justify-content: center; color: white; font-size: 3em; border: 3px solid #667eea; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">👤</div>'
                                ) . '
                                <div style="margin-top: 15px;">
                                    <label for="foto" style="display: block; margin-bottom: 10px; font-weight: 600; color: #555;">📷 Cambiar Foto:</label>
                                    <input type="file" id="foto" name="foto" accept="image/jpeg,image/jpg,image/png,image/gif" style="padding: 10px; border: 2px dashed #667eea; border-radius: 10px; width: 100%; max-width: 300px; background: #f8f9ff;">
                                    <small style="display: block; margin-top: 5px; color: #666;">Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 5MB</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="nombre" style="display: block; margin-bottom: 8px; font-weight: 600; color: #555;">👤 Nombre:</label>
                            <input type="text" id="nombre" name="nombre" value="' . htmlspecialchars($amigo['per_nom']) . '" 
                                   required style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px; transition: border-color 0.3s;">
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="telefono" style="display: block; margin-bottom: 8px; font-weight: 600; color: #555;">📞 Teléfono:</label>
                            <input type="text" id="telefono" name="telefono" value="' . htmlspecialchars($amigo['per_telf']) . '" 
                                   required style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px;">
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="celular" style="display: block; margin-bottom: 8px; font-weight: 600; color: #555;">📱 Celular:</label>
                            <input type="text" id="celular" name="celular" value="' . htmlspecialchars($amigo['per_cel']) . '" 
                                   required style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px;">
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="email" style="display: block; margin-bottom: 8px; font-weight: 600; color: #555;">✉️ Correo Electrónico:</label>
                            <input type="email" id="email" name="email" value="' . htmlspecialchars($amigo['per_email']) . '" 
                                   required style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px;">
                        </div>
                        
                        <div style="display: flex; gap: 15px; margin-top: 30px;">
                            <button type="submit" class="btn btn-success" style="flex: 1; padding: 15px; font-size: 16px; font-weight: 600;">
                                💾 Guardar Cambios
                            </button>
                            <a href="' . path('pages/personas.php') . '" class="btn btn-secondary" style="flex: 1; padding: 15px; font-size: 16px; font-weight: 600; text-align: center; text-decoration: none;">
                                ↩️ Volver al Listado
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            ';
        }
    }
} else {
    // Mostrar listado de amigos con fotos
    $amigos = listarAmigos();
    
    $body = '
    <div style="text-align: center; padding: 20px 0;">
        <h1>👥 Lista de Amigos</h1>
        ' . $mensaje . '
        
        <div style="margin-top: 30px;">
            ' . (count($amigos) > 0 ? '' : '<p style="color: #666; font-size: 1.1em;">No hay amigos registrados.</p>') . '
            
            <div class="grid grid-3" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px; margin-top: 30px;">
    ';
    
    foreach ($amigos as $amigo) {
        $ruta_foto = '';
        $tiene_foto = false;
        
        if (!empty($amigo['per_foto']) && file_exists(__DIR__ . '/../uploads/fotos/' . $amigo['per_foto'])) {
            $ruta_foto = urlFoto($amigo['per_foto']);
            $tiene_foto = true;
        }
        
        $body .= '
                <div class="card" style="background: white; border-radius: 15px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.3s ease; border-left: 5px solid #28a745;">
                    <div style="text-align: center; margin-bottom: 20px;">
                        ' . ($tiene_foto ? 
                            '<img src="' . htmlspecialchars($ruta_foto) . '" 
                                  alt="' . htmlspecialchars($amigo['per_nom']) . '" 
                                  style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid #28a745; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">' :
                            '<div style="width: 120px; height: 120px; border-radius: 50%; background: linear-gradient(135deg, #28a745, #20c997); display: inline-flex; align-items: center; justify-content: center; color: white; font-size: 3em; border: 3px solid #28a745; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">👤</div>'
                        ) . '
                    </div>
                    
                    <h3 style="text-align: center; color: #333; margin-bottom: 15px; font-size: 1.3em;">
                        ' . htmlspecialchars($amigo['per_nom'] . ' ' . $amigo['per_appm']) . '
                    </h3>
                    
                    <div style="margin-bottom: 15px;">
                        <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f0f0f0;">
                            <span style="font-weight: 600; color: #555;">📞 Teléfono:</span>
                            <span style="color: #667eea; font-weight: 500;">' . htmlspecialchars($amigo['per_telf']) . '</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f0f0f0;">
                            <span style="font-weight: 600; color: #555;">📱 Celular:</span>
                            <span style="color: #667eea; font-weight: 500;">' . htmlspecialchars($amigo['per_cel']) . '</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f0f0f0;">
                            <span style="font-weight: 600; color: #555;">✉️ Email:</span>
                            <span style="color: #667eea; font-weight: 500; font-size: 0.9em;">' . htmlspecialchars($amigo['per_email']) . '</span>
                        </div>
                    </div>
                    
                    <div style="text-align: center; margin-top: 20px;">
                        <a href="' . path('pages/personas.php') . '?opcion=3&per_cod=' . htmlspecialchars($amigo['per_cod']) . '" 
                           class="btn btn-warning" 
                           style="padding: 10px 20px; background: linear-gradient(45deg, #ffc107, #ff9800); color: white; text-decoration: none; border-radius: 25px; font-weight: 600; display: inline-block;">
                            ✏️ Modificar
                        </a>
                    </div>
                </div>
        ';
    }
    
    $body .= '
            </div>
        </div>
    </div>
    ';
}

$template_data = [
    'titulo' => $titulo,
    'menu' => $menu,
    'path' => $path,
    'body' => $body,
    'user' => $usuario_actual['nombre']
];

echo renderTemplate(__DIR__ . '/../templates/layout.html', $template_data);
?>

