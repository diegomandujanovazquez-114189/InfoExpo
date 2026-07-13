<?php
require_once "funciones/validarSesion.php";

//Obtner y almacenar el tipo de errore 
$error = "";
if (isset($_GET["error"])) {
    $error = $_GET["error"];
}

require_once "conexion.php";

?>

<!doctype html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">

        <div class="container">

            <a class="navbar-brand" href="#">
                InfoExpo
            </a>

            <div class="ms-auto">

                <span class="text-white me-3">
                    <?php echo $_SESSION["nombre"]; ?>
                </span>

                <a href="acciones/logout.php" class="btn btn-danger">
                    Cerrar sesión
                </a>

            </div>

        </div>

    </nav>
    <!-- Contenedor de la bienvenida al mundo -->
    <div class="container mt-5">

        <div class="card shadow">

            <div class="card-body text-center">

                <h2>
                    Bienvenido <?php echo $_SESSION["nombre"]; ?>
                </h2>

                <p> Como usuario que no es administrador (Super Usuario) solo puedes insertar nuevos visitantes

            </div>
        </div>

    </div>

    <!-- Contenedor del boton de registrar -->
    <div class="container mt-5">

        <div class="row g-4">

            <div class="col-md-4">
                <!-- Tarjeta para abrir campos de registro -->
                <div class="card shadow">

                    <div class="card-body text-center">

                        <h5 class="card-title">
                            Registro de visitantes
                        </h5>

                        <p class="card-text">
                            Registrar nuevos visitantes.
                        </p>

                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalRegistrar">
                            Registrar
                        </button>

                    </div>

                </div>

            </div>

        </div>


        <!-- Ventana para regisytro -->
        <div class="modal fade" id="modalRegistrar" tabindex="-1">

            <div class="modal-dialog modal-lg">

                <div class="modal-content">

                    <form action="acciones/insertarVisitante.php" method="POST">

                        <div class="modal-header bg-primary text-white">

                            <h5 class="modal-title">
                                Registrar visitante
                            </h5>

                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal">

                            </button>

                        </div>

                        <div class="modal-body">

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">

                                        Nombre

                                    </label>

                                    <input type="text" name="nombre" class="form-control" id="nombre" required>

                                    <small id="mensajeNombre" class="text-danger">
                                    </small>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">

                                        Apellidos

                                    </label>

                                    <input type="text" name="apellidos" id="apellidos" class="form-control" required>

                                    <small id="mensajeApellidos" class="text-danger">
                                    </small>


                                </div>

                            </div>


                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">

                                        Teléfono

                                    </label>

                                    <input type="text" maxlength="10" name="telefono" id="telefono" class="form-control"
                                        required>

                                    <small id="mensajeTelefono" class="text-danger">
                                    </small>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">

                                        Fecha de nacimiento

                                    </label>

                                    <input type="date" name="fechaNacimiento" id="fechaNacimiento" class="form-control"
                                        required>

                                    <small id="mensajeFecha" class="text-danger">
                                    </small>


                                </div>

                            </div>


                            <div class="mb-3">

                                <label class="form-label">

                                    Correo

                                </label>

                                <input type="email" name="correo" id="correoVisitante" class="form-control" required>

                                <small id="mensajeCorreo" class="text-danger">
                                </small>


                            </div>

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">

                                        Contraseña

                                    </label>

                                    <input type="password" id="passwordVisitante" name="password" class="form-control"
                                        required>

                                    <small id="mensajePassword" class="text-danger">
                                    </small>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">

                                        Confirmar contraseña

                                    </label>

                                    <input type="password" id="confirmarPassword" name="confirmarPassword"
                                        class="form-control" required>

                                    <small id="mensajeConfirmarPassword" class="text-danger">
                                    </small>

                                </div>

                            </div>


                            <div class="row">

                                <div class="mb-3">

                                    <label class="form-label">

                                        Categoría

                                    </label>

                                    <select id="categoria" name="IDRolVisitante" class="form-select" required>

                                        <option value="">

                                            Seleccione

                                        </option>

                                        <?php

                                        $roles = $conexion->query("SELECT * FROM rolvisitante");

                                        while ($rol = $roles->fetch_assoc()) {

                                            ?>

                                            <option value="<?= $rol["IDRolVisitante"] ?>">

                                                <?= htmlspecialchars($rol["nombreRol"]) ?>

                                            </option>

                                        <?php } ?>

                                    </select>

                                    <small id="mensajeCategoria" class="text-danger">
                                    </small>

                                </div>

                            </div>

                        </div>

                        <div class="modal-footer">

                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">

                                Cancelar

                            </button>

                            <button type="submit" id="btnGuardar" disabled class="btn btn-primary">

                                Guardar

                            </button>

                        </div>

                    </form>

                </div>

            </div>


        </div>

        <!--Para el modal de erorres -->
        <div class="modal fade" id="modalError" tabindex="-1">

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content">

                    <div class="modal-header bg-danger text-white">

                        <h5 class="modal-title">
                            Error
                        </h5>

                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal">

                        </button>

                    </div>

                    <div class="modal-body">
                        <p id="textoModal"></p>
                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                            Aceptar
                        </button>

                    </div>

                </div>

            </div>

        </div>
    </div>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <!-- En el casio de haber correo o telefono que se repita antes de insertar -->
        <?php if (!empty($error)) { ?>


            <!-- Para los correos unicos y telefonos unicos -->
            <script>
                //Asegurarnos que el script se cargue cuando el doc este listo
                document.addEventListener("DOMContentLoaded", () => {

                    const texto = document.getElementById("textoModal");
                    const modal = new bootstrap.Modal(document.getElementById("modalError"));

                    // Case para mostrar el error en base al error que indique la url
                    switch ("<?= $error ?>") {

                        case "correo":
                            texto.innerHTML =
                                "El correo electronico ya se encuentra registrado.";
                            break;

                        case "telefono":
                            texto.innerHTML =
                                "El número telefonico ya se encuentra registrado.";
                            break;

                        default:
                            texto.innerHTML =
                                "Ha ocurrido un error.";
                    }

                    modal.show();
                    // Nota --> Investigfar mas sobre los histroiales del navegador y el cambio de estados para la url
                    window.history.replaceState({}, document.title, "dashboard.php");

                });

            </script>

        <?php } ?>
        
        <script src="JS/registroVisitantes.js"></script>
        <script src="JS/editarVisitante.js"></script>

</body>

</html>