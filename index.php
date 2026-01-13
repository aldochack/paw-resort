<?php
session_start();

if (isset($_SESSION['id_dueno'])) {
    header("Location: public/dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>PAW RESORT</title>
</head>
<body>

<h1>PAW RESORT 🐶</h1>
<p>Hotel y servicios para tu mascota</p>

<a href="public/login.php">Iniciar sesión</a><br><br>
<a href="public/registro.php">Registrarse como nuevo dueño</a>

</body>
</html>
