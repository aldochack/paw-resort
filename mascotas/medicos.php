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

if (!isset($_GET['id_mascota'])) {
    header("Location: listar.php");
    exit;
}

$id_mascota = $_GET['id_mascota'];

// Verificar si existen datos médicos para esta mascota
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM datos_medicos
    WHERE id_mascota = :id_mascota
");
$stmt->execute([':id_mascota' => $id_mascota]);

$tiene_registros = $stmt->fetchColumn();

// Redirigir según el caso
if ($tiene_registros > 0) {
    header("Location: medicos_ver.php?id_mascota=$id_mascota");
} else {
    header("Location: medicos_form.php?id_mascota=$id_mascota");
}
exit;
