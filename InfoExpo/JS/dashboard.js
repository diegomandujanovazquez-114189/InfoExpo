function cargarVisitante(
    id,
    nombre,
    apellidos,
    correo,
    telefono,
    fechaNacimiento,
    categoria
){

    document.getElementById("editarID").value = id;
    document.getElementById("editarNombre").value = nombre;
    document.getElementById("editarApellidos").value = apellidos;
    document.getElementById("editarCorreo").value = correo;
    document.getElementById("editarTelefono").value = telefono;
    document.getElementById("editarFechaNacimiento").value = fechaNacimiento;
    document.getElementById("editarCategoria").value = categoria;

}