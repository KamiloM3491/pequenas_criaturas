function obtenerParametroporGet(name) {
    name = name.replace(/[\[]/, "\\[").replace(/[\]]/, "\\]");
    var regex = new RegExp("[\\?&]" + name + "=([^&#]*)"),
        results = regex.exec(location.search);
    return results === null ? "" : decodeURIComponent(results[1].replace(/\+/g, " "));
}

function validarInicioSesion() {
    if ($('#correo').val().trim().length == 0) {
        return false;
    }

    if ($('#contrasena').val().trim().length == 0) {
        return false;
    }

    return true;
}


function validarRegistroUsuario() {
    if ($('#nombre').val().trim().length == 0) {
        return false;
    }

    if ($('#apellido').val().trim().length == 0) {
        return false;
    }

    if ($('#correo').val().trim().length == 0) {
        return false;
    }

    if ($('#contrasena').val().trim().length == 0) {
        return false;
    }

    if ($('#telefono').val().trim().length == 0) {
        return false;
    }

    if ($('#direccion').val().trim().length == 0) {
        return false;
    }

    return true;
}
