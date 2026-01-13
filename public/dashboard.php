<?php
session_start();
require_once "../config/db.php";

// 1️⃣ Validar sesión
if (!isset($_SESSION['id_dueno'])) {
    header("Location: ../index.php");
    exit;
}

// 2️⃣ Verificar reservación de hotel activa
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM reservacion_hotel
    WHERE id_dueno = :id_dueno
      AND fecha_fin >= CURRENT_DATE
");
$stmt->execute([':id_dueno' => $_SESSION['id_dueno']]);
$tiene_hotel = $stmt->fetchColumn();

// 3️⃣ Si NO tiene reservación → forzar hotel
if ($tiene_hotel == 0) {
    header("Location: ../hotel/crear.php");
    exit;
}

// 4️⃣ Cargar navegación
require_once "../includes/nav.php";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - PAW RESORT</title>
</head>
<body>

<h2>Bienvenido a PAW RESORT 🐾</h2>

<p>Selecciona una opción:</p>

<ul>
    <li>
        <a href="../mascotas/registrar.php">
            Registrar mascota
        </a>
    </li>

    <li>
        <a href="../mascotas/listar.php">
            Ver mis mascotas
        </a>
    </li>

    <li>
        <a href="../reservaciones/crear.php">
            Reservar servicios (SPA / Estética / Paseo)
        </a>
    </li>

    <li>
        <a href="../reservaciones/listar.php">
            Ver mis reservaciones de servicios
        </a>
    </li>
</ul>

</body>
</html>
