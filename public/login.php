<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once "../config/db.php";

if (isset($_SESSION['id_dueno'])) {
    header("Location: dashboard.php");
    exit;
}
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $correo = $_POST['correo'];
    $password = $_POST['password'];

    $sql = "SELECT u.id_usuario, u.contrasena_hash, u.id_dueno
            FROM usuario_login u
            WHERE u.correo = :correo";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':correo' => $correo]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($password, $usuario['contrasena_hash'])) {

        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['id_dueno'] = $usuario['id_dueno'];

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Correo o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - PAW RESORT</title>
</head>
<body>

<h2>Iniciar sesión</h2>

<?php if ($error): ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>

<?php if (isset($_GET['registro']) && $_GET['registro'] === 'ok'): ?>
    <p style="color:green;">
        Registro exitoso. Ahora puedes iniciar sesión.
    </p>
<?php endif; ?>


<form method="POST">
    <label>Correo:</label><br>
    <input type="email" name="correo" required><br><br>

    <label>Contraseña:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Ingresar</button>

</form>
    <p>
    <a href="/paw_resort/index.php">← Volver al inicio</a>
    </p>

</body>
</html>
