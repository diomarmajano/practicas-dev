<?php
session_start();

if (!$_SESSION["logueado"]){
    header("Location: ../index.php");
    exit();
}

if ($_SESSION['usuario'] !== 'tecnico' && $_SESSION['usuario'] !== 'admin') {
    header("Location: ../View/welcome.php");
    exit();
}
if ($_SESSION['tipo_rol'] == 'tecnico' && $_SESSION['tipo_rol'] == 'admin') {
    header("Location: ../View/welcome.php");
    exit();
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VIEW TECNICO</title>
</head>
<body>
    <a href="../View/view_registroarreglo.php">Registrar arreglo</a> </p>
    <a href="../index.php">Volver al inicio de sesion</a>
</body>
</html>