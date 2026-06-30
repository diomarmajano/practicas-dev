<?php
session_start();

if (!$_SESSION['logueado']) {
    header("Location: ../index.php");
    exit();
}

if ($_SESSION['usuario'] !== 'tecnico') {
    header("Location: ../View/welcome.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <label> Registrar arreglo </label> </p>

    <label> Nombre del producto </label> </p>
    <input type="text" id="arreglo" name="arreglo" required><br><br>
    <label> Marca del Producto </label></p>
    <input type="text" id="marca" name="marca" required><br><br>
    <label> Fecha de ingreso: </label></p>
    <input type="text" id="fecha" name="fecha" required><br><br>
    <input type="submit" value="Registrar arreglo">
</body>
</html>