<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require_once "../config/db.php";
require_once "../includes/hotel_utils.php";

// ===============================
// Seguridad básica
// ===============================
if (!isset($_SESSION['id_dueno'])) {
    header("Location: ../index.php");
    exit;
}

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: mis_reservaciones.php");
    exit;
}

$id_dueno = $_SESSION['id_dueno'];
$id_reservacion = $_POST['id_reservacion'] ?? null;

if (!$id_reservacion) {
    header("Location: mis_reservaciones.php?error=Datos inválidos");
    exit;
}

try {
    $pdo->beginTransaction();

    // ===============================
    // Verificar que la reservación sea del dueño
    // ===============================
    $stmt = $pdo->prepare("
        SELECT id_reservacion
        FROM reservacion_hotel
        WHERE id_reservacion = :id_reservacion
          AND id_dueno = :id_dueno
    ");
    $stmt->execute([
        ':id_reservacion' => $id_reservacion,
        ':id_dueno' => $id_dueno
    ]);

    if (!$stmt->fetch()) {
        throw new Exception("Reservación no válida");
    }

    // ===============================
    // Eliminar ocupación del hotel
    // ===============================
    $stmt = $pdo->prepare("
        DELETE FROM ocupacion_hotel
        WHERE id_reservacion = :id_reservacion
    ");
    $stmt->execute([
        ':id_reservacion' => $id_reservacion
    ]);

    // ===============================
    // Eliminar la reservación
    // ===============================
    $stmt = $pdo->prepare("
        DELETE FROM reservacion_hotel
        WHERE id_reservacion = :id_reservacion
    ");
    $stmt->execute([
        ':id_reservacion' => $id_reservacion
    ]);

    $pdo->commit();

    // Al ya no tener reservación, index.php redirige a reservar hotel
    header("Location: ../index.php?ok=Reservación cancelada correctamente");
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    header("Location: mis_reservaciones.php?error=No se pudo cancelar la reservación");
    exit;
}
