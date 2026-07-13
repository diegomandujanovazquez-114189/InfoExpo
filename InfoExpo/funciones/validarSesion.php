<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["ID"])) {

    $_SESSION["error"] = "Debe iniciar sesión.";

    header("Location: index.php");
    exit();

}

?>