<?php
session_start();

if (!$_SESSION['logueado']) {
    header("Location: ../index.php");
    exit();
}

if ($_SESSION['usuario'] !== 'user' && $_SESSION['usuario'] !== 'admin') {
    header("Location: ../View/welcome.php");
    exit();
}
if ($_SESSION['tipo_rol'] == 'user' && $_SESSION['tipo_rol'] == 'admin') {
    header("Location: ../View/welcome.php");
    exit();
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View User</title>
</head>
<body>
    VISTA USUARIO
    <label> Datos del usuario </label>
    <p>Nombre: <?php echo $_SESSION['usuario']; ?></p>
    <p>Correo electrónico: user@gmail.com</p>
    <p>Cantidad de reparaciones: 5 </p>
    <a href="../index.php">Volver al inicio de sesion</a>
</body>
</html>