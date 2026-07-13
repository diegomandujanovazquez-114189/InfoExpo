<?php
require_once "funciones/validarSesion.php";
// Verificar de la url si hay valor a eliominar
$eliminado = isset($_GET["eliminado"]);
//Obtner y almacenar el tipo de errore 
$error = "";
if (isset($_GET["error"])) {
    $error = $_GET["error"];
}

require_once "conexion.php";

$sql = "SELECT
            v.IDVisitante,
            v.nombre,
            v.apellidos,
            v.correo,
            v.telefono,
            v.fechaNacimiento,
            v.IDRolVisitante,
            r.nombreRol
        FROM visitante v
        INNER JOIN rolvisitante r
            ON v.IDRolVisitante = r.IDRolVisitante
        ORDER BY v.IDVisitante ASC";

$resultado = $conexion->query($sql);
?>


<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <!-- Barra de navegacion (encabezado) -->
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

    <?php if ($eliminado) { ?>

        <div class="alert alert-success alert-dismissible fade show">

            El visitante fue eliminado correctamente.

            <button class="btn-close" data-bs-dismiss="alert">
            </button>

        </div>

    <?php } ?>

    <!-- Contenedor base -->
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


        <!-- Tabla -->
        <div class="card shadow mt-5">

            <div class="card-header bg-primary text-white">

                <h4 class="mb-0">
                    Asistentes registrados
                </h4>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover table-bordered align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nombre completo</th>
                                <th>Email</th>
                                <th>Telefono</th>
                                <th>Fecha de nacimiento</th>
                                <th>Categoría</th>
                                <th>Acciones</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php while ($fila = $resultado->fetch_assoc()) { ?>

                                <tr>
                                    <td><?= $fila["IDVisitante"] ?></td>
                                    <td>
                                        <?= $fila["nombre"] ?>
                                        <?= $fila["apellidos"] ?>
                                    </td>

                                    <td>
                                        <?= $fila["correo"] ?>
                                    </td>

                                    <td>
                                        <?= $fila["telefono"] ?>
                                    </td>

                                    <td>
                                        <?= date("d/m/Y", strtotime($fila["fechaNacimiento"])) ?>
                                    </td>

                                    <td>
                                        <?= $fila["nombreRol"] ?>
                                    </td>

                                    <td width="170">
                                        <!-- Obtner los datos del registro a editar y cargarlos en el form -->
                                        <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#modalEditar" onclick="cargarVisitante(
                                                <?= $fila['IDVisitante'] ?>,
                                                '<?= htmlspecialchars($fila['nombre'], ENT_QUOTES) ?>',
                                                '<?= htmlspecialchars($fila['apellidos'], ENT_QUOTES) ?>',
                                                '<?= htmlspecialchars($fila['correo'], ENT_QUOTES) ?>',
                                                '<?= $fila['telefono'] ?>',
                                                '<?= $fila['fechaNacimiento'] ?>',
                                                <?= $fila['IDRolVisitante'] ?>
                                            )">

                                            Editar

                                        </button>

                                        <!-- Eliminar (conusltamos el nombre y apellidos para mostrar al usuario) -->
                                        <button class="btn btn-danger btn-sm btnEliminar"
                                            data-id="<?= $fila["IDVisitante"] ?>"
                                            data-nombre="<?= htmlspecialchars($fila["nombre"] . " " . $fila["apellidos"]) ?>"
                                            data-bs-toggle="modal" data-bs-target="#modalEliminar">

                                            Eliminar

                                        </button>

                                    </td>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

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


        <!-- Ventana para actualizar registros -->
        <div class="modal fade" id="modalEditar" tabindex="-1">

            <div class="modal-dialog modal-lg">

                <div class="modal-content">

                    <form action="acciones/actualizarVisitante.php" method="POST">

                        <div class="modal-header bg-primary text-white">

                            <h5 class="modal-title">
                                Actualizar visitante
                            </h5>

                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal">

                            </button>

                        </div>

                        <div class="modal-body">

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <input type="hidden" id="editarID" name="IDVisitante">

                                    <label class="form-label">

                                        Nombre

                                    </label>

                                    <input type="text" name="nombre" class="form-control" id="editarNombre" required>

                                    <small id="mensajeEditarNombre" class="text-danger"></small>
                                    </small>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">

                                        Apellidos

                                    </label>

                                    <input type="text" name="apellidos" id="editarApellidos" class="form-control"
                                        required>

                                    <small id="mensajeEditarApellidos" class="text-danger"></small>
                                    </small>


                                </div>

                            </div>


                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Telefono
                                    </label>

                                    <input type="text" maxlength="10" name="telefono" id="editarTelefono"
                                        class="form-control" required>

                                    <small id="mensajeEditarTelefono" class="text-danger"></small>
                                    </small>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">

                                        Fecha de nacimiento

                                    </label>

                                    <input type="date" name="fechaNacimiento" id="editarFechaNacimiento"
                                        class="form-control" required>

                                    <small id="mensajeEditarFecha" class="text-danger"></small>
                                    </small>


                                </div>

                            </div>


                            <div class="mb-3">

                                <label class="form-label">
                                    Correo
                                </label>

                                <input type="email" name="correo" id="editarCorreo" class="form-control" required>

                                <small id="mensajeEditarCorreo" class="text-danger"></small>
                                </small>


                            </div>


                            <div class="row">

                                <div class="mb-3">

                                    <label class="form-label">
                                        Categoría
                                    </label>

                                    <select id="editarCategoria" name="IDRolVisitante" class="form-select" required>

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

                                    <small id="mensajeEditarCategoria" class="text-danger"></small>
                                    </small>

                                </div>

                            </div>

                        </div>

                        <div class="modal-footer">

                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">

                                Cancelar

                            </button>
                            <!-- Volver a colocar el desabilitado cuando agregue el nuevo archivo de validaciones -->
                            <button type="submit" id="btnEditar" class="btn btn-primary" disabled>

                                Guardar cambios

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


        <!-- Para el modal de eliminar -->
        <div class="modal fade" id="modalEliminar" tabindex="-1">

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content">

                    <div class="modal-header bg-danger text-white">

                        <h5 class="modal-title">
                            Confirmar eliminación
                        </h5>

                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal">
                        </button>

                    </div>

                    <div class="modal-body">

                        <p>
                            Está seguro de eliminar al visitante?
                        </p>
                        <strong id="nombreVisitante"></strong>

                    </div>

                    <div class="modal-footer">

                        <button class="btn btn-secondary" data-bs-dismiss="modal">
                            Cancelar
                        </button>

                        <a href="#" id="btnConfirmarEliminar" class="btn btn-danger">
                            Eliminar
                        </a>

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
        <script src="JS/dashboard.js"></script>
        <script src="JS/registroVisitantes.js"></script>
        <script src="JS/editarVisitante.js"></script>
</body>

</html>