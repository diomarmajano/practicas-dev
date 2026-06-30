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

    <?php 
        $usuario= $_SESSION['usuario'];
        $n = "<a href=\"../View/view_user.php\">Ir a pagina usuario</a> </p>";

        $menu= match($usuario) {
            'user', => (function(){ echo "<a href=\"../View/view_user.php\">Ir a pagina usuario</a> </p>" ;})(),

            'admin' => (function() use ($n){ echo'<a href="../View/view_admin.php">Ir a pagina admin </a> </br>';})(),
            
            'tecnico' => (function(){ echo'<a href="../View/view_tecnico.php">Ir a pagina tecnico</a>';})()
        }
    ?> //croquer
    </p>
    </p>

    <form action="../routes.php" method="POST">
            <input type="hidden" name="flag" value="logout">
          <input type="submit" value="Cerrar">
    </form>

</body>
</html>
