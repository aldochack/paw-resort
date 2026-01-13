<?php
session_start();
require_once "../config/db.php";
require_once "../includes/check_hotel.php";
require_once "../includes/nav.php";



if (!isset($_SESSION['id_dueno'])) {
    header("Location: ../public/login.php");
    exit;
}

$id_dueno = $_SESSION['id_dueno'];

$sql = "
SELECT r.id_reservacion,
       r.fecha,
       s.nombre AS servicio,
       h.hora_inicio,
       h.hora_fin,
       m.nombre AS mascota
FROM reservacion r
JOIN servicio s ON r.id_servicio = s.id_servicio
JOIN horario h ON r.id_horario = h.id_horario
JOIN mascota m ON r.id_mascota = m.id_mascota
WHERE r.id_dueno = :id_dueno
ORDER BY r.fecha, h.hora_inicio
";

$stmt = $pdo->prepare($sql);
$stmt->execute([':id_dueno' => $id_dueno]);
$reservaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Mis Reservaciones</title>
</head>
<body>

<h2>Mis Reservaciones</h2>
<?php if (isset($_GET['eliminada'])): ?>
    <p style="color:green;">Reservación eliminada correctamente.</p>
<?php endif; ?>

<a href="crear.php">Nueva reservación</a><br><br>

<?php if (count($reservaciones) === 0): ?>
    <p>No tienes reservaciones registradas.</p>
<?php else: ?>
<table border="1">
    <tr>
        <th>Mascota</th>
        <th>Servicio</th>
        <th>Fecha</th>
        <th>Horario</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($reservaciones as $r): ?>
    <tr>
        <td><?= htmlspecialchars($r['mascota']) ?></td>
        <td><?= htmlspecialchars($r['servicio']) ?></td>
        <td><?= $r['fecha'] ?></td>
        <td><?= $r['hora_inicio'] ?> - <?= $r['hora_fin'] ?></td>
        <td>
            <a href="eliminar.php?id=<?= $r['id_reservacion'] ?>"
               onclick="return confirm('¿Eliminar esta reservación?');">
               Eliminar
            </a>
        </td>
    </tr>
    <?php endforeach; ?>

</table>
<?php endif; ?>

</body>
</html>
