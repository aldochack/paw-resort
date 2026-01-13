<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once "../config/db.php";

if (!isset($_SESSION['id_dueno'])) {
    header("Location: ../public/login.php");
    exit;
}

if (!isset($_POST['id_mascota'], $_POST['necesita_cuidados'])) {
    header("Location: listar.php");
    exit;
}

$id_mascota = $_POST['id_mascota'];
$necesita_cuidados = ($_POST['necesita_cuidados'] === '1') ? true : false;
$descripcion = null;

if ($necesita_cuidados) {
    $descripcion = trim($_POST['descripcion_cuidados'] ?? '');
    if ($descripcion === '') {
        die("Debe describir los cuidados médicos.");
    }
}

$vacunas = $_POST['vacunas'] ?? [];

try {
    // Verificar si ya existen datos médicos
$stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM datos_medicos 
    WHERE id_mascota = :id_mascota
");
$stmt->execute([':id_mascota' => $id_mascota]);
$existe = $stmt->fetchColumn() > 0;

    $pdo->beginTransaction();

    if ($existe) {
    // UPDATE
    $stmt = $pdo->prepare("
        UPDATE datos_medicos
        SET necesita_cuidados = :necesita,
            descripcion_cuidados = :descripcion
        WHERE id_mascota = :id_mascota
    ");
} else {
    // INSERT
    $stmt = $pdo->prepare("
        INSERT INTO datos_medicos (id_mascota, necesita_cuidados, descripcion_cuidados)
        VALUES (:id_mascota, :necesita, :descripcion)
    ");
}

$stmt->execute([
    ':id_mascota' => $id_mascota,
    ':necesita' => $necesita_cuidados ? 'true' : 'false',
    ':descripcion' => $descripcion
]);
    // Borrar vacunas anteriores
$stmt = $pdo->prepare("
    DELETE FROM mascota_vacuna
    WHERE id_mascota = :id_mascota
");
$stmt->execute([':id_mascota' => $id_mascota]);



    // Insertar vacunas
    if (!empty($vacunas)) {
        $stmtVacuna = $pdo->prepare("
            INSERT INTO mascota_vacuna (id_mascota, id_vacuna)
            VALUES (:id_mascota, :id_vacuna)
        ");

        foreach ($vacunas as $id_vacuna) {
            $stmtVacuna->execute([
                ':id_mascota' => $id_mascota,
                ':id_vacuna' => $id_vacuna
            ]);
        }
    }

    $pdo->commit();

    header("Location: listar.php?ok=medicos_guardados");
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    die("Error al guardar los registros médicos: " . $e->getMessage());
}
