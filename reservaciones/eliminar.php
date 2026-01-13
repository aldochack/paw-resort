<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once "../config/db.php";


if (!isset($_SESSION['id_dueno'])) {
    header("Location: ../public/login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: listar.php");
    exit;
}

$id_reservacion = $_GET['id'];
$id_dueno = $_SESSION['id_dueno'];

$sql = "
DELETE FROM reservacion
WHERE id_reservacion = :id_reservacion
  AND id_dueno = :id_dueno
";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':id_reservacion' => $id_reservacion,
    ':id_dueno' => $id_dueno
]);

header("Location: listar.php?eliminada=1");
exit;
