<?php
/**
 * Página Principal - Redirección
 * Agenda Personal 3C
 * Desarrollado por: Axel Mamani
 */

require_once __DIR__ . '/config/paths.php';

// Redirigir a la página principal usando ruta dinámica
header("Location: " . path('pages/index.php'));
exit();
?>
