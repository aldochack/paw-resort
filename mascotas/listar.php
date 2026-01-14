<?php
session_start();
require_once "../config/db.php";
require_once "../includes/check_hotel.php";
require_once "../includes/nav.php";



if (!isset($_SESSION['id_dueno'])) {
    header("Location: ../public/login.php");
    exit;
}

$sql = "SELECT m.id_mascota, m.nombre, m.sexo, r.nombre AS raza
        FROM mascota m
        JOIN raza r ON m.id_raza = r.id_raza
        WHERE m.id_dueno = :id_dueno";


$stmt = $pdo->prepare($sql);
$stmt->execute([':id_dueno' => $_SESSION['id_dueno']]);
$mascotas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Mascotas</title>
</head>
<body>
    <?php if (isset($_GET['ok']) && $_GET['ok'] === 'medicos_guardados'): ?>
    <p style="color:green;">Registros médicos guardados correctamente.</p>
<?php endif; ?>


<h2>Mis Mascotas</h2>

<?php if (count($mascotas) === 0): ?>
    <p>No tienes mascotas registradas.</p>
<?php else: ?>
<table border="1">
    <tr>
    <th>Nombre</th>
    <th>Sexo</th>
    <th>Raza</th>
    <th>Acciones</th>
    </tr>
    <?php foreach ($mascotas as $m): ?>
<tr>
    <td><?= htmlspecialchars($m['nombre']) ?></td>
    <td><?= $m['sexo'] ?></td>
    <td><?= htmlspecialchars($m['raza']) ?></td>
    <td>
        <a href="../reservaciones/crear.php?id_mascota=<?= $m['id_mascota'] ?>">
            Reservar servicio
        </a>
        <a href="medicos.php?id_mascota=<?= $m['id_mascota'] ?>">
    Ver registros médicos
</a>

    </td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>


<br>
<a href="../public/dashboard.php">Volver</a>

</body>
</html>
