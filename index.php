<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login APP</title>
</head>
<body>
    <h1>Login APP</h1>
    <form action="routes.php" method="post">

        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required><br><br>

        <input type="hidden" name="flag" value="login">
        
        <label> Tipo de rol:</label>
        <input type="text" id="tipo_rol" name="tipo_rol" required><br><br>

        <label for="password" name="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>

        <input type="submit" value="Login">

    </form>
</body>
</html>

<!-- POST = ENVIAR DATOS
GET = obtener datos
UPDATE = actualizar datos
DELETE = elimitar datos
PUT = Actualizar datos 
=== EVALUA RIGUROSAMENTE TANTO EL CODIGO Y EL TIPO DE DATO.-->