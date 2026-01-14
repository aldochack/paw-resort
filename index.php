<?php
session_start();

require_once __DIR__ . "/config/db.php";
require_once __DIR__ . "/includes/hotel_utils.php";

// CASO 1: Usuario NO logueado → mostrar inicio
if (!isset($_SESSION['id_dueno'])) {
    require_once __DIR__ . "/includes/nav.php";
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>PAW RESORT</title>
    </head>
    <body>

    <h1>Bienvenido a PAW RESORT 🐶</h1>
    <p>Hotel y servicios especializados para tu mascota.</p>

    <p>
        <a href="public/login.php">Iniciar sesión</a> |
        <a href="public/registro.php">Registrarse</a>
    </p>

    </body>
    </html>
    <?php
    exit;
}

// CASO 2: Usuario logueado SIN reservación → reservar hotel
if (!tieneReservacionHotel($_SESSION['id_dueno'], $pdo)) {
    header("Location: hotel/crear.php");
    exit;
}

// CASO 3: Usuario logueado CON reservación → dashboard
header("Location: public/dashboard.php");
exit;
