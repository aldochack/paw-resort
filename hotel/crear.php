<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['id_dueno'])) {
    header("Location: ../index.php");
    exit;
}

$tipos = $pdo->query("SELECT id_tipo, nombre FROM tipo_habitacion");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reservación Hotel</title>
</head>
<body>

<h2>Reservar habitación en PAW RESORT</h2>

<?php if (isset($_GET['error'])): ?>
    <p style="color:red;">
        <?php
        if ($_GET['error'] === 'no_disponible') {
            echo "No hay habitaciones disponibles para las fechas seleccionadas.";
        }
        ?>
    </p>
<?php endif; ?>

<form method="POST" action="guardar.php">

    <label>Tipo de habitación:</label><br>
    <select name="id_tipo" required>
        <?php foreach ($tipos as $t): ?>
            <option value="<?= $t['id_tipo'] ?>">
                <?= htmlspecialchars($t['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Fecha de inicio:</label><br>
    <input type="date" name="fecha_inicio" required><br><br>

    <label>Número de días:</label><br>
    <input type="number" name="dias" min="1" required><br><br>

    <button type="submit">Reservar</button>
</form>

</body>
</html>
