<?php

session_start();

$error = "";
if (isset($_GET["error"])) {
    $error = $_GET["error"];
}

?>

<!doctype html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-10">

                <div class="header d-flex justify-content-between align-items-center">

                    <div class="d-flex align-items-center">

                        <i class="bi bi-collection-fill logo me-3"></i>

                        <img src="img/logo.png" alt="Logo de la empresa" width="50" height="30">


                    </div>

                    <h3 class="m-0 fw-bold text-primary">
                        InfoExpo
                    </h3>

                </div>

            </div>

        </div>


        <div class="row justify-content-center align-items-center mt-5">

            <div class="col-auto">

                <div class="tarjetaLogin">

                    <h2 class="text-center tituloLogin mb-5">
                        LOGIN
                    </h2>

                    <form action="acciones/login.php" method="POST" id="formLogin">

                        <div class="mb-4">

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-envelope-fill"></i>
                                </span>

                                <input type="email" class="form-control" id="correo" name="correo"
                                    placeholder="Correo electrónico" autocomplete="off">
                            </div>

                            <small class="text-danger" id="mensajeCorreo">
                            </small>

                        </div>

                        <div class="mb-4">

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-lock-fill"></i>
                                </span>

                                <input type="password" class="form-control" id="password" name="password"
                                    placeholder="Contraseña">
                            </div>

                            <small class="text-danger" id="mensajePassword">
                            </small>

                        </div>

                        <div id="mensajeGeneral" class="mb-3">
                        </div>


                        <div class="d-flex justify-content-between">

                            <a href="registroUsuario.php" class="btn btn-outline-primary btnPersonalizado">
                                Registrarse
                            </a>

                            <button type="submit" class="btn btn-primary btnPersonalizado" id="botonAcceder" disabled>
                                Acceder
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>


    <!-- Modal -->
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

                    <p id="textoModal">
                    </p>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                        Aceptar
                    </button>

                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="JS/login.js"></script>

    <!-- Verificar errores de datos faltantes y datos de sesion -->
    <?php if (!empty($error)) { ?>

        <script>

            document.addEventListener("DOMContentLoaded", () => {
                const texto = document.getElementById("textoModal");

                const modal = new bootstrap.Modal(document.getElementById("modalError"));

                switch ("<?php echo $error; ?>") {
                    case "campos":
                        texto.innerHTML =
                            "Todos los campos son obligatorios.";

                        break;

                    case "credenciales":
                        texto.innerHTML =
                            "Correo o contraseña incorrectos.";
                        break;

                    default:
                        texto.innerHTML =
                            "Ha ocurrido un error.";
                }

                modal.show();

                window.history.replaceState({}, document.title, "index.php");
            });

        </script>

    <?php } ?>


</body>

</html>