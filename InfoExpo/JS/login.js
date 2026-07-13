//Para MI LOGIN (index)
//ID's elementos formularios
const correo = document.getElementById("correo");
const password = document.getElementById("password");
//ID's para mostra mensajes
const mensajeCorreo = document.getElementById("mensajeCorreo");
const mensajePassword = document.getElementById("mensajePassword");

const botonAcceder = document.getElementById("botonAcceder");

// Expersiones regukares
const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const regexMinuscula = /[a-z]/;
const regexNumero = /[0-9]/;


//Eventos
correo.addEventListener("input", validarFormulario);
password.addEventListener("input", validarFormulario);



function validarFormulario() {

    let correoValido = validarCorreo();
    let passwordValido = validarPassword();

    botonAcceder.disabled = !(correoValido && passwordValido);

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
        mensajePassword.textContent =
            "Ingrese una contraseña.";
        mensajePassword.className =
            "text-danger";
        return false;
    }

    if (valor.length < 8) {
        mensajePassword.textContent =
            "Debe contener al menos 8 caracteres.";
        mensajePassword.className =
            "text-danger";
        return false;
    }
    
    if (!regexMinuscula.test(valor)) {
        mensajePassword.textContent =
            "Debe contener al menos una letra minúscula.";
        mensajePassword.className =
            "text-danger";
        return false;
    }

    if (!regexNumero.test(valor)) {
        mensajePassword.textContent =
            "Debe contener al menos un número.";
        mensajePassword.className =
            "text-danger";
        return false;
    }

    mensajePassword.textContent =
        "Contraseña válida.";

    mensajePassword.className =
        "text-success";

    return true;
}