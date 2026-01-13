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

// Obtener nombre de la mascota (solo para mostrar)
$stmt = $pdo->prepare("SELECT nombre FROM mascota WHERE id_mascota = :id");
$stmt->execute([':id' => $id_mascota]);
$mascota = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$mascota) {
    header("Location: listar.php");
    exit;
}

// Obtener catálogo de vacunas
$vacunas = $pdo->query("SELECT id_vacuna, nombre FROM vacuna ORDER BY nombre");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Registros médicos</title>
    <script>
        function toggleCuidados() {
            const si = document.getElementById('cuidados_si');
            const area = document.getElementById('descripcion_cuidados');

            area.style.display = si.checked ? 'block' : 'none';
        }
    </script>
</head>
<body>

<h2>Registros médicos de <?= htmlspecialchars($mascota['nombre']) ?></h2>

<form method="POST" action="medicos_guardar.php">

    <input type="hidden" name="id_mascota" value="<?= $id_mascota ?>">

    <h3>¿Qué vacunas tiene el perro?</h3>

    <?php foreach ($vacunas as $v): ?>
        <label>
            <input type="checkbox" name="vacunas[]" value="<?= $v['id_vacuna'] ?>">
            <?= htmlspecialchars($v['nombre']) ?>
        </label><br>
    <?php endforeach; ?>

    <hr>

    <h3>¿Necesita cuidados médicos?</h3>

    <label>
        <input type="radio" name="necesita_cuidados" id="cuidados_si" value="1" onclick="toggleCuidados()" required>
        Sí
    </label>

    <label>
        <input type="radio" name="necesita_cuidados" value="0" onclick="toggleCuidados()" required checked>
        No
    </label>

    <div id="descripcion_cuidados" style="display:none; margin-top:10px;">
        <label>Describa los cuidados médicos:</label><br>
        <textarea name="descripcion_cuidados" rows="4" cols="50"></textarea>
    </div>

    <br>

    <button type="submit">Guardar registros médicos</button>
    <a href="listar.php">Volver sin guardar</a>

</form>

</body>
</html>
