<?php
require_once("Controller/login.php");
$validar = new Login();

$validar_login = $_POST['flag'];


$rutas = match($validar_login){
    'login' => $validar->iniciar(),

    'logout' => $validar->logout(),

}; 