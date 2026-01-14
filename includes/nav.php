<?php
// nav.php — menú contextual del sistema

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// CARGAR CONEXIÓN A BD (ESTO FALTABA)
require_once __DIR__ . "/../config/db.php";

// Detectar estado del usuario
$logueado = isset($_SESSION['id_dueno']);
$tiene_reservacion = false;

// Verificar reservación solo si está logueado
if ($logueado) {
    require_once __DIR__ . "/hotel_utils.php";
$tiene_reservacion = tieneReservacionHotel($_SESSION['id_dueno'], $pdo);

}
?>


<nav style="padding:10px; border-bottom:1px solid #ccc; margin-bottom:20px;">
    <strong>🐶 PAW RESORT</strong> |

    <?php if (!$logueado): ?>
        <!-- Usuario NO logueado -->
        <a href="/paw_resort/index.php">Inicio</a> |
        <a href="/paw_resort/public/login.php">Iniciar sesión</a> |
        <a href="/paw_resort/public/registro.php">Registrarse</a>

    <?php elseif ($logueado && !$tiene_reservacion): ?>
        <!-- Logueado pero SIN reservación -->
        <a href="/paw_resort/hotel/crear.php">Reservar hotel</a>|
        <a href="/paw_resort/public/logout.php">Cerrar sesión</a>

    <?php else: ?>
        <!-- Logueado y CON reservación -->
        <a href="/paw_resort/public/dashboard.php">Inicio</a> |
        <a href="/paw_resort/mascotas/listar.php">Mis mascotas</a> |
        <a href="/paw_resort/reservaciones/listar.php">Servicios</a> |
        <a href="/paw_resort/hotel/mis_reservaciones.php">Mi reservación</a> |
        <a href="/paw_resort/public/logout.php">Cerrar sesión</a>
    <?php endif; ?>
</nav>
