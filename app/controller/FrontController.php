<?php
require_once("LoginController.php");
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$login = new LoginController();
$jugadorController = new JugadorController();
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
        $nombre = $_POST['name'];
        $contra = $_POST['password'];
        $jugadorController->crearJugador($nombre, $contra);
        $login->volver();
        exit();
    } 
    if ($type === 'inicio') {
        $login->volver(); 
    } else {
        echo "Tipo de operación no válido";
    }
}
