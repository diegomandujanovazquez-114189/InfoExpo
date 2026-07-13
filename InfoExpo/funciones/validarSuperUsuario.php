<?php

require_once "validarSesion.php";

if ($_SESSION["ID_Rol"] != 1) {

    $_SESSION["error"] = "No tiene permisos para acceder.";

    header("Location: dashboardUsuario.php");
    exit();

}

?>