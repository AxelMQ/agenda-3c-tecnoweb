<?php
/**
 * Cerrar Sesión
 * Agenda Personal 3C
 * Desarrollado por: Axel Mamani
 */

require_once __DIR__ . '/../config/paths.php';
require_once __DIR__ . '/../includes/auth.php';

cerrarSesion();
header("Location: " . path('pages/index.php'));
exit();
?>
