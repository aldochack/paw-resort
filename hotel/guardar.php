<?php
session_start();
require_once "../config/db.php";

$id_dueno = $_SESSION['id_dueno'];
$id_tipo = $_POST['id_tipo'];
$fecha_inicio = $_POST['fecha_inicio'];
$dias = (int)$_POST['dias'];

$fecha_inicio_dt = new DateTime($fecha_inicio);
$fecha_fin_dt = clone $fecha_inicio_dt;
$fecha_fin_dt->modify("+$dias day");
$fecha_fin = $fecha_fin_dt->format('Y-m-d');

// Generar fechas ocupadas
$fechas_ocupadas = [];
for ($i = 1; $i <= $dias; $i++) {
    $f = clone $fecha_inicio_dt;
    $f->modify("+$i day");
    $fechas_ocupadas[] = $f->format('Y-m-d');
}

try {
    $pdo->beginTransaction();

    // Verificar disponibilidad día por día
    foreach ($fechas_ocupadas as $fecha) {
        $stmt = $pdo->prepare("
            SELECT COUNT(*) 
            FROM ocupacion_hotel
            WHERE id_tipo = :id_tipo
              AND fecha = :fecha
        ");
        $stmt->execute([
            ':id_tipo' => $id_tipo,
            ':fecha' => $fecha
        ]);

        $ocupadas = $stmt->fetchColumn();

        // Obtener capacidad
        $capacidad = $pdo->prepare("
            SELECT capacidad_diaria 
            FROM tipo_habitacion 
            WHERE id_tipo = :id_tipo
        ");
        $capacidad->execute([':id_tipo' => $id_tipo]);
        $max = $capacidad->fetchColumn();

        if ($ocupadas >= $max) {
            $pdo->rollBack();
            header("Location: crear.php?error=no_disponible");
            exit;
        }
    }

    // Insertar reservación principal
    $stmt = $pdo->prepare("
        INSERT INTO reservacion_hotel 
        (id_dueno, id_tipo, fecha_inicio, dias, fecha_fin)
        VALUES (:id_dueno, :id_tipo, :fecha_inicio, :dias, :fecha_fin)
        RETURNING id_reservacion
    ");
    $stmt->execute([
        ':id_dueno' => $id_dueno,
        ':id_tipo' => $id_tipo,
        ':fecha_inicio' => $fecha_inicio,
        ':dias' => $dias,
        ':fecha_fin' => $fecha_fin
    ]);

    $id_reservacion = $stmt->fetchColumn();

    // Insertar ocupación por día
    $stmt_oc = $pdo->prepare("
        INSERT INTO ocupacion_hotel (id_tipo, fecha, id_reservacion)
        VALUES (:id_tipo, :fecha, :id_reservacion)
    ");

    foreach ($fechas_ocupadas as $fecha) {
        $stmt_oc->execute([
            ':id_tipo' => $id_tipo,
            ':fecha' => $fecha,
            ':id_reservacion' => $id_reservacion
        ]);
    }

    $pdo->commit();
    header("Location: ../public/dashboard.php?hotel_ok=1");
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    die("Error al reservar habitación");
}
