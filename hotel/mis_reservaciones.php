<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require_once "../config/db.php";
require_once "../includes/nav.php";
require_once "../includes/hotel_utils.php";

// ===================================
// Seguridad: sesión obligatoria
// ===================================
if (!isset($_SESSION['id_dueno'])) {
    header("Location: ../index.php");
    exit;
}

$id_dueno = $_SESSION['id_dueno'];

// Debe existir reservación activa
if (!tieneReservacionHotel($id_dueno, $pdo)) {
    header("Location: ../public/reservar_hotel.php");
    exit;
}

// ===================================
// Obtener reservación del dueño
// ===================================
$stmt = $pdo->prepare("
    SELECT 
        r.id_reservacion,
        r.fecha_inicio,
        r.fecha_fin,
        r.dias,
        t.nombre AS tipo_habitacion
    FROM reservacion_hotel r
    JOIN tipo_habitacion t
        ON r.id_tipo = t.id_tipo
    WHERE r.id_dueno = :id_dueno
");
$stmt->execute([':id_dueno' => $id_dueno]);
$reservacion = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$reservacion) {
    header("Location: ../public/reservar_hotel.php");
    exit;
}

// ===================================
// Obtener fechas ocupadas (CORRECTO)
// ===================================
$stmt = $pdo->prepare("
    SELECT fecha
    FROM ocupacion_hotel
    WHERE id_reservacion = :id_reservacion
    ORDER BY fecha
");
$stmt->execute([
    ':id_reservacion' => $reservacion['id_reservacion']
]);
$fechas = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi reservación</title>
</head>
<body>

<h2>Mi reservación de hotel</h2>
<p>Consulta los datos de tu reservación activa.</p>
<hr>

<p><strong>Tipo de habitación:</strong>
    <?= htmlspecialchars($reservacion['tipo_habitacion']) ?>
</p>

<p><strong>Fecha de inicio:</strong>
    <?= htmlspecialchars($reservacion['fecha_inicio']) ?>
</p>

<p><strong>Fecha de fin:</strong>
    <?= htmlspecialchars($reservacion['fecha_fin']) ?>
</p>

<p><strong>Días reservados:</strong>
    <?= htmlspecialchars($reservacion['dias']) ?>
</p>

<h3>Fechas ocupadas</h3>

<?php if (!empty($fechas)): ?>
    <ul>
        <?php foreach ($fechas as $fecha): ?>
            <li><?= htmlspecialchars($fecha) ?></li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>No hay fechas registradas.</p>
<?php endif; ?>

<hr>

<form method="POST" action="cancelar.php"
      onsubmit="return confirm('¿Estás seguro de cancelar tu reservación? Se perderá el acceso a mascotas y servicios.');">
    <input type="hidden" name="id_reservacion"
           value="<?= $reservacion['id_reservacion'] ?>">
    <button type="submit" style="color:red;">Cancelar reservación</button>
</form>

<br>
<a href="../public/dashboard.php">← Volver al inicio</a>

</body>
</html>
