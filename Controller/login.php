<?php 
class Login {

    public function iniciar() {

        // 1. Recibir datos (usamos ?? '' para evitar errores si vienen vacíos)
        $usuario = $_POST["username"] ?? '';
        $contrasena = $_POST["password"] ?? '';
        $tipo_rol = $_POST["tipo_rol"] ?? '';
        
        // Inicializamos el arreglo de errores
        $errores = [];

        // 2. Procesar y Validar
        if (empty($usuario)) {
            $errores[] = "El campo de usuario es obligatorio.";
        } elseif (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $usuario)) {
            $errores[] = "El usuario solo puede contener letras y espacios.";
        }
        
        $longitud_pass = strlen($contrasena);
        if (empty($contrasena)) {
            $errores[] = "El campo de contraseña es obligatorio.";
        } elseif ($longitud_pass < 8 || $longitud_pass > 12) {
            $errores[] = "La contraseña debe tener entre 8 y 12 caracteres. (Actual: $longitud_pass)";
        }

        // 3. Verificar Credenciales SOLO si no hay errores de validación previos
        if (empty($errores)) {
            $usuario_correcto = "admin";
            $contrasena_correcta = 12345678;
            
            $usuario_usercorrecto = "user";
            $contrasena_usercorrecta = 12345678;

            $usuario_tecnicocorrecto = "tecnico";
            $contrasena_tecnicocorrecta = 12345678;

            if ($usuario === $usuario_correcto && $contrasena == $contrasena_correcta) {
                // Guardamos un indicador en la sesión
                
                session_start();

                $_SESSION['logueado'] = true;
                $_SESSION['usuario'] = $usuario;
                $_SESSION['tipo_rol'] = $tipo_rol;

                header("Location: ../View/welcome.php");
                exit();
              } 
              elseif ($usuario === $usuario_usercorrecto && $contrasena == $contrasena_usercorrecta) {
                // Guardamos un indicador en la sesión
                
                session_start();

                $_SESSION['logueado'] = true;
                $_SESSION['usuario'] = $usuario;
                $_SESSION['tipo_rol'] = $tipo_rol;

                header("Location: ../View/welcome.php");
                exit();
              }
              elseif ($usuario === $usuario_tecnicocorrecto && $contrasena == $contrasena_tecnicocorrecta) {
                // Guardamos un indicador en la sesión
                
                session_start();

                $_SESSION['logueado'] = true;
                $_SESSION['usuario'] = $usuario;
                $_SESSION['tipo_rol'] = $tipo_rol;
                
                header("Location: ../View/welcome.php");
                exit();
              }
        } else {
            // 4. Mostrar los errores de validación si el formulario se llenó mal
            foreach ($errores as $error) {
                echo "<p style='color: red;'>- " . htmlspecialchars($error) . "</p>";
            }
            echo "<br><a href='index.php'>Volver al formulario</a>";
        }
    }

    public function logout(){
        session_abort();
        header("Location: ../index.php");
        exit();
        
    }
}
?>