<?php
/**
 * Gestión de Usuarios
 * Agenda Personal 3C
 * Desarrollado por: Axel Mamani
 */

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_once __DIR__ . '/../config/paths.php';

// Verificar que sea propietario
validarSesion();
if (!esPropietario()) {
    header("Location: " . path('pages/login.php'));
    exit();
}

$titulo = "Gestión de Usuarios - Agenda Personal 3C";
$path = obtenerRutaBase();

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'agregar':
                $datos = [
                    'ci' => limpiarDatos($_POST['ci']),
                    'nombre' => limpiarDatos($_POST['nombre']),
                    'apellido' => limpiarDatos($_POST['apellido']),
                    'profesion' => limpiarDatos($_POST['profesion']),
                    'telefono' => limpiarDatos($_POST['telefono']),
                    'celular' => limpiarDatos($_POST['celular']),
                    'email' => limpiarDatos($_POST['email']),
                    'direccion' => limpiarDatos($_POST['direccion']),
                    'fecha_nac' => $_POST['fecha_nac'],
                    'lugar_nac' => limpiarDatos($_POST['lugar_nac']),
                    'password' => limpiarDatos($_POST['password'])
                ];
                
                if (agregarUsuario($datos)) {
                    $mensaje = mostrarMensaje("Usuario agregado correctamente", "success");
                } else {
                    $mensaje = mostrarMensaje("Error al agregar usuario", "error");
                }
                break;
        }
    }
}

// Obtener usuarios
$usuarios = obtenerUsuarios();

// Generar menú
$menu_items = [
    ['name' => 'Inicio', 'url' => path('pages/index.php')],
    ['name' => 'Personas', 'url' => path('pages/personas.php')],
    ['name' => 'Usuarios', 'url' => path('admin/usuarios.php')],
    ['name' => 'Salir', 'url' => path('includes/logout.php')]
];

$menu = generarMenu($menu_items, $path);
$usuario_actual = obtenerUsuarioActual();

// Generar tabla de usuarios
$tabla_usuarios = '';
if (!empty($usuarios)) {
    $tabla_usuarios = '<table>
        <thead>
            <tr>
                <th>CI</th>
                <th>Nombre Completo</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>';
    
    foreach ($usuarios as $usuario) {
        $tabla_usuarios .= '<tr>
            <td>' . $usuario['per_cod'] . '</td>
            <td>' . $usuario['per_nom'] . ' ' . $usuario['per_appm'] . '</td>
            <td>' . $usuario['per_email'] . '</td>
            <td>' . $usuario['per_telf'] . '</td>
            <td>
                <a href="' . path('pages/personas.php') . '?opcion=3&per_cod=' . $usuario['per_cod'] . '" class="btn btn-warning">Editar</a>
            </td>
        </tr>';
    }
    
    $tabla_usuarios .= '</tbody></table>';
} else {
    $tabla_usuarios = '<p>No hay usuarios registrados.</p>';
}

// Formulario para agregar usuario
$formulario = '
<div class="card">
    <h3>➕ Agregar Nuevo Usuario</h3>
    <form method="post" action="">
        <input type="hidden" name="action" value="agregar">
        
        <div class="form-group">
            <label>CI:</label>
            <input type="text" name="ci" required>
        </div>
        
        <div class="form-group">
            <label>Nombre:</label>
            <input type="text" name="nombre" required>
        </div>
        
        <div class="form-group">
            <label>Apellido:</label>
            <input type="text" name="apellido" required>
        </div>
        
        <div class="form-group">
            <label>Profesión:</label>
            <input type="text" name="profesion" required>
        </div>
        
        <div class="form-group">
            <label>Teléfono:</label>
            <input type="text" name="telefono" required>
        </div>
        
        <div class="form-group">
            <label>Celular:</label>
            <input type="text" name="celular" required>
        </div>
        
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label>Dirección:</label>
            <input type="text" name="direccion" required>
        </div>
        
        <div class="form-group">
            <label>Fecha de Nacimiento:</label>
            <input type="date" name="fecha_nac" required>
        </div>
        
        <div class="form-group">
            <label>Lugar de Nacimiento:</label>
            <input type="text" name="lugar_nac" required>
        </div>
        
        <div class="form-group">
            <label>Contraseña:</label>
            <input type="password" name="password" required>
        </div>
        
        <button type="submit" class="btn btn-success">Agregar Usuario</button>
    </form>
</div>
';

$body = '
<div style="text-align: center; padding: 20px 0;">
    <h1>👥 Gestión de Usuarios</h1>
    <p style="color: #666; margin: 20px 0;">Administra los usuarios del sistema</p>
    
    ' . (isset($mensaje) ? $mensaje : '') . '
    
    <div class="grid grid-2">
        ' . $formulario . '
        
        <div class="card">
            <h3>📊 Estadísticas</h3>
            <p><strong>Total de usuarios:</strong> ' . count($usuarios) . '</p>
            <p><strong>Usuarios activos:</strong> ' . count(array_filter($usuarios, function($u) { return $u['per_est']; })) . '</p>
        </div>
    </div>
    
    <div class="card">
        <h3>📋 Lista de Usuarios</h3>
        ' . $tabla_usuarios . '
    </div>
</div>
';

$template_data = [
    'titulo' => $titulo,
    'menu' => $menu,
    'path' => $path,
    'body' => $body,
    'user' => $usuario_actual['nombre']
];

echo renderTemplate(__DIR__ . '/../templates/layout.html', $template_data);
?>
