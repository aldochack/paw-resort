<?php
session_start();
require __DIR__ . "/../config/db.php";

$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];

$stmt = $pdo->prepare("
    SELECT u.id_dueno, u.contrasena_hash
    FROM usuario_login u
    WHERE u.correo = :correo
      AND u.activo = TRUE
");

$stmt->execute([':correo' => $correo]);
$usuario = $stmt->fetch();

if ($usuario && password_verify($contrasena, $usuario['contrasena_hash'])) {

    $_SESSION['id_dueno'] = $usuario['id_dueno'];

    header("Location: ../index.php");
    exit;

} else {
    echo "Correo o contraseña incorrectos";
}
