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

$sql = "INSERT INTO mascota (nombre, sexo, fecha_nacimiento, id_raza, id_dueno)
        VALUES (:nombre, :sexo, :fecha_nacimiento, :id_raza, :id_dueno)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':nombre' => $_POST['nombre'],
    ':sexo' => $_POST['sexo'],
    ':fecha_nacimiento' => $_POST['fecha_nacimiento'],
    ':id_raza' => $_POST['id_raza'],
    ':id_dueno' => $_SESSION['id_dueno']
]);

header("Location: listar.php");
exit;
