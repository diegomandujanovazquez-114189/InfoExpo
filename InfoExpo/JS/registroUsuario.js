const nombre = document.getElementById("nombreUsuario");
const correo = document.getElementById("correoUsuario");
const password = document.getElementById("passwordUsuario");
const confirmarPassword = document.getElementById("confirmarPassword");

const mensajeNombre = document.getElementById("mensajeNombre");
const mensajeCorreo = document.getElementById("mensajeCorreo");
const mensajePassword = document.getElementById("mensajePassword");
const mensajeConfirmarPassword = document.getElementById("mensajeConfirmarPassword");

const botonGuardar = document.getElementById("botonRegistrar");

const regexTexto = /^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/;
const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const regexMinuscula = /[a-z]/;
const regexNumero = /[0-9]/;

nombre.addEventListener("input", validarFormulario);
correo.addEventListener("input", validarFormulario);
password.addEventListener("input", validarFormulario);
confirmarPassword.addEventListener("input", validarFormulario);

function validarFormulario() {
    let nombreValido = validarNombre();
    let correoValido = validarCorreo();
    let passwordValido = validarPassword();
    let confirmarValido = validarConfirmarPassword();

    
    botonGuardar.disabled = !(
        nombreValido &&
        correoValido &&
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