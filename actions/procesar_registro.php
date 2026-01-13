<?php
require __DIR__ . "/../config/db.php";

ini_set('display_errors', 1);
error_reporting(E_ALL);

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        INSERT INTO dueno (nombre, apellido_paterno, apellido_materno, telefono, direccion)
        VALUES (:nombre, :ap, :am, :telefono, :direccion)
        RETURNING id_dueno
    ");

    $stmt->execute([
        ':nombre' => $_POST['nombre'],
        ':ap' => $_POST['apellido_paterno'],
        ':am' => $_POST['apellido_materno'],
        ':telefono' => $_POST['telefono'],
        ':direccion' => $_POST['direccion']
    ]);

    $id_dueno = $stmt->fetchColumn();

    if (!$id_dueno) {
        throw new Exception("No se generó id_dueno");
    }

    $hash = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("
        INSERT INTO usuario_login (correo, contrasena_hash, id_dueno)
        VALUES (:correo, :hash, :id)
    ");

    $stmt->execute([
        ':correo' => $_POST['correo'],
        ':hash' => $hash,
        ':id' => $id_dueno
    ]);

    $pdo->commit();

    // 👉 REDIRECCIÓN CORRECTA
    header("Location: ../public/login.php?registro=ok");
    exit;

} catch (Exception $e) {
    $pdo->rollBack();

    // Código 23505 = violación de UNIQUE
    if ($e->getCode() === '23505') {
        header("Location: ../public/registro.php?error=correo_existente");
        exit;
    }

    // Cualquier otro error
    header("Location: ../public/registro.php?error=general");
    exit;
}

