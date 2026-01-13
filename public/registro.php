<?php
session_start();

if (isset($_SESSION['id_dueno'])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Registro - PAW RESORT</title>
</head>
<body>

<h2>Registro de nuevo dueño</h2>

<form method="POST" action="../actions/procesar_registro.php">
    <input type="text" name="nombre" placeholder="Nombre" required><br>
    <input type="text" name="apellido_paterno" placeholder="Apellido paterno" required><br>
    <input type="text" name="apellido_materno" placeholder="Apellido materno"><br>
    <input type="text" name="telefono" placeholder="Teléfono"><br>
    <input type="text" name="direccion" placeholder="Dirección"><br><br>

    <input type="email" name="correo" placeholder="Correo electrónico" required><br>
    <input type="password" name="contrasena" placeholder="Contraseña" required><br><br>

    <button type="submit">Registrarse</button>
</form>
<p>
    <a href="/paw_resort/index.php">← Volver al inicio</a>
</p>

<p>
    ¿Ya tienes cuenta?
    <a href="login.php">Inicia sesión aquí</a>
</p>
<?php if (isset($_GET['error'])): ?>
    <p style="color:red;">
        <?php
        if ($_GET['error'] === 'correo_existente') {
            echo "Ya existe un usuario con ese correo. Te recomendamos iniciar sesión.";
        } else {
            echo "Ocurrió un error al registrarte. Intenta de nuevo.";
        }
        ?>
    </p>
<?php endif; ?>


</body>
</html>
