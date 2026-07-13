<?php

session_start();

$mensaje = "";

if (isset($_GET["mensaje"])) {

    $mensaje = $_GET["mensaje"];

}

?>

<!doctype html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registro de usuario</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="row justify-content-center">

            <div class="col-md-6">

                <div class="card shadow">

                    <div class="card-header bg-primary text-white">

                        <h3 class="mb-0">

                            Registro de usuario

                        </h3>

                    </div>

                    <div class="card-body">

                        <form action="acciones/insertarUsuario.php" method="POST">

                            <div class="mb-3">

                                <label class="form-label">

                                    Nombre

                                </label>

                                <input type="text" name="nombre" id="nombreUsuario" class="form-control" required>
                                <small id="mensajeNombre" class="text-danger">
                                </small>


                            </div>

                            <div class="mb-3">

                                <label class="form-label">

                                    Correo

                                </label>

                                <input type="email" name="correo" id="correoUsuario" class="form-control" required>
                                <small id="mensajeCorreo" class="text-danger">
                                </small>



                            </div>

                            <div class="mb-4">

                                <label class="form-label">

                                    Contraseña

                                </label>

                                <input type="password" name="password" id="passwordUsuario" class="form-control" required>
                                <small id="mensajePassword" class="text-danger">
                                </small>


                            </div>

                            <div class="mb-4">

                                <label class="form-label">

                                    Repite tu contraseña

                                </label>

                                <input type="password" name="password" id="confirmarPassword" class="form-control" required>
                                <small id="mensajeConfirmarPassword" class="text-danger">
                                </small>


                            </div>

                            <div class="d-flex justify-content-between">

                                <a href="index.php" class="btn btn-secondary">

                                    Cancelar

                                </a>

                                <button class="btn btn-primary" id="botonRegistrar" disabled>

                                    Registrarme

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Modal -->

    <div class="modal fade" id="modalMensaje" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header bg-success text-white">

                    <h5 class="modal-title">

                        Registro exitoso

                    </h5>

                </div>

                <div class="modal-body">

                    <p id="textoModal"></p>

                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <?php if ($mensaje == "ok") { ?>

        <script>

            document.addEventListener("DOMContentLoaded", () => {

                document.getElementById("textoModal").textContent =
                    "El usuario fue registrado correctamente. Será redirigido al inicio.";

                let modal =
                    new bootstrap.Modal(document.getElementById("modalMensaje"));

                modal.show();

                setTimeout(() => {

                    window.location = "index.php";

                }, 2000);

            });

        </script>

    <?php } ?>

    <script src="JS/registroUsuario.js"></script>

</body>

</html>