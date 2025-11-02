<?php
/**
 * Página de Menú Principal
 * Agenda Personal 3C
 * Desarrollado por: Axel Mamani
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/paths.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

// Verificar sesión
validarSesion();

$titulo = "Menú Principal - Agenda Personal 3C";
$path = obtenerRutaBase();

$usuario_actual = obtenerUsuarioActual();

if (esPropietario()) {
    $menu_items = [
        ['name' => 'Inicio', 'url' => path('pages/index.php')],
        ['name' => 'Personas', 'url' => path('pages/personas.php')],
        ['name' => 'Usuarios', 'url' => path('admin/usuarios.php')],
        ['name' => 'Salir', 'url' => path('includes/logout.php')]
    ];
    
    $body = '
    <div style="text-align: center; padding: 40px 0;">
        <h1>👑 Bienvenido Propietario</h1>
        <p style="font-size: 1.2em; color: #666; margin: 20px 0;">
            Tienes acceso completo al sistema de gestión de contactos
        </p>
        
        <div style="background: linear-gradient(45deg, #667eea, #764ba2); color: white; padding: 30px; border-radius: 15px; margin: 30px 0;">
            <h2 style="color: white; margin-bottom: 20px;">🚀 Funcionalidades Disponibles</h2>
            <div class="grid grid-2">
                <div>
                    <h3>👥 Gestión de Personas</h3>
                    <p>Agregar, modificar, eliminar y listar contactos</p>
                </div>
                <div>
                    <h3>📸 Subir Fotos</h3>
                    <p>Asociar fotografías a los contactos</p>
                </div>
                <div>
                    <h3>👥 Gestión de Usuarios</h3>
                    <p>Administrar usuarios del sistema</p>
                </div>
                <div>
                    <h3>📊 Reportes</h3>
                    <p>Generar reportes y estadísticas</p>
                </div>
            </div>
        </div>
        
        <div style="margin-top: 30px;">
            <a href="' . path('pages/personas.php') . '" class="btn" style="font-size: 1.2em; padding: 15px 30px; margin: 10px;">
                👥 Gestionar Personas
            </a>
            <a href="' . path('admin/usuarios.php') . '" class="btn btn-success" style="font-size: 1.2em; padding: 15px 30px; margin: 10px;">
                👥 Gestionar Usuarios
            </a>
        </div>
    </div>
    ';
} else {
    $menu_items = [
        ['name' => 'Inicio', 'url' => path('pages/index.php')],
        ['name' => 'Personas', 'url' => path('pages/personas.php')],
        ['name' => 'Salir', 'url' => path('includes/logout.php')]
    ];
    
    $body = '
    <div style="text-align: center; padding: 40px 0;">
        <h1>👤 Bienvenido Amigo</h1>
        <p style="font-size: 1.2em; color: #666; margin: 20px 0;">
            Accede a tu información personal y contactos
        </p>
        
        <div style="background: linear-gradient(45deg, #28a745, #20c997); color: white; padding: 30px; border-radius: 15px; margin: 30px 0;">
            <h2 style="color: white; margin-bottom: 20px;">📱 Funcionalidades Disponibles</h2>
            <div class="grid grid-2">
                <div>
                    <h3>👤 Mi Perfil</h3>
                    <p>Ver y modificar tu información personal</p>
                </div>
                <div>
                    <h3>📸 Mi Foto</h3>
                    <p>Actualizar tu fotografía de perfil</p>
                </div>
                <div>
                    <h3>📞 Contactos</h3>
                    <p>Ver tus contactos y amigos</p>
                </div>
                <div>
                    <h3>💬 Mensajes</h3>
                    <p>Enviar y recibir mensajes</p>
                </div>
            </div>
        </div>
        
        <div style="margin-top: 30px;">
            <a href="' . path('pages/personas.php') . '" class="btn" style="font-size: 1.2em; padding: 15px 30px; margin: 10px;">
                👤 Ver Mi Perfil
            </a>
        </div>
    </div>
    ';
}

$menu = generarMenu($menu_items, $path);

$template_data = [
    'titulo' => $titulo,
    'menu' => $menu,
    'path' => $path,
    'body' => $body,
    'user' => $usuario_actual['nombre']
];

echo renderTemplate(__DIR__ . '/../templates/layout.html', $template_data);
?>
