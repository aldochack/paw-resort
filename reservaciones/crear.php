<?php
session_start();
$id_mascota_preseleccionada = $_GET['id_mascota'] ?? null;
require_once "../config/db.php";
require_once "../includes/check_hotel.php";
require_once "../includes/nav.php";

// 🔹 Obtener la reservación de hotel activa del dueño
$stmt = $pdo->prepare("
    SELECT fecha_inicio, fecha_fin
    FROM reservacion_hotel
    WHERE id_dueno = :id_dueno
      AND fecha_fin >= CURRENT_DATE
    ORDER BY fecha_fin DESC
    LIMIT 1
");
$stmt->execute([':id_dueno' => $_SESSION['id_dueno']]);
$hotel = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$hotel) {
    header("Location: ../hotel/crear.php");
    exit;
}

// 🔹 Generar los días válidos para servicios
$fecha_inicio = new DateTime($hotel['fecha_inicio']);
$fecha_fin = new DateTime($hotel['fecha_fin']);

$dias_validos = [];
$fecha_inicio->modify('+1 day'); // servicios empiezan al día siguiente

while ($fecha_inicio <= $fecha_fin) {
    $dias_validos[] = $fecha_inicio->format('Y-m-d');
    $fecha_inicio->modify('+1 day');
}




if (!isset($_SESSION['id_dueno'])) {
    header("Location: ../public/login.php");
    exit;
}

$id_dueno = $_SESSION['id_dueno'];

$mascotas = $pdo->prepare("SELECT id_mascota, nombre FROM mascota WHERE id_dueno = :id_dueno");
$mascotas->execute([':id_dueno' => $id_dueno]);

$servicios = $pdo->query("SELECT id_servicio, nombre FROM servicio");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nueva Reservación</title>
</head>
<body>

<h2>Reservar servicio</h2>
<?php if (isset($_GET['error'])): ?>
    <p style="color:red;">
        <?php
        if ($_GET['error'] === 'mascota_ocupada') {
            echo "Tu mascota ya tiene una reservación en ese horario.";
        } elseif ($_GET['error'] === 'horario_lleno') {
            echo "Ese horario ya no está disponible para este servicio.";
        } else {
            echo "Ocurrió un error al guardar la reservación.";
        }
        ?>
    </p>
<?php endif; ?>

<?php if (isset($_GET['ok'])): ?>
    <p style="color:green;">Reservación creada correctamente.</p>
<?php endif; ?>

<form id="formReservacion" method="POST" action="guardar.php">

    <label>Mascota:</label><br>
    <select name="id_mascota" required>
    <?php foreach ($mascotas as $m): ?>
        <option value="<?= $m['id_mascota'] ?>"
            <?= ($m['id_mascota'] == $id_mascota_preseleccionada) ? 'selected' : '' ?>>
            <?= htmlspecialchars($m['nombre']) ?>
        </option>
    <?php endforeach; ?>
    </select><br><br>

    <label>Servicio:</label><br>
    <select name="id_servicio" id="servicio" required>
        <option value="">Seleccione</option>
        <?php foreach ($servicios as $s): ?>
            <option value="<?= $s['id_servicio'] ?>">
                <?= htmlspecialchars($s['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Día del servicio:</label><br>
<select name="fecha" id="fecha" required>
    <option value="">Seleccione un día</option>
    <?php foreach ($dias_validos as $dia): ?>
        <option value="<?= $dia ?>">
            <?= date('d/m/Y', strtotime($dia)) ?>
        </option>
    <?php endforeach; ?>
</select><br><br>


    <label>Horario disponible:</label><br>
    <select name="id_horario" id="horario" required>
        <option value="">Seleccione servicio y fecha</option>
    </select><br><br>

    <button type="submit">Reservar</button>

</form>

<script src="horarios.js"></script>

</body>
</html>
