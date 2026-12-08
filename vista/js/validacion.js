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

// function validarRegistroProducto() {

//     // Nombre
//     if ($('#nombre').val().trim().length === 0) {
//         return false;
//     }

//     // // Categoría
//     // if ($('#idCategoria').val() === '') {
//     //     return false;
//     // }

//     // Descripción
//     if ($('#descripcion').val().trim().length === 0) {
//         return false;
//     }

//     // Imagen principal
//     const imagenPrincipal = $('#imagenPrincipal')[0].files;

//     if (imagenPrincipal.length === 0) {
//         return false;
//     }

//     // Imágenes adicionales: máximo cuatro seleccionadas
//     let cantidadImagenes = 0;

//     $('#contenedorCamposImagenes input[type="file"]').each(function () {
//         if (this.files.length > 0) {
//             cantidadImagenes++;
//         }
//     });

//     if (cantidadImagenes > 4) {
//         return false;
//     }

//     // Precio
//     const precio = $('#precioFinal').val();

//     if (precio === '' || !Number.isFinite(Number(precio)) || Number(precio) < 0) {
//         return false;
//     }

//     // Tiempo de producción
//     const tiempoProduccion = $('#tiempoProduccion').val();

//     if (
//         tiempoProduccion === '' ||
//         !Number.isFinite(Number(tiempoProduccion)) ||
//         Number(tiempoProduccion) < 0
//     ) {
//         return false;
//     }

//     // Disponibilidad
//     if ($('input[name="idEstadoProducto"]:checked').length === 0) {
//         return false;
//     }

//     // Stock
//     const stock = $('#stock').val();

//     if (
//         stock === '' ||
//         !Number.isInteger(Number(stock)) ||
//         Number(stock) < 0
//     ) {
//         return false;
//     }

//     return true;
// }


function validarRegistroProducto() {

    if ($('#nombre').val().trim().length == 0) {
        return false;
    }

    // if ($('#idCategoria').val().length == 0 || $('#idCategoria').val() == 0) {
    //     return false;
    // }

    if ($('#descripcion').val().trim().length == 0) {
        return false;
    }

    if ($('#imagenPrincipal').val().length == 0) {
        return false;
    }

    if ($('#precioFinal').val().trim().length == 0) {
        return false;
    }

    if ($('#tiempoProduccion').val().trim().length == 0) {
        return false;
    }

    // if ($('input[name="idEstadoProducto"]:checked').length == 0) {
    //     return false;
    // }

    if ($('#stock').val().trim().length == 0) {
        return false;
    }

    return true;
};
