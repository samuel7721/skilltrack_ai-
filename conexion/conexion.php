<?php
$conexion = new mysqli("localhost", "root", "", "skilltrack");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>