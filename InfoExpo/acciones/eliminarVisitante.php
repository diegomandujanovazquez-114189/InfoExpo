<?php

require_once "../funciones/validarSuperUsuario.php";
require_once "../conexion.php";

if (!isset($_GET["id"])) {
    header("Location: ../dashboard.php");
    exit();
}

$id = intval($_GET["id"]);

$consulta = "DELETE FROM visitante
            WHERE IDVisitante = ?";

$consultaPreparada = $conexion->prepare($consulta);
$consultaPreparada->bind_param("i", $id);
$consultaPreparada->execute();

$consultaPreparada->close();
$conexion->close();

header("Location: ../dashboard.php");

exit();