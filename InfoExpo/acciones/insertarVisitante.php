<?php

require_once "../conexion.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../dashboard.php");
    exit();
}

$nombre = trim($_POST["nombre"]);
$apellidos = trim($_POST["apellidos"]);
$correo = trim($_POST["correo"]);
$telefono = trim($_POST["telefono"]);
$fechaNacimiento = $_POST["fechaNacimiento"];
$password = $_POST["password"];
$confirmarPassword = $_POST["confirmarPassword"];
$rol = $_POST["IDRolVisitante"];


//Contras
if ($password !== $confirmarPassword) {
    header("Location: ../dashboard.php?error=password");
    exit();
}

$password = password_hash($password, PASSWORD_DEFAULT);

// Verificar coreo y telefono para que no se repitan en registros
$consultaCorTel = "SELECT correo, telefono
        FROM visitante
        WHERE correo = ?
        OR telefono = ?";

$consultaPreparada = $conexion->prepare($consultaCorTel);

$consultaPreparada->bind_param(
    "ss",
    $correo,
    $telefono
);

$consultaPreparada->execute();
$resultado = $consultaPreparada->get_result();


if ($resultado->num_rows > 0) {
    $registro = $resultado->fetch_assoc();
    if ($registro["correo"] == $correo) {
        header("Location: ../dashboard.php?error=correo");
        exit();
    }

    if ($registro["telefono"] == $telefono) {
        header("Location: ../dashboard.php?error=telefono");
        exit();
    }
}


$consultaInsercion = "INSERT INTO visitante
        (
            nombre,
            apellidos,
            correo,
            telefono,
            fechaNacimiento,
            password,
            IDRolVisitante
        )
        VALUES
        (?, ?, ?, ?, ?, ?, ?)";

$conPrepInsercion = $conexion->prepare($consultaInsercion);

$conPrepInsercion->bind_param(
    "ssssssi",
    $nombre,
    $apellidos,
    $correo,
    $telefono,
    $fechaNacimiento,
    $password,
    $rol
);

$conPrepInsercion->execute();
$conPrepInsercion->close();
$conexion->close();
header("Location: logout.php");
exit();

?>