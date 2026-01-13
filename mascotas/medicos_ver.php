<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once "../config/db.php";
require_once "../includes/nav.php";

if (!isset($_SESSION['id_dueno'])) {
    header("Location: ../public/login.php");
    exit;
}

if (!isset($_GET['id_mascota'])) {
    header("Location: listar.php");
    exit;
}

$id_mascota = $_GET['id_mascota'];

/* Obtener nombre de la mascota */
$stmt = $pdo->prepare("
    SELECT nombre
    FROM mascota
    WHERE id_mascota = :id_mascota
");
$stmt->execute([':id_mascota' => $id_mascota]);
$mascota = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$mascota) {
    header("Location: listar.php");
    exit;
}

/* Obtener datos médicos */
$stmt = $pdo->prepare("
    SELECT necesita_cuidados, descripcion_cuidados
    FROM datos_medicos
    WHERE id_mascota = :id_mascota
");
$stmt->execute([':id_mascota' => $id_mascota]);
$datos = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$datos) {
    // Seguridad extra: si no hay datos, redirige a formulario
    header("Location: medicos_form.php?id_mascota=$id_mascota");
    exit;
}

/* Obtener vacunas de la mascota */
$stmt = $pdo->prepare("
    SELECT v.nombre
    FROM vacuna v
    JOIN mascota_vacuna mv ON v.id_vacuna = mv.id_vacuna
    WHERE mv.id_mascota = :id_mascota
    ORDER BY v.nombre
");
$stmt->execute([':id_mascota' => $id_mascota]);
$vacunas = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registros médicos</title>
</head>
<body>

<h2>Registros médicos de <?= htmlspecialchars($mascota['nombre']) ?></h2>

<h3>Vacunas aplicadas</h3>

<?php if (count($vacunas) > 0): ?>
    <ul>
        <?php foreach ($vacunas as $v): ?>
            <li><?= htmlspecialchars($v) ?></li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>No se registraron vacunas.</p>
<?php endif; ?>

<hr>

<h3>Cuidados médicos</h3>

<p>
    <strong>¿Necesita cuidados médicos?</strong>
    <?= $datos['necesita_cuidados'] ? 'Sí' : 'No' ?>
</p>

<?php if ($datos['necesita_cuidados']): ?>
    <p>
        <strong>Descripción:</strong><br>
        <?= nl2br(htmlspecialchars($datos['descripcion_cuidados'])) ?>
    </p>
<?php endif; ?>

<hr>

<a href="medicos_form.php?id_mascota=<?= $id_mascota ?>">Editar registros médicos</a>
<br><br>
<a href="listar.php">Volver a mis mascotas</a>

</body>
</html>
