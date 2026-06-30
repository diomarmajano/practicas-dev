<?php
session_start();

if (!$_SESSION['logueado']) {
    header("Location: ../index.php");
    exit();
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
</head>
<body>
    <h1>Bienvenido a tu app; <?php echo $_SESSION['usuario']; ?></h1>
    <a href="../View/view_user.php">Ir a pagina usuario</a> </p>
    <a href="../View/view_admin.php">Ir a pagina admin </a> </p>
    <a href="../View/view_tecnico.php">Ir a pagina tecnico</a>
    </p>
    </p>
    <a href="../index.php">Volver al inicio de sesion</a>
</body>
</html>

