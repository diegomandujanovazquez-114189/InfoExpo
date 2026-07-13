// Elementos
document.addEventListener("DOMContentLoaded", () => {
const editarNombre = document.getElementById("editarNombre");
const apellidos = document.getElementById("editarApellidos");
const correo = document.getElementById("editarCorreo");
const telefono = document.getElementById("editarTelefono");
const fechaNacimiento = document.getElementById("editarFechaNacimiento");
const categoria = document.getElementById("editarCategoria");

const mensajeNombre = document.getElementById("mensajeEditarNombre");
const mensajeApellidos = document.getElementById("mensajeEditarApellidos");
const mensajeCorreo = document.getElementById("mensajeEditarCorreo");
const mensajeTelefono = document.getElementById("mensajeEditarTelefono");
const mensajeFecha = document.getElementById("mensajeEditarFecha");
const mensajeCategoria = document.getElementById("mensajeEditarCategoria");

const botonEditar = document.getElementById("btnEditar");

// Expresiones regulares
const regexTexto = /^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/;
const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const regexTelefono = /^[0-9]{10}$/;


// Eventos
editarNombre.addEventListener("input", validarFormulario);
apellidos.addEventListener("input", validarFormulario);
correo.addEventListener("input", validarFormulario);
telefono.addEventListener("input", validarFormulario);
fechaNacimiento.addEventListener("change", validarFormulario);
categoria.addEventListener("change", validarFormulario);



function validarFormulario() {

    let nombreValido = validarNombre();
    let apellidosValidos = validarApellidos();
    let correoValido = validarCorreo();
    let telefonoValido = validarTelefono();
    let fechaValida = validarFecha();
    let categoriaValida = validarCategoria();

    botonEditar.disabled = !(
        nombreValido &&
        apellidosValidos &&
        correoValido &&
        telefonoValido &&
        fechaValida &&
        categoriaValida
    );

}



function validarNombre() {

    let valor = editarNombre.value.trim();

    if (valor === "") {

        mensajeNombre.textContent = "Ingrese el editarNombre.";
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

    mensajeApellidos.textContent = "Apellidos válidos.";
    mensajeApellidos.className = "text-success";

    return true;

}



function validarCorreo() {

    let valor = correo.value.trim();

    if (valor === "") {

        mensajeCorreo.textContent = "Ingrese un correo electrónico.";
        mensajeCorreo.className = "text-danger";
        return false;

    }

    if (!regexCorreo.test(valor)) {

        mensajeCorreo.textContent = "Formato de correo inválido.";
        mensajeCorreo.className = "text-danger";
        return false;

    }

    mensajeCorreo.textContent = "Correo válido.";
    mensajeCorreo.className = "text-success";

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

        mensajeTelefono.textContent = "Debe contener exactamente 10 dígitos.";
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



function cargarVisitante(id, editarNombre, apellidos, correo, telefono, fechaNacimiento, categoria) {

    document.getElementById("editarID").value = id;
    document.getElementById("editarNombre").value = editarNombre;
    document.getElementById("editarApellidos").value = apellidos;
    document.getElementById("editarCorreo").value = correo;
    document.getElementById("editarTelefono").value = telefono;
    document.getElementById("editarFechaNacimiento").value = fechaNacimiento;
    document.getElementById("editarCategoria").value = categoria;

    validarFormulario();

}

});