<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once "../config/db.php";
require_once "../includes/check_hotel.php";
require_once "../includes/nav.php";


if (!isset($_SESSION['id_dueno'])) {
    header("Location: ../public/login.php");
    exit;
}

$sql = "SELECT id_raza, nombre FROM raza ORDER BY nombre";
$razas = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Mascota</title>
</head>
<body>

<h2>Registrar Mascota</h2>

<form action="guardar.php" method="POST">
    <label>Nombre:</label><br>
    <input type="text" name="nombre" required><br><br>

    <label>Sexo:</label><br>
    <select name="sexo" required>
        <option value="M">Macho</option>
        <option value="H">Hembra</option>
    </select><br><br>

    <label>Fecha de nacimiento:</label><br>
    <input type="date" name="fecha_nacimiento"><br><br>

    <label>Raza:</label><br>
    <select name="id_raza" required>
        <option value="">Seleccione una raza</option>
        <?php foreach ($razas as $raza): ?>
            <option value="<?= $raza['id_raza'] ?>">
                <?= htmlspecialchars($raza['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit">Guardar</button>
</form>

<br>
<a href="../public/dashboard.php">Volver</a>

</body>
</html>
