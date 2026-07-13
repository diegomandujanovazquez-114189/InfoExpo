<?php

require_once "../conexion.php";

$nombre = trim($_POST["nombre"]);
$correo = trim($_POST["correo"]);
$password = trim($_POST["password"]);

$idRol = 2;

if(empty($nombre) || empty($correo) || empty($password)
){
    header("Location: ../registroUsuario.php");
    exit();
}

$consulta = "SELECT ID
        FROM usuario
        WHERE correo=?";

$consultaPreparada = $conexion->prepare($consulta);
$consultaPreparada->bind_param("s",$correo);
$consultaPreparada->execute();
$resultado = $consultaPreparada->get_result();

if($resultado->num_rows>0){
    echo "El correo ya está registrado.";
    exit();
}

$passwordHash =
password_hash($password,PASSWORD_DEFAULT);

$consulta="INSERT INTO usuario
      (
        nombre,
        correo,
        password,
        ID_Rol
      )
      VALUES
      (
        ?,
        ?,
        ?,
        2
      )";

$consultaPreparada=$conexion->prepare($consulta);

$consultaPreparada->bind_param(
    "sss",
    $nombre,
    $correo,
    $passwordHash
);

$consultaPreparada->execute();

$consultaPreparada->close();

$conexion->close();

header("Location: ../registroUsuario.php?mensaje=ok");

exit();

?>