<?php
if (!isset($_SESSION)) {
    session_start();
}
?>

<nav style="margin-bottom:20px;">
    <a href="/paw_resort/public/dashboard.php">Inicio</a> |
    <a href="/paw_resort/mascotas/listar.php">Mis Mascotas</a> |
    <a href="/paw_resort/reservaciones/listar.php">Mis Reservaciones</a> |
    <a href="/paw_resort/public/logout.php">Cerrar sesión</a>
</nav>
<hr>
