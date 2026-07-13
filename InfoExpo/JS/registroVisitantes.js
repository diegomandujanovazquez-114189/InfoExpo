// Los ID
const nombre = document.getElementById("nombre");
const apellidos = document.getElementById("apellidos");
const correo = document.getElementById("correoVisitante");
const telefono = document.getElementById("telefono");
const fechaNacimiento = document.getElementById("fechaNacimiento");
const categoria = document.getElementById("categoria");
const password = document.getElementById("passwordVisitante");
const confirmarPassword = document.getElementById("confirmarPassword");

// Los mensjaes
const mensajeNombre = document.getElementById("mensajeNombre");
const mensajeApellidos = document.getElementById("mensajeApellidos");
const mensajeCorreo = document.getElementById("mensajeCorreo");
const mensajeTelefono = document.getElementById("mensajeTelefono");
const mensajeFecha = document.getElementById("mensajeFecha");
const mensajeCategoria = document.getElementById("mensajeCategoria");
const mensajePassword = document.getElementById("mensajePassword");
const mensajeConfirmarPassword = document.getElementById("mensajeConfirmarPassword");
const botonGuardar = document.getElementById("btnGuardar");

// Expresiones regulares (muy chidas --> nota: investigar a fondo las estructuras y como funcionan correctamente)
const regexTexto = /^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/;
const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const regexTelefono = /^[0-9]{10}$/;
const regexMinuscula = /[a-z]/;
const regexNumero = /[0-9]/;

// Eventos
nombre.addEventListener("input", validarFormulario);
apellidos.addEventListener("input", validarFormulario);
correo.addEventListener("input", validarFormulario);
telefono.addEventListener("input", validarFormulario);
fechaNacimiento.addEventListener("change", validarFormulario);
categoria.addEventListener("change", validarFormulario);
password.addEventListener("input", validarFormulario);
confirmarPassword.addEventListener("input", validarFormulario);


function validarFormulario() {

    let nombreValido = validarNombre();
    let apellidosValidos = validarApellidos();
    let correoValido = validarCorreo();
    let telefonoValido = validarTelefono();
    let fechaValida = validarFecha();
    let categoriaValida = validarCategoria();
    let passwordValido = validarPassword();
    let confirmarValido = validarConfirmarPassword();

    botonGuardar.disabled = !(
        nombreValido &&
        apellidosValidos &&
        correoValido &&
        telefonoValido &&
        fechaValida &&
        categoriaValida &&
        passwordValido &&
        confirmarValido
    );

}


function validarNombre() {

    let valor = nombre.value.trim();

    if (valor === "") {
        mensajeNombre.textContent = "Ingrese el nombre.";
        mensajeNombre.className = "text-danger";
        return false;
    }

    if (valor.length < 3) {
        mensajeNombre.textContent = "Debe contener al menos 3 caracteres.";
        mensajeNombre.className = "text-danger";
        return false;
    }

    if (!regexTexto.test(valor)) {
        mensajeNombre.textContent = "Solo se permiten letras.";
        mensajeNombre.className = "text-danger";
        return false;
    }

    mensajeNombre.textContent = "Nombre válido.";
    mensajeNombre.className = "text-success";

    return true;

}


function validarApellidos() {

    let valor = apellidos.value.trim();

    if (valor === "") {
        mensajeApellidos.textContent = "Ingrese los apellidos.";
        mensajeApellidos.className = "text-danger";
        return false;
    }

    if (valor.length < 3) {
        mensajeApellidos.textContent = "Debe contener al menos 3 caracteres.";
        mensajeApellidos.className = "text-danger";
        return false;
    }

    if (!regexTexto.test(valor)) {
        mensajeApellidos.textContent = "Solo se permiten letras.";
        mensajeApellidos.className = "text-danger";
        return false;
    }

    mensajeApellidos.textContent = "Apellido válido.";
    mensajeApellidos.className = "text-success";

    return true;

}


