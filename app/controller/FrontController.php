<?php
require_once("LoginController.php");
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$login = new LoginController();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $type = $_POST['type'];
    if ($type === 'login') {
        $nombre = $_POST['nombre'];
        $contra = $_POST['contra'];
        $login->login($nombre, $contra);
    }
    if ($type === 'registro') {
        $login->registro();
    }
    if ($type === 'registrarse') {
    } else {
        echo "Tipo de operación no válido";
    }
}
