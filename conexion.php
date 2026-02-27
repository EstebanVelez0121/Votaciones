<?php
$conexion = new mysqli("localhost", "root", "123456789", "votaciones");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>