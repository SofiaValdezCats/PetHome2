<?php

$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "pethome_login";

$conexion = new mysqli($host, $usuario, $contrasena, $base_datos);
$conexion->set_charset("utf8mb4");

if ($conexion->connect_error) {
    die("❌ Conexión fallida: ". $conexion->connect_error);
}
?>