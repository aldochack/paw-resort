<?php
if (!isset($_SESSION)) {
    session_start();
}

require_once __DIR__ . "/../config/db.php";

$id_dueno = $_SESSION['id_dueno'] ?? null;

if (!$id_dueno) {
    header("Location: /paw_resort/index.php");
    exit;
}

// Verificar reservación activa
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM reservacion_hotel
    WHERE id_dueno = :id_dueno
      AND fecha_fin >= CURRENT_DATE
");
$stmt->execute([':id_dueno' => $id_dueno]);

$tiene_reservacion = $stmt->fetchColumn();

if ($tiene_reservacion == 0) {
    header("Location: /paw_resort/hotel/crear.php");
    exit;
}
