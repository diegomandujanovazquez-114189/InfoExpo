<?php

$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$baseDatos = "infoexpo";

$conexion = new mysqli($servidor, $usuario, $contrasena, $baseDatos);

if ($conexion->connect_errno) {
    die("Error al conectar con la base de datos: " . $conexion->connect_error);
}

?>