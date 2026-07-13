<?php

require_once "../funciones/validarSuperUsuario.php";
require_once "../conexion.php";

$id = $_POST["IDVisitante"];
$nombre = trim($_POST["nombre"]);
$apellidos = trim($_POST["apellidos"]);
$correo = trim($_POST["correo"]);
$telefono = trim($_POST["telefono"]);
$fechaNacimiento = $_POST["fechaNacimiento"];
$categoria = $_POST["IDRolVisitante"];

$consulta = "UPDATE visitante
        SET
            nombre=?,
            apellidos=?,
            correo=?,
            telefono=?,
            fechaNacimiento=?,
            IDRolVisitante=?
        WHERE IDVisitante=?";

$consultaPreparada = $conexion->prepare($consulta);

$consultaPreparada->bind_param(
    "sssssii",
    $nombre,
    $apellidos,
    $correo,
    $telefono,
    $fechaNacimiento,
    $categoria,
    $id
);

$consultaPreparada->execute();
$consultaPreparada->close();

header("Location: ../dashboard.php");
exit();

?>