<h1>listar Clientes</h1>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Consulta y administración de productos de Pequeñas Criaturas">

    <link rel="shortcut icon" href="<?= RECURSOS_IMG_MARCA . '/logo.png' ?>" type="image/x-icon">
    <link rel="stylesheet" href="<?= RECURSOS_CSS . '/bootstrap.css' ?>">
    <link rel="stylesheet" href="<?= RECURSOS_CSS . '/all.css' ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="<?= RECURSOS_CSS . '/estilos_admin.css' ?>">

    <title>Regstrar producto - Pequeñas Criaturas</title>
</head>

<body class="admin-body">

<?php if (isset($_SESSION['usuario']) && $_SESSION['usuario']->getIdRol() == 1): ?>

<div class="admin-layout" id="inicio">

    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-logo">
            <img src="<?= RECURSOS_IMG_MARCA . '/logo.png' ?>" alt="Pequeñas Criaturas">
        </div>

        <nav class="sidebar-navigation">
            <a href="<?= PRINCIPAL_ADMIN['url'] ?>" class="sidebar-link">
                <i class="fas fa-house"></i>
                <span>Dashboard</span>
            </a>

            <a href="<?= LISTAR_PRODUCTOS['url'] ?>" class="sidebar-link active">
                <i class="fas fa-box-open"></i>
                <span>Gestión de productos</span>
            </a>

            <a href="<?= VISTA_CALCULAR_COSTOS['url'] ?>" class="sidebar-link">
                <i class="fas fa-calculator"></i>
                <span>Calculadora de costos</span>
            </a>

            <a href="<?= VISTA_GESTION_PEDIDOS['url'] ?>" class="sidebar-link">
                <i class="fas fa-cart-shopping"></i>
                <span>Gestión de pedidos</span>
            </a>

            <a href="<?= VISTA_GENERAR_REPORTES['url'] ?>" class="sidebar-link">
                <i class="fas fa-chart-column"></i>
                <span>Reportes</span>
            </a>

            <a href="#configuracion" class="sidebar-link">
                <i class="fas fa-gear"></i>
                <span>Configuración</span>
            </a>
        </nav>

        <div class="sidebar-decoration">
            <img src="<?= RECURSOS_IMG_MARCA . '/producto.png' ?>" alt="Decoración de Pequeñas Criaturas">
            <div class="sidebar-message">
                <i class="fas fa-heart"></i>
                <p>Hecho a mano con amor en Colombia</p>
                <span>♡</span>
            </div>
        </div>
    </aside>

    <main class="admin-main">

        <header class="admin-header">
            <button type="button" class="mobile-menu-button" id="menuToggle" aria-label="Abrir menú">
                <i class="fas fa-bars"></i>
            </button>

            <div class="header-title">Panel administrativo</div>

            <div class="header-user">
                <div class="user-avatar"><i class="fas fa-user"></i></div>

                <div class="user-information">
                    <strong>
                        <?= htmlspecialchars(
                            $_SESSION['usuario']->getNombre() . ' ' .
                            $_SESSION['usuario']->getApellido()
                        ) ?>
                    </strong>
                    <span>Administradora</span>
                </div>

                <a href="<?= CERRAR_SESION['url'] ?>" class="logout-button">
                    <i class="fas fa-right-from-bracket"></i>
                    <span>Cerrar sesión</span>
                </a>
            </div>

            <div class="mobile-brand">
                <img src="<?= RECURSOS_IMG_MARCA . '/logo.png' ?>" alt="Pequeñas Criaturas">
            </div>

            <button type="button" class="mobile-notifications" aria-label="Notificaciones">
                <i class="far fa-bell"></i>
            </button>
        </header>

        <section class="admin-content">

            <div class="dashboard-heading">
                <div>
                    <h1>Registrar Producto</h1> 
                    <p>Completo la información del producto para agregarlo al catálogo de la tienda</p>
                </div>
            </div>

            <!-- FILTROS Y REGISTRO -->
            <!-- <div class="productos-toolbar">

                <div class="buscadorProductos">

                    <div class="campoBusquedaProducto">
                        <label for="buscarProducto">Nombre del producto</label>
                        <input type="text" id="buscarProducto" placeholder="Buscar producto...">
                    </div>

                    <div class="campoBusquedaProducto">
                        <label for="buscarCategoria">Categoría</label>
                        <select id="buscarCategoria">
                            <option value="">Todas las categorías</option>
                            <?php foreach ($categorias as $categoria): ?>
                                <option value="<?= htmlspecialchars($categoria['nombreDescripcion']) ?>">
                                    <?= htmlspecialchars($categoria['nombreDescripcion']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="campoBusquedaProducto">
                        <label for="buscarEstado">Estado</label>
                        <select id="buscarEstado">
                            <option value="">Todos los estados</option>
                            <?php foreach ($estadosProducto as $estado): ?>
                                <option value="<?= htmlspecialchars($estado['nombreEstado']) ?>">
                                    <?= htmlspecialchars($estado['nombreEstado']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="button" id="btnBuscarProducto" aria-label="Buscar productos" title="Buscar">
                        <i class="fas fa-search"></i>
                    </button>

                    <button type="button" id="btnLimpiarFiltros" aria-label="Limpiar filtros" title="Limpiar filtros">
                        <i class="fas fa-rotate-left"></i>
                    </button>
                </div>

                <a href="<?= VISTA_REGISTRAR_PRODUCTOS['url'] ?>" class="btnRegistrarProducto">
                    <i class="fas fa-square-plus"></i>
                    <span>Registrar producto</span>
                </a>
            </div> -->



            <!-- RESUMEN -->
            <!-- <section class="resumenProductos">
                <div class="totalProductos">
                    <div class="resumen-icono"><i class="fas fa-cube"></i></div>
                    <div><h3>Productos registrados</h3><p><?= $totalProductos ?></p></div>
                </div>

                <div class="totalDisponibles">
                    <div class="resumen-icono"><i class="fas fa-circle-check"></i></div>
                    <div><h3>Productos disponibles</h3><p><?= $totalDisponibles ?></p></div>
                </div>

                <div class="totalAgotados">
                    <div class="resumen-icono"><i class="fas fa-box-open"></i></div>
                    <div><h3>Productos agotados</h3><p><?= $totalAgotados ?></p></div>
                </div>

                <div class="totalInactivos">
                    <div class="resumen-icono"><i class="fas fa-ban"></i></div>
                    <div><h3>Productos inactivos</h3><p><?= $totalInactivos ?></p></div>
                </div>
            </section> -->


            <!-- <h1>Registrar producto</h1> -->

            <form
                id="formRegistrarProducto"
                action="<?= REGISTRAR_PRODUCTOS['url'] ?>"
                method="POST"
                enctype="multipart/form-data">

                <!-- INFORMACIÓN GENERAL -->
                <section class="seccionRegistroProducto">

                    <h2>Información del producto</h2>

                    <div>
                        <label for="nombre">Nombre del producto</label>
                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            required
                        >
                    </div>

                    <div>
                        <label for="idCategoria">Categoría</label>

                        <select
                            id="idCategoria"
                            name="idCategoria"
                            required
                        >
                            <option value="">Selecciona una categoría</option>

                            <?php foreach ($categorias as $categoria): ?>

                                <option value="<?= $categoria['idCategoria'] ?>">
                                    <?= htmlspecialchars($categoria['nombreDescripcion']) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                        <button type="button" id="btnRegistrarCategoria">
                            Registrar categoría
                        </button>
                    </div>

                    <div>
                        <label for="descripcion">Descripción del producto</label>

                        <textarea
                            id="descripcion"
                            name="descripcion"
                            rows="6"
                            required
                        ></textarea>
                    </div>

                </section>


                <!-- IMAGEN PRINCIPAL -->
                <section class="seccionRegistroProducto">

                    <h2>Imagen principal</h2>

                    <div>
                        <label for="imagenPrincipal">
                            Seleccionar imagen principal
                        </label>

                        <input
                            type="file"
                            id="imagenPrincipal"
                            name="imagenPrincipal"
                            accept="image/jpeg,image/png,image/webp"
                            required
                        >
                    </div>

                    <div id="contenedorVistaImagenPrincipal"></div>

                </section>


                <!-- IMÁGENES ADICIONALES -->
                <section class="seccionRegistroProducto">

                    <h2>Imágenes adicionales</h2>

                    <div id="contenedorCamposImagenes">

                        <div class="campoImagenAdicional">

                            <input
                                type="file"
                                name="imagenesAdicionales[]"
                                accept="image/jpeg,image/png,image/webp"
                            >

                        </div>

                    </div>

                    <button
                        type="button"
                        id="btnAgregarImagen"
                    >
                        + Agregar imagen
                    </button>

                    <div id="contenedorVistaImagenesAdicionales"></div>

                </section>


                <!-- VIDEO -->
                <section class="seccionRegistroProducto">

                    <h2>Video del producto</h2>

                    <div>
                        <label for="videoProducto">Seleccionar video</label>

                        <input
                            type="file"
                            id="videoProducto"
                            name="videoProducto"
                            accept="video/mp4,video/webm,video/ogg"
                        >
                    </div>

                    <div id="contenedorVistaVideo"></div>

                </section>


                <!-- COSTOS Y DISPONIBILIDAD -->
                <section class="seccionRegistroProducto">

                    <h2>Información de producción</h2>

                    <div>
                        <label for="precioFinal">Precio del producto</label>

                        <input
                            type="text"
                            id="precioFinal"
                            name="precioFinal"
                            required
                        >

                        <button
                            type="button"
                            id="btnObtenerPrecio"
                        >
                            Obtener precio desde la calculadora
                        </button>
                    </div>

                    <div>
                        <label for="tiempoProduccion">
                            Tiempo de producción (horas)
                        </label>

                        <input
                            type="text"
                            id="tiempoProduccion"
                            name="tiempoProduccion"
                            required
                        >
                    </div>

                    <div>
                        <label>Disponibilidad</label>

                        <?php foreach ($estadosProducto as $estado): ?>

                            <?php if (
                                $estado['nombreEstado'] === 'Disponible' ||
                                $estado['nombreEstado'] === 'Agotado'
                            ): ?>

                                <label>
                                    <input
                                        type="radio"
                                        name="idEstadoProducto"
                                        value="<?= $estado['idEstadoProducto'] ?>"
                                        required
                                    >

                                    <?= htmlspecialchars($estado['nombreEstado']) ?>
                                </label>

                            <?php endif; ?>

                        <?php endforeach; ?>

                    </div>

                    <div>
                        <label for="stock">Stock</label>

                        <input
                            type="text"
                            id="stock"
                            name="stock"
                            required
                        >
                    </div>

                </section>


                <!-- BOTONES -->
                <div class="botonesRegistroProducto">

                    <button
                        type="button"
                        id="btnCancelarRegistro"
                    >
                        Cancelar
                    </button>

                    <button
                        type="button"
                        id="btnVistaPrevia"
                    >
                        Vista previa
                    </button>

                    <button
                        type="submit"
                        id="btnGuardarProducto"
                    >
                        Guardar producto
                    </button>

                </div>

            </form>


            <!-- MODAL REGISTRAR CATEGORÍA -->
            <dialog id="modalRegistrarCategoria">

                <div class="contenidoModal">

                    <div class="encabezadoModal">

                        <h2>Registro de categoría</h2>

                        <button
                            type="button"
                            class="btnCerrarCategoria"
                            aria-label="Cerrar"
                        >
                            &times;
                        </button>

                    </div>

                </div>

            </dialog>


            <!-- VISTA PREVIA DEL PRODUCTO -->
            <section
                id="seccionVistaPrevia"
                style="display: none;"
            >

                <h2>Vista previa del producto</h2>

                <article class="tarjetaVistaPrevia">

                    <div>
                        <img
                            id="previewImagen"
                            src="<?= RECURSOS_IMG_MARCA ?>/producto.png"
                            alt="Imagen del producto"
                            style="width: 250px;"
                        >
                    </div>

                    <h3 id="previewNombre">Nombre del producto</h3>

                    <p>
                        Precio:
                        <strong id="previewPrecio">$0</strong>
                    </p>

                    <p>
                        Categoría:
                        <strong id="previewCategoria">Sin categoría</strong>
                    </p>

                    <p id="previewDescripcion">
                        Descripción del producto
                    </p>

                    <p>
                        Disponibilidad:
                        <strong id="previewDisponibilidad">Sin seleccionar</strong>
                    </p>

                    <button
                        type="button"
                        id="btnVerDetallePreview"
                    >
                        Ver detalle
                    </button>

                </article>

            </section>


            <!-- MODAL DETALLE DE VISTA PREVIA -->
            <dialog id="modalDetallePreview">

                <div class="contenidoModal">

                    <div class="encabezadoModal">

                        <h2>Detalle del producto</h2>

                        <button
                            type="button"
                            class="btnCerrarDetallePreview"
                        >
                            Cerrar
                        </button>

                    </div>

                    <div class="cuerpoModal">

                        <img
                            id="detallePreviewImagen"
                            src="<?= RECURSOS_IMG_MARCA ?>/producto.png"
                            alt="Imagen del producto"
                            style="width: 250px;"
                        >

                        <h3 id="detallePreviewNombre"></h3>

                        <p id="detallePreviewPrecio"></p>

                        <p id="detallePreviewCategoria"></p>

                        <p id="detallePreviewDescripcion"></p>

                        <p id="detallePreviewDisponibilidad"></p>

                        <p id="detallePreviewStock"></p>

                        <p id="detallePreviewTiempo"></p>

                    </div>

                </div>

            </dialog>





            <footer class="admin-footer">

                <img src="<?= RECURSOS_IMG_MARCA . '/logo.png' ?>"
                     alt="Pequeñas Criaturas">

                <span>
                    © <?= date('Y') ?> Pequeñas Criaturas. Todos los derechos reservados.
                </span>

                <span>
                    Diseñado con <i class="fas fa-heart"></i> en Colombia
                </span>

                <div class="footer-social">
                    <i class="fab fa-instagram"></i>
                    <i class="fab fa-facebook"></i>
                    <i class="fab fa-tiktok"></i>
                    <i class="fab fa-whatsapp"></i>
                </div>

            </footer>

        </section>
    </main>

    <nav class="mobile-bottom-navigation">
        <a href="<?= PRINCIPAL_ADMIN['url'] ?>" class="mobile-nav-item">
            <i class="fas fa-house"></i><span>Inicio</span>
        </a>
        <a href="<?= LISTAR_PRODUCTOS['url'] ?>" class="mobile-nav-item active">
            <i class="fas fa-box-open"></i><span>Productos</span>
        </a>
        <a href="<?= VISTA_GESTION_PEDIDOS['url'] ?>" class="mobile-nav-item">
            <i class="fas fa-clipboard-list"></i><span>Pedidos</span>
        </a>
        <a href="<?= VISTA_GENERAR_REPORTES['url'] ?>" class="mobile-nav-item">
            <i class="fas fa-chart-column"></i><span>Reportes</span>
        </a>
        <a href="#configuracion" class="mobile-nav-item">
            <i class="fas fa-gear"></i><span>Configuración</span>
        </a>
    </nav>

</div>

<?php else: ?>

<div class="admin-access-denied">
    <i class="fas fa-lock"></i>
    <h2>Acceso restringido</h2>
    <p>No tienes permisos para acceder al panel administrativo.</p>
</div>

<?php endif; ?>

<script src="<?= RECURSOS_JS . '/jquery.js' ?>"></script>
<script src="<?= RECURSOS_JS . '/bootstrap.js' ?>"></script>
<script src="<?= RECURSOS_PLUGINS . '/dist/sweetalert2.all.min.js' ?>"></script>
<script src="<?= RECURSOS_JS . '/efecto.js' ?>"></script>
<script src="<?= RECURSOS_JS . '/validacion.js' ?>"></script>


<script>
$(document).ready(function () {

    // MENÚ RESPONSIVE
    $('#menuToggle').on('click', function () {
        $('#adminSidebar').toggleClass('sidebar-open');
    });

    $('.sidebar-link').on('click', function () {
        if (window.innerWidth <= 1050) {
            $('#adminSidebar').removeClass('sidebar-open');
        }
    });

    // // APERTURA DE MODALES
    // $('.btnVerDetalle').on('click', function () {
    //     const id = $(this).data('producto');
    //     const modal = document.getElementById('modalProducto' + id);
    //     if (modal) modal.showModal();
    // });

    // $('.btnEditarProducto').on('click', function () {
    //     const id = $(this).data('producto');
    //     const modal = document.getElementById('modalEditarProducto' + id);
    //     if (modal) modal.showModal();
    // });

    // $('.btnEditarDesdeDetalle').on('click', function () {
    //     const id = $(this).data('producto');
    //     const modalDetalle = $(this).closest('dialog')[0];
    //     const modalEditar = document.getElementById('modalEditarProducto' + id);

    //     if (modalDetalle) modalDetalle.close();
    //     if (modalEditar) modalEditar.showModal();
    // });

    // $('.btnCambiarEstadoProducto').on('click', function () {
    //     const id = $(this).data('producto');
    //     const modal = document.getElementById('modalEstadoProducto' + id);
    //     if (modal) modal.showModal();
    // });

    // // CIERRE DE MODALES
    // $('.btnCerrarModal, .btnCancelarEdicion, .btnNoCambiarEstado').on('click', function () {
    //     const modal = $(this).closest('dialog')[0];
    //     if (modal) modal.close();
    // });

    // $('dialog').on('click', function (evento) {
    //     if (evento.target === this) this.close();
    // });

    // // VISTA PREVIA DE IMAGEN PRINCIPAL
    // $('input[type="file"][id^="nuevaImagen"]').on('change', function () {
    //     const archivo = this.files[0];
    //     if (!archivo) return;

    //     const id = this.id.replace('nuevaImagen', '');
    //     const imagen = document.querySelector(
    //         '#modalEditarProducto' + id + ' .imagenEditarProducto'
    //     );

    //     if (imagen) {
    //         if (imagen.dataset.objectUrl) {
    //             URL.revokeObjectURL(imagen.dataset.objectUrl);
    //         }

    //         const objectUrl = URL.createObjectURL(archivo);
    //         imagen.src = objectUrl;
    //         imagen.dataset.objectUrl = objectUrl;
    //     }
    // });

    // // VISTA PREVIA DE IMÁGENES ADICIONALES
    // $('input[type="file"][id^="imagenesAdicionales"]').on('change', function () {
    //     const archivos = Array.from(this.files || []);
    //     const id = this.id.replace('imagenesAdicionales', '');
    //     const contenedor = document.getElementById('vistaPreviaImagenes' + id);

    //     if (!contenedor) return;

    //     contenedor.innerHTML = '';

    //     archivos.forEach(function (archivo) {
    //         if (!archivo.type.startsWith('image/')) return;

    //         const imagen = document.createElement('img');
    //         imagen.src = URL.createObjectURL(archivo);
    //         imagen.alt = 'Vista previa de imagen adicional';
    //         imagen.classList.add('imagenAdicionalPreview');

    //         contenedor.appendChild(imagen);
    //     });
    // });




    // // // // =====================================================
    // // // // AGREGAR IMÁGENES ADICIONALES
    // // // // =====================================================

    // // // $('#btnAgregarImagen').on('click', function () {

    // // //     const cantidadCampos = $('#contenedorCamposImagenes input[type="file"]').length;

    // // //     if (cantidadCampos >= 4) {

    // // //         Swal.fire({
    // // //             icon: 'warning',
    // // //             title: 'Máximo cuatro imágenes adicionales.'
    // // //         });

    // // //         return;
    // // //     }

    // // //     const nuevoCampo = $('<div>', {
    // // //         class: 'campoImagenAdicional'
    // // //     });

    // // //     const nuevoInput = $('<input>', {
    // // //         type: 'file',
    // // //         name: 'imagenesAdicionales[]',
    // // //         accept: 'image/jpeg,image/png,image/webp'
    // // //     });

    // // //     nuevoCampo.append(nuevoInput);

    // // //     $('#contenedorCamposImagenes').append(nuevoCampo);

    // // //     });


    // // //     // =====================================================
    // // //     // VISTA PREVIA DE IMAGEN PRINCIPAL
    // // //     // =====================================================

    // // //     $('#imagenPrincipal').on('change', function () {

    // // //     const archivo = this.files[0];

    // // //     if (!archivo) {
    // // //         return;
    // // //     }

    // // //     if (!archivo.type.startsWith('image/')) {

    // // //         Swal.fire({
    // // //             icon: 'warning',
    // // //             title: 'Selecciona un archivo de imagen válido.'
    // // //         });

    // // //         this.value = '';
    // // //         return;
    // // //     }

    // // //     const imagen = document.createElement('img');

    // // //     imagen.src = URL.createObjectURL(archivo);
    // // //     imagen.alt = 'Vista previa de imagen principal';
    // // //     imagen.style.width = '200px';

    // // //     $('#contenedorVistaImagenPrincipal').empty().append(imagen);

    // // //     actualizarVistaPrevia();

    // // //     });


    // // //     // =====================================================
    // // //     // VISTA PREVIA DE IMÁGENES ADICIONALES
    // // //     // =====================================================

    // // //     $('#contenedorCamposImagenes').on('change', 'input[type="file"]', function () {

    // // //     const archivo = this.files[0];

    // // //     if (archivo && !archivo.type.startsWith('image/')) {

    // // //         Swal.fire({
    // // //             icon: 'warning',
    // // //             title: 'Selecciona un archivo de imagen válido.'
    // // //         });

    // // //         this.value = '';
    // // //     }

    // // //     const contenedor = $('#contenedorVistaImagenesAdicionales');

    // // //     contenedor.empty();

    // // //     $('#contenedorCamposImagenes input[type="file"]').each(function () {

    // // //         if (this.files.length > 0) {

    // // //             const imagen = document.createElement('img');

    // // //             imagen.src = URL.createObjectURL(this.files[0]);
    // // //             imagen.alt = 'Imagen adicional';
    // // //             imagen.style.width = '120px';
    // // //             imagen.style.margin = '5px';

    // // //             contenedor.append(imagen);
    // // //         }

    // // //     });

    // // //     });


    // // //     // =====================================================
    // // //     // VISTA PREVIA DE VIDEO
    // // //     // =====================================================

    // // //     $('#videoProducto').on('change', function () {

    // // //     const archivo = this.files[0];

    // // //     if (!archivo) {
    // // //         $('#contenedorVistaVideo').empty();
    // // //         return;
    // // //     }

    // // //     if (!archivo.type.startsWith('video/')) {

    // // //         Swal.fire({
    // // //             icon: 'warning',
    // // //             title: 'Selecciona un archivo de video válido.'
    // // //         });

    // // //         this.value = '';
    // // //         return;
    // // //     }

    // // //     const video = document.createElement('video');

    // // //     video.src = URL.createObjectURL(archivo);
    // // //     video.controls = true;
    // // //     video.style.width = '300px';

    // // //     $('#contenedorVistaVideo').empty().append(video);

    // // //     });


    // // //     // =====================================================
    // // //     // ACTUALIZAR INFORMACIÓN DE VISTA PREVIA
    // // //     // =====================================================

    // // //     function actualizarVistaPrevia() {

    // // //     const nombre = $('#nombre').val().trim();

    // // //     const precio = $('#precioFinal').val();

    // // //     const categoria = $('#idCategoria option:selected').text();

    // // //     const descripcion = $('#descripcion').val().trim();

    // // //     const disponibilidad = $('input[name="idEstadoProducto"]:checked')
    // // //         .closest('label')
    // // //         .text()
    // // //         .trim();

    // // //     const stock = $('#stock').val();

    // // //     const tiempo = $('#tiempoProduccion').val();

    // // //     const archivoImagen = $('#imagenPrincipal')[0].files[0];

    // // //     $('#previewNombre').text(nombre || 'Nombre del producto');

    // // //     $('#previewPrecio').text(
    // // //         precio !== ''
    // // //             ? '$' + Number(precio).toLocaleString('es-CO')
    // // //             : '$0'
    // // //     );

    // // //     $('#previewCategoria').text(
    // // //         $('#idCategoria').val() !== ''
    // // //             ? categoria
    // // //             : 'Sin categoría'
    // // //     );

    // // //     $('#previewDescripcion').text(
    // // //         descripcion || 'Descripción del producto'
    // // //     );

    // // //     $('#previewDisponibilidad').text(
    // // //         disponibilidad || 'Sin seleccionar'
    // // //     );

    // // //     if (archivoImagen) {

    // // //         $('#previewImagen').attr(
    // // //             'src',
    // // //             URL.createObjectURL(archivoImagen)
    // // //         );

    // // //     }

    // // //     // INFORMACIÓN DEL MODAL DE DETALLE

    // // //     $('#detallePreviewImagen').attr(
    // // //         'src',
    // // //         $('#previewImagen').attr('src')
    // // //     );

    // // //     $('#detallePreviewNombre').text(nombre);

    // // //     $('#detallePreviewPrecio').text(
    // // //         'Precio: ' + $('#previewPrecio').text()
    // // //     );

    // // //     $('#detallePreviewCategoria').text(
    // // //         'Categoría: ' + $('#previewCategoria').text()
    // // //     );

    // // //     $('#detallePreviewDescripcion').text(
    // // //         'Descripción: ' + (descripcion || 'Sin descripción')
    // // //     );

    // // //     $('#detallePreviewDisponibilidad').text(
    // // //         'Disponibilidad: ' + (disponibilidad || 'Sin seleccionar')
    // // //     );

    // // //     $('#detallePreviewStock').text(
    // // //         'Stock: ' + (stock !== '' ? stock : 'Sin especificar')
    // // //     );

    // // //     $('#detallePreviewTiempo').text(
    // // //         'Tiempo de producción: ' + (tiempo !== '' ? tiempo + ' horas' : 'Sin especificar')
    // // //     );

    // // //     }


    // // //     // ACTUALIZAR VISTA PREVIA AL MODIFICAR CAMPOS

    // // //     $('#formRegistrarProducto').on('input change', 'input, select, textarea', function () {

    // // //     actualizarVistaPrevia();

    // // //     });


    // // //     // =====================================================
    // // //     // MOSTRAR VISTA PREVIA
    // // //     // =====================================================

    // // //     $('#btnVistaPrevia').on('click', function () {

    // // //     actualizarVistaPrevia();

    // // //     $('#seccionVistaPrevia').show();

    // // //     $('html, body').animate({
    // // //         scrollTop: $('#seccionVistaPrevia').offset().top
    // // //     }, 500);

    // // //     });


    // // //     // =====================================================
    // // //     // ABRIR DETALLE DE VISTA PREVIA
    // // //     // =====================================================

    // // //     $('#btnVerDetallePreview').on('click', function () {

    // // //     actualizarVistaPrevia();

    // // //     document.getElementById('modalDetallePreview').showModal();

    // // //     });


    // // //     // CERRAR DETALLE DE VISTA PREVIA

    // // //     $('.btnCerrarDetallePreview').on('click', function () {

    // // //     document.getElementById('modalDetallePreview').close();

    // // //     });


    // // //     // =====================================================
    // // //     // MODAL REGISTRAR CATEGORÍA
    // // //     // =====================================================

    // // //     $('#btnRegistrarCategoria').on('click', function () {

    // // //     document.getElementById('modalRegistrarCategoria').showModal();

    // // //     });


    // // //     $('.btnCerrarCategoria').on('click', function () {

    // // //     document.getElementById('modalRegistrarCategoria').close();

    // // //     });


    // // //     // =====================================================
    // // //     // CANCELAR REGISTRO
    // // //     // =====================================================

    // // //     $('#btnCancelarRegistro').on('click', function () {

    // // //     Swal.fire({

    // // //         icon: 'question',

    // // //         title: '¿Deseas cancelar el registro?',

    // // //         showCancelButton: true,

    // // //         confirmButtonText: 'Sí, cancelar',

    // // //         cancelButtonText: 'Continuar registrando'

    // // //     }).then(function (resultado) {

    // // //         if (resultado.isConfirmed) {

    // // //             window.location.href = "<?= LISTAR_PRODUCTOS['url'] ?>";

    // // //         }

    // // //     });

    // // //     });


    // // //     // =====================================================
    // // //     // REGISTRAR PRODUCTO MEDIANTE AJAX
    // // //     // =====================================================

    // // //     $('#formRegistrarProducto').on('submit', function (evento) {

    // // //     evento.preventDefault();

    // // //     const formulario = this;

    // // //     // VALIDAR CAMPOS HTML
    // // //     if (!formulario.checkValidity()) {

    // // //         formulario.reportValidity();

    // // //         return;
    // // //     }

    // // //     // VALIDAR IMAGEN PRINCIPAL
    // // //     if ($('#imagenPrincipal')[0].files.length === 0) {

    // // //         Swal.fire({
    // // //             icon: 'warning',
    // // //             title: 'Selecciona una imagen principal.'
    // // //         });

    // // //         return;
    // // //     }

    // // //     // VALIDAR CANTIDAD DE IMÁGENES ADICIONALES
    // // //     let cantidadImagenes = 0;

    // // //     $('#contenedorCamposImagenes input[type="file"]').each(function () {

    // // //         if (this.files.length > 0) {
    // // //             cantidadImagenes++;
    // // //         }

    // // //     });

    // // //     if (cantidadImagenes > 4) {

    // // //         Swal.fire({
    // // //             icon: 'warning',
    // // //             title: 'Solo puedes agregar cuatro imágenes adicionales.'
    // // //         });

    // // //         return;
    // // //     }

    // // //     // CREAR FORM DATA
    // // //     const datosFormulario = new FormData(formulario);

    // // //     // ENVIAR AJAX
    // // //     $.ajax({

    // // //         url: formulario.action,

    // // //         type: 'POST',

    // // //         data: datosFormulario,

    // // //         processData: false,

    // // //         contentType: false,

    // // //         dataType: 'json',

    // // //         beforeSend: function () {

    // // //             $('#btnGuardarProducto')
    // // //                 .prop('disabled', true)
    // // //                 .html('<i class="fas fa-spinner fa-spin"></i> Guardando producto...');

    // // //         },

    // // //         success: function (res) {

    // // //             if (res.status !== 'OK') {

    // // //                 Swal.fire({

    // // //                     icon: res.icon || 'error',

    // // //                     title: res.title || 'No fue posible registrar el producto.',

    // // //                     text: res.text || ''

    // // //                 });

    // // //             } else {

    // // //                 Swal.fire({

    // // //                     icon: res.icon || 'success',

    // // //                     title: res.title || 'Producto registrado correctamente.'

    // // //                 }).then(function () {

    // // //                     window.location.href = "<?= LISTAR_PRODUCTOS['url'] ?>";

    // // //                 });

    // // //             }

    // // //         },

    // // //         error: function (xhr) {

    // // //             console.error(xhr.responseText);

    // // //             Swal.fire({

    // // //                 icon: 'error',

    // // //                 title: 'Error al registrar el producto.',

    // // //                 text: 'No fue posible procesar la solicitud. Intenta nuevamente.'

    // // //             });

    // // //         },

    // // //         complete: function () {

    // // //             $('#btnGuardarProducto')
    // // //                 .prop('disabled', false)
    // // //                 .html('Guardar producto');

    // // //         }

    // // //     });

    // // //     });


    // =====================================================
    // AGREGAR IMÁGENES ADICIONALES
    // =====================================================

    $('#btnAgregarImagen').on('click', function () {

    const cantidadCampos = $('#contenedorCamposImagenes input[type="file"]').length;

    if (cantidadCampos >= 4) {

        Swal.fire({
            icon: 'warning',
            title: 'Máximo cuatro imágenes adicionales.'
        });

        return;
    }

    const nuevoCampo = $('<div>', {
        class: 'campoImagenAdicional'
    });

    const nuevoInput = $('<input>', {
        type: 'file',
        name: 'imagenesAdicionales[]',
        accept: 'image/jpeg,image/png,image/webp'
    });

    nuevoCampo.append(nuevoInput);

    $('#contenedorCamposImagenes').append(nuevoCampo);

    });


    // =====================================================
    // VISTA PREVIA DE IMAGEN PRINCIPAL
    // =====================================================

    $('#imagenPrincipal').on('change', function () {

    const archivo = this.files[0];

    if (!archivo) {
        $('#contenedorVistaImagenPrincipal').empty();
        return;
    }

    if (!archivo.type.startsWith('image/')) {

        Swal.fire({
            icon: 'warning',
            title: 'Selecciona un archivo de imagen válido.'
        });

        this.value = '';
        $('#contenedorVistaImagenPrincipal').empty();

        return;
    }

    const imagen = document.createElement('img');

    imagen.src = URL.createObjectURL(archivo);
    imagen.alt = 'Vista previa de imagen principal';
    imagen.style.width = '200px';

    $('#contenedorVistaImagenPrincipal').empty().append(imagen);

    actualizarVistaPrevia();

    });


    // =====================================================
    // VISTA PREVIA DE IMÁGENES ADICIONALES
    // =====================================================

    $('#contenedorCamposImagenes').on('change', 'input[type="file"]', function () {

    const archivo = this.files[0];

    if (archivo && !archivo.type.startsWith('image/')) {

        Swal.fire({
            icon: 'warning',
            title: 'Selecciona un archivo de imagen válido.'
        });

        this.value = '';
    }

    const contenedor = $('#contenedorVistaImagenesAdicionales');

    contenedor.empty();

    $('#contenedorCamposImagenes input[type="file"]').each(function () {

        if (this.files.length > 0) {

            const imagen = document.createElement('img');

            imagen.src = URL.createObjectURL(this.files[0]);
            imagen.alt = 'Imagen adicional';
            imagen.style.width = '120px';
            imagen.style.margin = '5px';

            contenedor.append(imagen);
        }

    });

    });


    // =====================================================
    // VISTA PREVIA DE VIDEO
    // =====================================================

    $('#videoProducto').on('change', function () {

    const archivo = this.files[0];

    if (!archivo) {
        $('#contenedorVistaVideo').empty();
        return;
    }

    if (!archivo.type.startsWith('video/')) {

        Swal.fire({
            icon: 'warning',
            title: 'Selecciona un archivo de video válido.'
        });

        this.value = '';
        $('#contenedorVistaVideo').empty();

        return;
    }

    const video = document.createElement('video');

    video.src = URL.createObjectURL(archivo);
    video.controls = true;
    video.style.width = '300px';

    $('#contenedorVistaVideo').empty().append(video);

    });


    // =====================================================
    // ACTUALIZAR INFORMACIÓN DE VISTA PREVIA
    // =====================================================

    function actualizarVistaPrevia() {

    const nombre = $('#nombre').val().trim();

    const precio = $('#precioFinal').val();

    const categoria = $('#idCategoria option:selected').text();

    const descripcion = $('#descripcion').val().trim();

    const disponibilidad = $('input[name="idEstadoProducto"]:checked')
        .closest('label')
        .text()
        .trim();

    const stock = $('#stock').val();

    const tiempo = $('#tiempoProduccion').val();

    const archivoImagen = $('#imagenPrincipal')[0].files[0];

    $('#previewNombre').text(nombre || 'Nombre del producto');

    $('#previewPrecio').text(
        precio !== ''
            ? '$' + Number(precio).toLocaleString('es-CO')
            : '$0'
    );

    $('#previewCategoria').text(
        $('#idCategoria').val() !== ''
            ? categoria
            : 'Sin categoría'
    );

    $('#previewDescripcion').text(
        descripcion || 'Descripción del producto'
    );

    $('#previewDisponibilidad').text(
        disponibilidad || 'Sin seleccionar'
    );

    if (archivoImagen) {

        $('#previewImagen').attr(
            'src',
            URL.createObjectURL(archivoImagen)
        );

    }

    // INFORMACIÓN DEL MODAL DE DETALLE

    $('#detallePreviewImagen').attr(
        'src',
        $('#previewImagen').attr('src')
    );

    $('#detallePreviewNombre').text(nombre);

    $('#detallePreviewPrecio').text(
        'Precio: ' + $('#previewPrecio').text()
    );

    $('#detallePreviewCategoria').text(
        'Categoría: ' + $('#previewCategoria').text()
    );

    $('#detallePreviewDescripcion').text(
        'Descripción: ' + (descripcion || 'Sin descripción')
    );

    $('#detallePreviewDisponibilidad').text(
        'Disponibilidad: ' + (disponibilidad || 'Sin seleccionar')
    );

    $('#detallePreviewStock').text(
        'Stock: ' + (stock !== '' ? stock : 'Sin especificar')
    );

    $('#detallePreviewTiempo').text(
        'Tiempo de producción: ' +
        (tiempo !== '' ? tiempo + ' horas' : 'Sin especificar')
    );

    }


    // =====================================================
    // ACTUALIZAR VISTA PREVIA AL MODIFICAR CAMPOS
    // =====================================================

    $('#formRegistrarProducto').on('input change', 'input, select, textarea', function () {

    actualizarVistaPrevia();

    });


    // =====================================================
    // MOSTRAR VISTA PREVIA
    // =====================================================

    $('#btnVistaPrevia').on('click', function () {

    actualizarVistaPrevia();

    $('#seccionVistaPrevia').show();

    $('html, body').animate({
        scrollTop: $('#seccionVistaPrevia').offset().top
    }, 500);

    });


    // =====================================================
    // ABRIR DETALLE DE VISTA PREVIA
    // =====================================================

    $('#btnVerDetallePreview').on('click', function () {

    actualizarVistaPrevia();

    document.getElementById('modalDetallePreview').showModal();

    });


    // =====================================================
    // CERRAR DETALLE DE VISTA PREVIA
    // =====================================================

    $('.btnCerrarDetallePreview').on('click', function () {

    document.getElementById('modalDetallePreview').close();

    });


    // =====================================================
    // MODAL REGISTRAR CATEGORÍA
    // =====================================================

    $('#btnRegistrarCategoria').on('click', function () {

    document.getElementById('modalRegistrarCategoria').showModal();

    });


    $('.btnCerrarCategoria').on('click', function () {

    document.getElementById('modalRegistrarCategoria').close();

    });


    // =====================================================
    // CANCELAR REGISTRO
    // =====================================================

    $('#btnCancelarRegistro').on('click', function () {

    Swal.fire({

        icon: 'question',

        title: '¿Deseas cancelar el registro?',

        showCancelButton: true,

        confirmButtonText: 'Sí, cancelar',

        cancelButtonText: 'Continuar registrando'

    }).then(function (resultado) {

        if (resultado.isConfirmed) {

            window.location.href = "<?= LISTAR_PRODUCTOS['url'] ?>";

        }

    });

    });


    // =====================================================
    // REGISTRAR PRODUCTO MEDIANTE AJAX
    // =====================================================

    $('#formRegistrarProducto').on('submit', function (evento) {

    evento.preventDefault();

    const formulario = this;

    // ================================================
    // VALIDAR CAMPOS HTML
    // ================================================

    if (!formulario.checkValidity()) {

        formulario.reportValidity();

        return;
    }

    // ================================================
    // VALIDAR REGISTRO DEL PRODUCTO
    // FUNCIÓN DEFINIDA EN validacion.js
    // ================================================

    if (!validarRegistroProducto()) {

        Swal.fire({

            icon: 'warning',

            title: 'Completa todos los campos obligatorios.',

            text: 'Verifica la información del producto antes de continuar.'

        });

        return;
    }

    // ================================================
    // VALIDAR CANTIDAD DE IMÁGENES ADICIONALES
    // ================================================

    let cantidadImagenes = 0;

    $('#contenedorCamposImagenes input[type="file"]').each(function () {

        if (this.files.length > 0) {

            cantidadImagenes++;

        }

    });

    if (cantidadImagenes > 4) {

        Swal.fire({

            icon: 'warning',

            title: 'Máximo cuatro imágenes adicionales.'

        });

        return;
    }

    // ================================================
    // CREAR FORM DATA
    // ================================================

    const datosFormulario = new FormData(formulario);

    // ================================================
    // ENVIAR AJAX
    // ================================================

    $.ajax({

        url: formulario.action,

        type: 'POST',

        data: datosFormulario,

        processData: false,

        contentType: false,

        dataType: 'json',

        beforeSend: function () {

            $('#btnGuardarProducto')
                .prop('disabled', true)
                .html('<i class="fas fa-spinner fa-spin"></i> Guardando producto...');

        },

        success: function (res) {

            if (res.status !== 'OK') {

                Swal.fire({

                    icon: res.icon || 'error',

                    title: res.title || 'No fue posible registrar el producto.',

                    text: res.text || ''

                });

            } else {

                Swal.fire({

                    icon: res.icon || 'success',

                    title: res.title || 'Producto registrado correctamente.'

                }).then(function () {

                    window.location.href = "<?= LISTAR_PRODUCTOS['url'] ?>";

                });

            }

        },

        error: function (xhr) {

            console.error(xhr.responseText);

            Swal.fire({

                icon: 'error',

                title: 'Error al registrar el producto.',

                text: 'No fue posible procesar la solicitud. Intenta nuevamente.'

            });

        },

        complete: function () {

            $('#btnGuardarProducto')
                .prop('disabled', false)
                .html('Guardar producto');

        }

    });

    });


});
</script>

</body>
</html>