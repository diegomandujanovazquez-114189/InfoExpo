<?php

session_start();

require_once "../conexion.php";

// Verificar que se envio el formulario
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../index.php");
    exit();
}


$correo = trim($_POST["correo"]);
$password = trim($_POST["password"]);

// Validar campos vacios
if (empty($correo) || empty($password)) {
    header("Location: ../index.php?error=campos");
    exit();
}


$consulta = "SELECT
            ID,
            nombre,
            correo,
            password,
            ID_Rol
        FROM usuario
        WHERE correo = ?";

$conPrepBusqueda = $conexion->prepare($consulta);
$conPrepBusqueda->bind_param("s", $correo);
$conPrepBusqueda->execute();

$resultado = $conPrepBusqueda->get_result();


if ($resultado->num_rows == 0) {
    header("Location: ../index.php?error=credenciales");
    exit();
}

$usuario = $resultado->fetch_assoc();

// Comparar contraseña
if (!password_verify($password, $usuario["password"])) {
    header("Location: ../index.php?error=credenciales");
    exit();
}

// Crear variables de sesión
$_SESSION["ID"] = $usuario["ID"];
$_SESSION["nombre"] = $usuario["nombre"];
$_SESSION["correo"] = $usuario["correo"];
$_SESSION["ID_Rol"] = $usuario["ID_Rol"];

// Redireccionar para cada rol
if ($usuario["ID_Rol"] == 1) {
    header("Location: ../dashboard.php");
} else {
    header("Location: ../dashboardUsuario.php");
}

exit();

?>