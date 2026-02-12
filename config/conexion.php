<?php
$conexion = new mysqli("localhost", "root", "", "tecnolab_prueba");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>
