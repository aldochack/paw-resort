<?php
require_once "../config/db.php";

$id_servicio = $_GET['id_servicio'] ?? null;
$fecha = $_GET['fecha'] ?? null;

if (!$id_servicio || !$fecha) {
    echo json_encode([]);
    exit;
}

$sql = "
SELECT h.id_horario,
       h.hora_inicio,
       h.hora_fin
FROM horario h
WHERE h.id_horario NOT IN (
    SELECT r.id_horario
    FROM reservacion r
    WHERE r.fecha = :fecha
      AND r.id_servicio = :id_servicio
)
ORDER BY h.hora_inicio
";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':fecha' => $fecha,
    ':id_servicio' => $id_servicio
]);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