function validarCorreo() {

    let valor = correo.value.trim();

    if (valor === "") {
        mensajeCorreo.textContent =
            "Ingrese un correo electrónico.";
        mensajeCorreo.className =
            "text-danger";
        return false;

    }

    if (!regexCorreo.test(valor)) {
        mensajeCorreo.textContent =
            "Formato de correo inválido.";
        mensajeCorreo.className =
            "text-danger";
        return false;

    }

    mensajeCorreo.textContent =
        "Correo válido.";
    mensajeCorreo.className =
        "text-success";

    return true;

}


function validarTelefono() {

    let valor = telefono.value.trim();

    if (valor === "") {
        mensajeTelefono.textContent = "Ingrese un teléfono.";
        mensajeTelefono.className = "text-danger";
        return false;
    }

    if (!regexTelefono.test(valor)) {
        mensajeTelefono.textContent = "Debe contener exactamente 10 dígitos (solo números).";
        mensajeTelefono.className = "text-danger";
        return false;
    }

    mensajeTelefono.textContent = "Teléfono válido.";
    mensajeTelefono.className = "text-success";

    return true;

}


function validarFecha() {

    if (fechaNacimiento.value === "") {
        mensajeFecha.textContent = "Seleccione una fecha.";
        mensajeFecha.className = "text-danger";
        return false;
    }

    let hoy = new Date();
    let fecha = new Date(fechaNacimiento.value);
    if (fecha > hoy) {
        mensajeFecha.textContent = "La fecha no puede ser futura.";
        mensajeFecha.className = "text-danger";
        return false;
    }

    mensajeFecha.textContent = "Fecha válida.";
    mensajeFecha.className = "text-success";

    return true;

}


function validarCategoria() {

    if (categoria.value === "") {
        mensajeCategoria.textContent = "Seleccione una categoría.";
        mensajeCategoria.className = "text-danger";
        return false;
    }

    mensajeCategoria.textContent = "Categoría válida.";
    mensajeCategoria.className = "text-success";

    return true;
}


function validarPassword() {

    let valor = password.value;

    if (valor === "") {
        mensajePassword.textContent = "Ingrese una contraseña.";
        mensajePassword.className = "text-danger";
        return false;
    }

    if (valor.length < 8) {
        mensajePassword.textContent = "Debe contener al menos 8 caracteres.";
        mensajePassword.className = "text-danger";
        return false;
    }

    if (!regexMinuscula.test(valor)) {
        mensajePassword.textContent = "Debe contener una letra minúscula.";
        mensajePassword.className = "text-danger";
        return false;
    }

    if (!regexNumero.test(valor)) {
        mensajePassword.textContent = "Debe contener un número.";
        mensajePassword.className = "text-danger";
        return false;
    }

    mensajePassword.textContent = "Contraseña válida.";
    mensajePassword.className = "text-success";

    return true;

}


function validarConfirmarPassword() {

    let valor = confirmarPassword.value;
    if (valor === "") {

        mensajeConfirmarPassword.textContent =
            "Confirme la contraseña.";
        mensajeConfirmarPassword.className =
            "text-danger";
        return false;
    }

    if (valor !== password.value) {

        mensajeConfirmarPassword.textContent =
            "Las contraseñas no coinciden.";
        mensajeConfirmarPassword.className =
            "text-danger";

        return false;
    }

    mensajeConfirmarPassword.textContent =
        "Las contraseñas coinciden.";

    mensajeConfirmarPassword.className =
        "text-success";

    return true;

}



// Para la ventana (modal) de eliminar
const botonesEliminar =
    document.querySelectorAll(".btnEliminar");
const nombreVisitante =
    document.getElementById("nombreVisitante");
const btnConfirmarEliminar =
    document.getElementById("btnConfirmarEliminar");

botonesEliminar.forEach(boton => {

    boton.addEventListener("click", () => {
        const id = boton.dataset.id;
        const nombre = boton.dataset.nombre;
        nombreVisitante.textContent = nombre;
        btnConfirmarEliminar.href = "acciones/eliminarVisitante.php?id=" + id;
    });
});
