<?php
session_start();
require_once "../config/db.php";

$id_dueno = $_SESSION['id_dueno'];

$sql = "
INSERT INTO reservacion (fecha, id_servicio, id_horario, id_mascota, id_dueno)
VALUES (:fecha, :id_servicio, :id_horario, :id_mascota, :id_dueno)
";

$stmt = $pdo->prepare($sql);

try {
    $stmt->execute([
        ':fecha' => $_POST['fecha'],
        ':id_servicio' => $_POST['id_servicio'],
        ':id_horario' => $_POST['id_horario'],
        ':id_mascota' => $_POST['id_mascota'],
        ':id_dueno' => $id_dueno
    ]);

    header("Location: listar.php?ok=1");
    exit;

} catch (PDOException $e) {

    // Código 23505 = violación de UNIQUE
    if ($e->getCode() === '23505') {

        // Detectar si es por la mascota
        if (str_contains($e->getMessage(), 'uq_mascota_horario')) {
            header("Location: crear.php?error=mascota_ocupada");
            exit;
        }

        // Detectar si es por servicio lleno
        if (str_contains($e->getMessage(), 'uq_reservacion')) {
            header("Location: crear.php?error=horario_lleno");
            exit;
        }
    }

    // Error genérico
    header("Location: crear.php?error=desconocido");
    exit;
}

