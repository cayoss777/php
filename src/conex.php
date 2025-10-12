<?php
$conexion = new mysqli("mysql", "root", "root", "bduno");

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

//echo "¡Conexión exitosa a MySQL desde PHP!";
?>
