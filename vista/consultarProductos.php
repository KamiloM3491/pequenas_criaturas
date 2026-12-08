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

    <title>Consultar productos - Pequeñas Criaturas</title>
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
                    <h1>Gestión de Productos</h1>
                    <p>Administra y consulta los productos registrados en Pequeñas Criaturas.</p>
                </div>
            </div>

            <!-- FILTROS Y REGISTRO -->
            <div class="productos-toolbar">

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
            </div>

            <section class="productos-listado">

                <div class="productos-titulo-seccion">
                    <div>
                        <h2>Productos registrados</h2>
                        <p>Consulta la información y administra tus productos.</p>
                    </div>
                </div>

                <?php if (!empty($productos)): ?>

                <div class="productos-tabla-contenedor">
                    <table class="tablaProductos">
                        <thead>
                            <tr>
                                <th>Imagen</th>
                                <th>Nombre</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Disponibilidad</th>
                                <th>Tiempo elaboración</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody id="tablaProductos">
                        <?php foreach ($productos as $producto): ?>
                            <?php
                                $idProducto = $producto['idProducto'];
                                $nombreEstado = $producto['nombreEstado'] ?? 'Sin estado';
                                $nombreCategoria = $producto['nombreCategoria'] ?? 'Sin categoría';

                                $claseEstado = match ($nombreEstado) {
                                    'Disponible' => 'estado-disponible',
                                    'Agotado' => 'estado-agotado',
                                    'Inactivo' => 'estado-inactivo',
                                    default => 'estado-sin-definir'
                                };

                                $claseCategoria = match ($nombreCategoria) {
                                    'Amigurumis' => 'categoria-amigurumis',
                                    'Flores tejidas' => 'categoria-flores',
                                    'Accesorios' => 'categoria-accesorios',
                                    default => 'categoria-otra'
                                };
                            ?>

                            <tr
                                data-nombre="<?= htmlspecialchars($producto['nombre']) ?>"
                                data-categoria="<?= htmlspecialchars($nombreCategoria) ?>"
                                data-estado="<?= htmlspecialchars($nombreEstado) ?>"
                            >
                                <td class="producto-imagen-celda">
                                    <img
                                        src="<?= htmlspecialchars($producto['urlImagen'] ?? '') ?>"
                                        alt="<?= htmlspecialchars($producto['nombre']) ?>"
                                        class="imagenProductoTabla"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                                    >
                                    <img
                                        src="<?= RECURSOS_IMG_MARCA . '/producto.png' ?>"
                                        alt="Pequeñas Criaturas"
                                        class="logoProductoTabla"
                                        style="display:none;"
                                    >
                                </td>

                                <!-- INFORMACIÓN AGRUPADA PARA MÓVIL -->
                                <td class="producto-info-movil">
                                    <strong class="producto-nombre-movil">
                                        <?= htmlspecialchars($producto['nombre']) ?>
                                    </strong>
                                    <span class="producto-categoria <?= $claseCategoria ?>">
                                        <?= htmlspecialchars($nombreCategoria) ?>
                                    </span>
                                    <strong class="producto-precio-movil">
                                        <?php if ($producto['precioFinal'] !== null): ?>
                                            $<?= number_format($producto['precioFinal'], 0, ',', '.') ?>
                                        <?php else: ?>
                                            No registrado
                                        <?php endif; ?>
                                    </strong>
                                    <span class="producto-stock-movil">
                                        <?= htmlspecialchars($producto['stock']) ?> unidades
                                    </span>
                                    <span class="producto-tiempo-movil">
                                        <?php if ($producto['tiempoProduccion'] !== null): ?>
                                            <?= htmlspecialchars($producto['tiempoProduccion']) ?> horas
                                        <?php else: ?>
                                            Tiempo no registrado
                                        <?php endif; ?>
                                    </span>
                                    <span class="producto-estado <?= $claseEstado ?>">
                                        <?= htmlspecialchars($nombreEstado) ?>
                                    </span>
                                </td>

                                <!-- COLUMNAS DE ESCRITORIO -->
                                <td class="producto-nombre-celda desktop-product-cell">
                                    <?= htmlspecialchars($producto['nombre']) ?>
                                </td>

                                <td class="desktop-product-cell">
                                    <span class="producto-categoria <?= $claseCategoria ?>">
                                        <?= htmlspecialchars($nombreCategoria) ?>
                                    </span>
                                </td>

                                <td class="producto-precio-celda desktop-product-cell">
                                    <?php if ($producto['precioFinal'] !== null): ?>
                                        $<?= number_format($producto['precioFinal'], 0, ',', '.') ?>
                                    <?php else: ?>
                                        No registrado
                                    <?php endif; ?>
                                </td>

                                <td class="desktop-product-cell">
                                    <?= htmlspecialchars($producto['stock']) ?> unidades
                                </td>

                                <td class="desktop-product-cell">
                                    <?php if ($producto['tiempoProduccion'] !== null): ?>
                                        <?= htmlspecialchars($producto['tiempoProduccion']) ?> horas
                                    <?php else: ?>
                                        No registrado
                                    <?php endif; ?>
                                </td>

                                <td class="desktop-product-cell">
                                    <span class="producto-estado <?= $claseEstado ?>">
                                        <?= htmlspecialchars($nombreEstado) ?>
                                    </span>
                                </td>

                                <td class="producto-acciones-celda">
                                    <div class="accionesProducto">

                                        <button
                                            type="button"
                                            class="btnVerDetalle"
                                            data-producto="<?= htmlspecialchars($idProducto) ?>"
                                            aria-label="Ver detalle"
                                            title="Ver detalle"
                                        >
                                            <i class="fas fa-eye"></i>
                                            <span>Ver detalle</span>
                                        </button>

                                        <button
                                            type="button"
                                            class="btnEditarProducto"
                                            data-producto="<?= htmlspecialchars($idProducto) ?>"
                                            aria-label="Editar producto"
                                            title="Editar producto"
                                        >
                                            <i class="fas fa-pen"></i>
                                            <span>Editar</span>
                                        </button>

                                        <button
                                            type="button"
                                            class="btnCambiarEstadoProducto <?= $nombreEstado === 'Inactivo' ? 'activar' : 'desactivar' ?>"
                                            data-producto="<?= htmlspecialchars($idProducto) ?>"
                                            aria-label="<?= $nombreEstado === 'Inactivo' ? 'Habilitar producto' : 'Inhabilitar producto' ?>"
                                            title="<?= $nombreEstado === 'Inactivo' ? 'Habilitar' : 'Inhabilitar' ?>"
                                        >
                                            <i class="fas fa-power-off"></i>
                                            <span><?= $nombreEstado === 'Inactivo' ? 'Habilitar' : 'Inhabilitar' ?></span>
                                        </button>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                                <!-- MODALES DE DETALLE -->
                                <?php foreach ($productos as $producto): ?>
                    <?php
                        $idProducto = $producto['idProducto'];
                        $multimedia = $multimediaProductos[$idProducto] ?? [];
                    ?>
                    <dialog id="modalProducto<?= $idProducto ?>" class="modalDetalleProducto">
                        <div class="contenidoModal">
                            <div class="encabezadoModal">
                                <div>
                                    <span class="modal-subtitulo">Información general</span>
                                    <h2>Detalle del producto</h2>
                                </div>
                                <button type="button" class="btnCerrarModal" aria-label="Cerrar">&times;</button>
                            </div>

                            <div class="cuerpoModal">
                                <section>
                                    <h3><i class="fas fa-box"></i> Información del producto</h3>
                                    <p><strong>ID del producto:</strong> <?= htmlspecialchars($producto['idProducto']) ?></p>
                                    <p><strong>Nombre:</strong> <?= htmlspecialchars($producto['nombre']) ?></p>
                                    <p><strong>Descripción:</strong> <?= nl2br(htmlspecialchars($producto['descripcion'] ?? 'Sin descripción')) ?></p>
                                    <p><strong>Stock:</strong> <?= htmlspecialchars($producto['stock']) ?></p>
                                    <p><strong>URL de imagen:</strong> <?= htmlspecialchars($producto['urlImagen'] ?? 'Sin imagen registrada') ?></p>
                                    <p><strong>ID de categoría:</strong> <?= htmlspecialchars($producto['idCategoria'] ?? 'Sin categoría') ?></p>
                                    <p><strong>Categoría:</strong> <?= htmlspecialchars($producto['nombreCategoria'] ?? 'Sin categoría') ?></p>
                                    <p><strong>ID de estado:</strong> <?= htmlspecialchars($producto['idEstadoProducto'] ?? 'Sin estado') ?></p>
                                </section>

                                <section>
                                    <h3><i class="fas fa-toggle-on"></i> Estado del producto</h3>
                                    <p><strong>ID del estado:</strong> <?= htmlspecialchars($producto['idEstadoProducto'] ?? 'No registrado') ?></p>
                                    <p><strong>Nombre del estado:</strong> <?= htmlspecialchars($producto['nombreEstado'] ?? 'Sin estado') ?></p>
                                </section>

                                <section>
                                    <h3><i class="fas fa-coins"></i> Costos de producción</h3>
                                    <?php if ($producto['idCosto'] !== null): ?>
                                        <p><strong>ID del costo:</strong> <?= htmlspecialchars($producto['idCosto']) ?></p>
                                        <p><strong>Costo de materiales:</strong>
                                            <?= $producto['costoMateriales'] !== null ? '$' . number_format($producto['costoMateriales'], 0, ',', '.') : 'No registrado' ?>
                                        </p>
                                        <p><strong>Tiempo de producción:</strong> <?= htmlspecialchars($producto['tiempoProduccion'] ?? 'No registrado') ?></p>
                                        <p><strong>Costo de mano de obra:</strong>
                                            <?= $producto['costoManoObra'] !== null ? '$' . number_format($producto['costoManoObra'], 0, ',', '.') : 'No registrado' ?>
                                        </p>
                                        <p><strong>Porcentaje de ganancia:</strong>
                                            <?= $producto['porcentajeGanancia'] !== null ? htmlspecialchars($producto['porcentajeGanancia']) . '%' : 'No registrado' ?>
                                        </p>
                                        <p><strong>Precio final:</strong>
                                            <?= $producto['precioFinal'] !== null ? '$' . number_format($producto['precioFinal'], 0, ',', '.') : 'No registrado' ?>
                                        </p>
                                    <?php else: ?>
                                        <p>No hay información de costos de producción registrada.</p>
                                    <?php endif; ?>
                                </section>

                                <section>
                                    <h3><i class="fas fa-photo-film"></i> Información multimedia</h3>
                                    <?php if (!empty($multimedia)): ?>
                                        <?php foreach ($multimedia as $elemento): ?>
                                            <div class="elementoMultimedia">
                                                <p><strong>ID multimedia:</strong> <?= htmlspecialchars($elemento['idMultimedia']) ?></p>
                                                <p><strong>Descripción:</strong> <?= nl2br(htmlspecialchars($elemento['descripcion'] ?? 'Sin descripción')) ?></p>
                                                <p><strong>URL del video:</strong> <?= htmlspecialchars($elemento['urlVideo'] ?? 'Sin video registrado') ?></p>
                                                <p><strong>ID del producto:</strong> <?= htmlspecialchars($elemento['idProducto'] ?? 'No registrado') ?></p>
                                                <?php if (!empty($elemento['urlVideo'])): ?>
                                                    <a href="<?= htmlspecialchars($elemento['urlVideo']) ?>" target="_blank" rel="noopener noreferrer">
                                                        <i class="fas fa-external-link-alt"></i> Abrir video
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p>No hay información multimedia registrada.</p>
                                    <?php endif; ?>
                                </section>

                                <section>
                                    <h3><i class="fas fa-image"></i> Imagen del producto</h3>
                                    <?php if (!empty($producto['urlImagen'])): ?>
                                        <img
                                            src="<?= htmlspecialchars($producto['urlImagen']) ?>"
                                            alt="<?= htmlspecialchars($producto['nombre']) ?>"
                                            class="imagenDetalle"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                                        >
                                        <p class="mensajeImagenError" style="display:none;">No se pudo cargar la imagen registrada.</p>
                                    <?php else: ?>
                                        <p>No hay una imagen registrada para este producto.</p>
                                    <?php endif; ?>
                                    <img
                                        src="<?= RECURSOS_IMG_MARCA . '/producto.png' ?>"
                                        alt="Imagen predeterminada"
                                        class="imagenDetalle imagenPredeterminada"
                                    >
                                </section>
                            </div>

                            <div class="pieModal">
                                <button type="button" class="btnEditarDesdeDetalle" data-producto="<?= htmlspecialchars($producto['idProducto']) ?>">
                                    <i class="fas fa-pen"></i> Editar producto
                                </button>
                                <button type="button" class="btnCerrarModal">Cerrar</button>
                            </div>
                        </div>
                    </dialog>
                <?php endforeach; ?>

                <!-- MODALES DE EDICIÓN -->
                <?php foreach ($productos as $producto): ?>
                    <?php
                        $idProducto = $producto['idProducto'];
                        $multimedia = $multimediaProductos[$idProducto] ?? [];
                        $imagenProducto = !empty($producto['urlImagen'])
                            ? $producto['urlImagen']
                            : RECURSOS_IMG_MARCA . '/producto.png';

                        // Si el producto todavía no tiene registros multimedia,
                        // se muestra un bloque vacío para poder crear el primero.
                        $registrosMultimediaEdicion = !empty($multimedia)
                            ? $multimedia
                            : array(
                                array(
                                    'idMultimedia' => 'nuevo',
                                    'descripcion' => '',
                                    'urlImagen1' => null,
                                    'urlImagen2' => null,
                                    'urlImagen3' => null,
                                    'urlImagen4' => null,
                                    'urlVideo' => null,
                                    'idProducto' => $idProducto
                                )
                            );
                    ?>

                    <dialog
                        id="modalEditarProducto<?= $idProducto ?>"
                        class="modalDetalleProducto modalEditarProducto"
                        data-producto="<?= htmlspecialchars($idProducto) ?>"
                    >
                        <div class="contenidoModal">

                            <div class="encabezadoModal">
                                <div>
                                    <span class="modal-subtitulo">Administración del catálogo</span>
                                    <h2>Editar producto</h2>
                                </div>
                                <button type="button" class="btnCerrarModal" aria-label="Cerrar">&times;</button>
                            </div>

                            <div class="cuerpoModal">

                                <section>
                                    <h3><i class="fas fa-box"></i> Información del producto</h3>

                                    <div class="campoModal">
                                        <label for="idProducto<?= $idProducto ?>">ID del producto</label>
                                        <input
                                            type="text"
                                            id="idProducto<?= $idProducto ?>"
                                            value="<?= htmlspecialchars($idProducto) ?>"
                                            readonly
                                        >
                                    </div>

                                    <div class="campoModal">
                                        <label for="nombreProducto<?= $idProducto ?>">Nombre</label>
                                        <input
                                            type="text"
                                            id="nombreProducto<?= $idProducto ?>"
                                            value="<?= htmlspecialchars($producto['nombre'] ?? '') ?>"
                                            maxlength="100"
                                            required
                                        >
                                    </div>

                                    <div class="campoModal">
                                        <label for="descripcionProducto<?= $idProducto ?>">Descripción</label>
                                        <textarea
                                            id="descripcionProducto<?= $idProducto ?>"
                                            rows="4"
                                            required
                                        ><?= htmlspecialchars($producto['descripcion'] ?? '') ?></textarea>
                                    </div>

                                    <div class="campoModal">
                                        <label for="stockProducto<?= $idProducto ?>">Stock</label>
                                        <input
                                            type="number"
                                            id="stockProducto<?= $idProducto ?>"
                                            value="<?= htmlspecialchars($producto['stock'] ?? '') ?>"
                                            min="0"
                                            step="1"
                                            required
                                        >
                                    </div>

                                    <div class="campoImagenProducto">
                                        <label>Imagen principal del producto</label>

                                        <div class="contenedorImagenEdicion">
                                            <img
                                                src="<?= htmlspecialchars($imagenProducto) ?>"
                                                alt="<?= htmlspecialchars($producto['nombre']) ?>"
                                                class="imagenEditarProducto"
                                                onerror="this.onerror=null; this.src='<?= RECURSOS_IMG_MARCA ?>/producto.png';"
                                            >
                                        </div>

                                        <label for="nuevaImagen<?= $idProducto ?>">Cambiar imagen principal</label>
                                        <input
                                            type="file"
                                            id="nuevaImagen<?= $idProducto ?>"
                                            accept="image/jpeg,image/png,image/webp"
                                        >

                                        <input
                                            type="hidden"
                                            id="urlImagenActual<?= $idProducto ?>"
                                            value="<?= htmlspecialchars($producto['urlImagen'] ?? '') ?>"
                                        >

                                        <p>Si no seleccionas una imagen nueva, se conservará la imagen principal actual.</p>
                                    </div>

                                    <div class="campoModal">
                                        <label for="categoriaProducto<?= $idProducto ?>">Categoría</label>
                                        <select id="categoriaProducto<?= $idProducto ?>" required>
                                            <?php foreach ($categorias as $categoria): ?>
                                                <option
                                                    value="<?= htmlspecialchars($categoria['idCategoria']) ?>"
                                                    <?= $producto['idCategoria'] == $categoria['idCategoria'] ? 'selected' : '' ?>
                                                >
                                                    <?= htmlspecialchars($categoria['nombreDescripcion']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="campoModal">
                                        <label for="estadoProducto<?= $idProducto ?>">Estado</label>
                                        <select id="estadoProducto<?= $idProducto ?>" required>
                                            <?php foreach ($estadosProducto as $estado): ?>
                                                <option
                                                    value="<?= htmlspecialchars($estado['idEstadoProducto']) ?>"
                                                    <?= $producto['idEstadoProducto'] == $estado['idEstadoProducto'] ? 'selected' : '' ?>
                                                >
                                                    <?= htmlspecialchars($estado['nombreEstado']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </section>

                                <section>
                                    <h3><i class="fas fa-toggle-on"></i> Información del estado</h3>

                                    <div class="campoModal">
                                        <label>ID del estado actual</label>
                                        <input
                                            type="text"
                                            value="<?= htmlspecialchars($producto['idEstadoProducto'] ?? '') ?>"
                                            readonly
                                        >
                                    </div>

                                    <div class="campoModal">
                                        <label>Nombre del estado actual</label>
                                        <input
                                            type="text"
                                            value="<?= htmlspecialchars($producto['nombreEstado'] ?? '') ?>"
                                            readonly
                                        >
                                    </div>
                                </section>

                                <section>
                                    <h3><i class="fas fa-coins"></i> Costos de producción</h3>

                                    <div class="campoModal">
                                        <label for="costoMateriales<?= $idProducto ?>">Costo de materiales</label>
                                        <input
                                            type="number"
                                            id="costoMateriales<?= $idProducto ?>"
                                            value="<?= htmlspecialchars($producto['costoMateriales'] ?? '') ?>"
                                            min="0"
                                            step="0.01"
                                        >
                                    </div>

                                    <div class="campoModal">
                                        <label for="tiempoProduccion<?= $idProducto ?>">Tiempo de producción (horas)</label>
                                        <input
                                            type="number"
                                            id="tiempoProduccion<?= $idProducto ?>"
                                            value="<?= htmlspecialchars($producto['tiempoProduccion'] ?? '') ?>"
                                            min="0"
                                            step="0.01"
                                            required
                                        >
                                    </div>

                                    <div class="campoModal">
                                        <label for="costoManoObra<?= $idProducto ?>">Costo de mano de obra</label>
                                        <input
                                            type="number"
                                            id="costoManoObra<?= $idProducto ?>"
                                            value="<?= htmlspecialchars($producto['costoManoObra'] ?? '') ?>"
                                            min="0"
                                            step="0.01"
                                        >
                                    </div>

                                    <div class="campoModal">
                                        <label for="porcentajeGanancia<?= $idProducto ?>">Porcentaje de ganancia</label>
                                        <input
                                            type="number"
                                            id="porcentajeGanancia<?= $idProducto ?>"
                                            value="<?= htmlspecialchars($producto['porcentajeGanancia'] ?? '') ?>"
                                            min="0"
                                            step="0.01"
                                        >
                                    </div>

                                    <div class="campoModal">
                                        <label for="precioFinal<?= $idProducto ?>">Precio final</label>
                                        <input
                                            type="number"
                                            id="precioFinal<?= $idProducto ?>"
                                            value="<?= htmlspecialchars($producto['precioFinal'] ?? '') ?>"
                                            min="0"
                                            step="0.01"
                                            required
                                        >
                                    </div>
                                </section>

                                <section>
                                    <h3><i class="fas fa-photo-film"></i> Archivos multimedia</h3>

                                    <?php foreach ($registrosMultimediaEdicion as $elemento): ?>
                                        <?php $idMultimedia = $elemento['idMultimedia']; ?>

                                        <div
                                            class="elementoMultimedia"
                                            data-id-multimedia="<?= htmlspecialchars($idMultimedia) ?>"
                                        >
                                            <div class="campoModal">
                                                <label>
                                                    <?= $idMultimedia === 'nuevo' ? 'Nuevo registro multimedia' : 'ID multimedia' ?>
                                                </label>
                                                <input
                                                    type="text"
                                                    value="<?= $idMultimedia === 'nuevo' ? 'Se asignará al guardar' : htmlspecialchars($idMultimedia) ?>"
                                                    readonly
                                                >
                                            </div>

                                            <div class="campoModal">
                                                <label for="descripcionMultimedia_<?= $idProducto ?>_<?= htmlspecialchars($idMultimedia) ?>">
                                                    Descripción multimedia
                                                </label>
                                                <textarea
                                                    id="descripcionMultimedia_<?= $idProducto ?>_<?= htmlspecialchars($idMultimedia) ?>"
                                                    class="descripcionMultimedia"
                                                    rows="3"
                                                    data-id-multimedia="<?= htmlspecialchars($idMultimedia) ?>"
                                                ><?= htmlspecialchars($elemento['descripcion'] ?? '') ?></textarea>
                                            </div>

                                            <div class="contenedorImagenesAdicionales">
                                                <h4>Imágenes adicionales</h4>

                                                <?php
                                                    $camposImagenesEdicion = array(
                                                        'urlImagen1',
                                                        'urlImagen2',
                                                        'urlImagen3',
                                                        'urlImagen4'
                                                    );
                                                ?>

                                                <?php foreach ($camposImagenesEdicion as $indiceImagen => $campoImagen): ?>
                                                    <?php $urlImagenMultimedia = $elemento[$campoImagen] ?? ''; ?>

                                                    <div class="campoImagenMultimedia">
                                                        <label for="imagenMultimedia_<?= $idProducto ?>_<?= htmlspecialchars($idMultimedia) ?>_<?= $indiceImagen + 1 ?>">
                                                            Imagen adicional <?= $indiceImagen + 1 ?>
                                                        </label>

                                                        <?php if (!empty($urlImagenMultimedia)): ?>
                                                            <img
                                                                src="<?= htmlspecialchars($urlImagenMultimedia) ?>"
                                                                alt="Imagen adicional <?= $indiceImagen + 1 ?>"
                                                                class="imagenMultimediaActual imagenEditarProducto"
                                                                style="display:block;"
                                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                                                            >
                                                            <p class="mensajeImagenError" style="display:none;">No se pudo cargar esta imagen.</p>
                                                        <?php else: ?>
                                                            <img
                                                                src=""
                                                                alt="Vista previa de imagen adicional"
                                                                class="imagenMultimediaActual imagenEditarProducto"
                                                                style="display:none;"
                                                            >
                                                        <?php endif; ?>

                                                        <p class="mensajeImagenVacia" <?= !empty($urlImagenMultimedia) ? 'style="display:none;"' : '' ?>>
                                                            No hay una imagen registrada en este espacio.
                                                        </p>

                                                        <input
                                                            type="file"
                                                            id="imagenMultimedia_<?= $idProducto ?>_<?= htmlspecialchars($idMultimedia) ?>_<?= $indiceImagen + 1 ?>"
                                                            class="inputImagenMultimedia"
                                                            data-id-multimedia="<?= htmlspecialchars($idMultimedia) ?>"
                                                            data-campo="<?= $campoImagen ?>"
                                                            accept="image/jpeg,image/png,image/webp"
                                                        >
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>

                                            <div class="campoModal">
                                                <label for="videoMultimedia_<?= $idProducto ?>_<?= htmlspecialchars($idMultimedia) ?>">
                                                    Video del producto
                                                </label>

                                                <?php if (!empty($elemento['urlVideo'])): ?>
                                                    <video
                                                        class="videoMultimediaActual"
                                                        controls
                                                        preload="metadata"
                                                        style="width:100%; max-width:480px; max-height:280px; background:#000;"
                                                    >
                                                        <source src="<?= htmlspecialchars($elemento['urlVideo']) ?>">
                                                        Tu navegador no puede reproducir este video.
                                                    </video>
                                                <?php else: ?>
                                                    <p class="mensajeVideoVacio">No hay un video registrado.</p>
                                                    <video
                                                        class="videoMultimediaActual"
                                                        controls
                                                        preload="metadata"
                                                        style="display:none; width:100%; max-width:480px; max-height:280px; background:#000;"
                                                    ></video>
                                                <?php endif; ?>

                                                <input
                                                    type="file"
                                                    id="videoMultimedia_<?= $idProducto ?>_<?= htmlspecialchars($idMultimedia) ?>"
                                                    class="inputVideoMultimedia"
                                                    data-id-multimedia="<?= htmlspecialchars($idMultimedia) ?>"
                                                    accept="video/mp4,video/webm,video/ogg"
                                                >

                                                <p>Si no seleccionas un video nuevo, se conservará el video actual.</p>
                                            </div>

                                            <div class="campoModal">
                                                <label>ID del producto asociado</label>
                                                <input type="text" value="<?= htmlspecialchars($idProducto) ?>" readonly>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </section>

                            </div>

                            <div class="pieModal">
                                <button type="button" class="btnCancelarEdicion">Cancelar</button>
                                <button
                                    type="button"
                                    class="btnActualizarProducto"
                                    data-producto="<?= htmlspecialchars($idProducto) ?>"
                                >
                                    <i class="fas fa-save"></i> Actualizar información
                                </button>
                            </div>

                        </div>
                    </dialog>
                <?php endforeach; ?>

                <!-- MODALES DE CAMBIO DE ESTADO -->
                <?php foreach ($productos as $producto): ?>
                    <?php $idProducto = $producto['idProducto']; ?>
                    <dialog id="modalEstadoProducto<?= $idProducto ?>" class="modalDetalleProducto modalConfirmacionEstado">
                        <div class="contenidoModal">
                            <div class="encabezadoModal">
                                <h2>Confirmar cambio de estado</h2>
                                <button type="button" class="btnCerrarModal" aria-label="Cerrar">&times;</button>
                            </div>

                            <div class="cuerpoModal">
                                <div class="iconoConfirmacionEstado">
                                    <i class="fas fa-circle-exclamation"></i>
                                </div>

                                <p>ID del producto: <strong><?= htmlspecialchars($idProducto) ?></strong></p>
                                <p>Nombre: <strong><?= htmlspecialchars($producto['nombre']) ?></strong></p>
                                <p>
                                    <?= ($producto['nombreEstado'] ?? '') === 'Inactivo'
                                        ? '¿Deseas habilitar este producto?'
                                        : '¿Deseas inhabilitar este producto?' ?>
                                </p>
                            </div>

                            <div class="pieModal">
                                <!-- <button type="button" class="btnConfirmarCambioEstado">Sí, continuar</button> -->
                                <button
                                    type="button"
                                    class="btnConfirmarCambioEstado"
                                    data-producto="<?= htmlspecialchars($idProducto) ?>"
                                    data-accion="<?= ($producto['nombreEstado'] ?? '') === 'Inactivo' ? 'activar' : 'inactivar' ?>"
                                >
                                    Sí, continuar
                                </button>
                                <button type="button" class="btnNoCambiarEstado">No, cancelar</button>
                            </div>
                        </div>
                    </dialog>
                <?php endforeach; ?>

                <p id="cantidadProductos" class="cantidadProductos"></p>

                <div id="paginacionProductos" class="paginacion">
                    <button type="button" id="anterior">
                        <i class="fas fa-chevron-left"></i> Anterior
                    </button>
                    <div id="numerosPaginas"></div>
                    <button type="button" id="siguiente">
                        Siguiente <i class="fas fa-chevron-right"></i>
                    </button>
                </div>

                <?php else: ?>

                    <div class="productos-sin-registros">
                        <i class="fas fa-box-open"></i>
                        <h3>No hay productos registrados</h3>
                        <p>Cuando registres productos, aparecerán en este espacio.</p>
                    </div>

                <?php endif; ?>

            </section>

            <!-- RESUMEN -->
            <section class="resumenProductos">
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
            </section>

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

        // PAGINACIÓN Y FILTROS
        const filasPorPagina = 10;
        const filas = $('#tablaProductos tr');

        const campoBusqueda = $('#buscarProducto');
        const botonBuscar = $('#btnBuscarProducto');
        const botonAnterior = $('#anterior');
        const botonSiguiente = $('#siguiente');
        const numerosPaginas = $('#numerosPaginas');
        const paginacion = $('#paginacionProductos');
        const cantidadProductos = $('#cantidadProductos');

        let productosFiltrados = filas;
        let paginaActual = 1;

        function normalizarTexto(texto) {
            return String(texto ?? '')
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .trim();
        }

        function mostrarPagina(pagina) {
            const totalFilas = productosFiltrados.length;
            const totalPaginas = Math.ceil(totalFilas / filasPorPagina);

            paginaActual = Math.min(Math.max(pagina, 1), totalPaginas);

            filas.hide();

            const inicio = (paginaActual - 1) * filasPorPagina;
            const fin = inicio + filasPorPagina;

            productosFiltrados.slice(inicio, fin).show();

            cantidadProductos.text(
                'Mostrando ' + (inicio + 1) + ' a ' +
                Math.min(fin, totalFilas) + ' de ' + totalFilas + ' productos'
            );

            botonAnterior.prop('disabled', paginaActual <= 1);
            botonSiguiente.prop('disabled', paginaActual >= totalPaginas);

            numerosPaginas.empty();

            for (let i = 1; i <= totalPaginas; i++) {
                const boton = $('<button>', {
                    type: 'button',
                    text: i
                });

                if (i === paginaActual) {
                    boton.addClass('pagina-actual');
                }

                boton.on('click', function () {
                    mostrarPagina(i);
                });

                numerosPaginas.append(boton);
            }

            paginacion.toggle(totalFilas > filasPorPagina);
        }

        function buscarProductos() {
            const textoBusqueda = normalizarTexto(campoBusqueda.val());
            const categoriaSeleccionada = normalizarTexto($('#buscarCategoria').val());
            const estadoSeleccionado = normalizarTexto($('#buscarEstado').val());

            productosFiltrados = filas.filter(function () {
                const fila = $(this);

                const nombre = normalizarTexto(fila.attr('data-nombre'));
                const categoria = normalizarTexto(fila.attr('data-categoria'));
                const estado = normalizarTexto(fila.attr('data-estado'));

                return (
                    (!textoBusqueda || nombre.includes(textoBusqueda)) &&
                    (!categoriaSeleccionada || categoria === categoriaSeleccionada) &&
                    (!estadoSeleccionado || estado === estadoSeleccionado)
                );
            });

            if (productosFiltrados.length > 0) {
                mostrarPagina(1);
            } else {
                filas.hide();
                paginacion.hide();
                cantidadProductos.text('No se encontraron productos.');
            }
        }

        botonBuscar.on('click', buscarProductos);

        campoBusqueda.on('keypress', function (evento) {
            if (evento.which === 13) {
                evento.preventDefault();
                buscarProductos();
            }
        });

        $('#buscarCategoria, #buscarEstado').on('change', buscarProductos);

        $('#btnLimpiarFiltros').on('click', function () {
            campoBusqueda.val('');
            $('#buscarCategoria').val('');
            $('#buscarEstado').val('');
            buscarProductos();
        });

        botonAnterior.on('click', function () {
            if (paginaActual > 1) mostrarPagina(paginaActual - 1);
        });

        botonSiguiente.on('click', function () {
            const totalPaginas = Math.ceil(productosFiltrados.length / filasPorPagina);
            if (paginaActual < totalPaginas) mostrarPagina(paginaActual + 1);
        });

        // APERTURA DE MODALES
        $('.btnVerDetalle').on('click', function () {
            const id = $(this).data('producto');
            const modal = document.getElementById('modalProducto' + id);
            if (modal) modal.showModal();
        });

        $('.btnEditarProducto').on('click', function () {
            const id = $(this).data('producto');
            const modal = document.getElementById('modalEditarProducto' + id);
            if (modal) modal.showModal();
        });

        $('.btnEditarDesdeDetalle').on('click', function () {
            const id = $(this).data('producto');
            const modalDetalle = $(this).closest('dialog')[0];
            const modalEditar = document.getElementById('modalEditarProducto' + id);

            if (modalDetalle) modalDetalle.close();
            if (modalEditar) modalEditar.showModal();
        });

        $('.btnCambiarEstadoProducto').on('click', function () {
            const id = $(this).data('producto');
            const modal = document.getElementById('modalEstadoProducto' + id);
            if (modal) modal.showModal();
        });

        // CIERRE DE MODALES
        $('.btnCerrarModal, .btnCancelarEdicion, .btnNoCambiarEstado').on('click', function () {
            const modal = $(this).closest('dialog')[0];
            if (modal) modal.close();
        });

        $('dialog').on('click', function (evento) {
            if (evento.target === this) this.close();
        });


        // CAMBIAR ESTADO DEL PRODUCTO MEDIANTE AJAX
        $('.btnConfirmarCambioEstado').on('click', function () {

            const boton = $(this);
            const idProducto = boton.data('producto');
            const accion = boton.data('accion');

            const modal = document.getElementById('modalEstadoProducto' + idProducto);

            if (!modal) {
                Swal.fire({
                    icon: 'error',
                    title: 'No se encontró el modal del producto.'
                });
                return;
            }

            // DETERMINAR LA RUTA SEGÚN LA ACCIÓN
            let url = '';

            if (accion === 'inactivar') {
                url = '<?= INACTIVAR_PRODUCTO['url'] ?>';
            } else if (accion === 'activar') {
                url = '<?= ACTIVAR_PRODUCTO['url'] ?>';
            } else {
                Swal.fire({
                    target: modal,
                    icon: 'error',
                    title: 'Acción no válida.'
                });
                return;
            }

            boton.prop('disabled', true);
            boton.html('<i class="fas fa-spinner fa-spin"></i> Procesando...');

            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    idProducto: idProducto
                },
                dataType: 'json',

                success: function (respuesta) {

                    if (respuesta.status === 'OK') {

                        Swal.fire({
                            target: modal,
                            icon: respuesta.icon || 'success',
                            title: respuesta.title,
                            text: respuesta.text || '',
                            confirmButtonText: 'Aceptar',
                            allowOutsideClick: false,
                            allowEscapeKey: false
                        }).then(function () {

                            modal.close();

                            window.location.reload();

                        });

                    } else {

                        Swal.fire({
                            target: modal,
                            icon: respuesta.icon || 'error',
                            title: respuesta.title || 'No fue posible cambiar el estado.',
                            text: respuesta.text || '',
                            confirmButtonText: 'Aceptar'
                        });

                    }
                },

                error: function (xhr) {

                    let mensaje = 'Ocurrió un error al comunicarse con el servidor.';

                    if (xhr.responseJSON && xhr.responseJSON.text) {
                        mensaje = xhr.responseJSON.text;
                    } else if (xhr.responseText) {
                        console.error(xhr.responseText);
                    }

                    Swal.fire({
                        target: modal,
                        icon: 'error',
                        title: 'Error al cambiar el estado del producto',
                        text: mensaje
                    });

                },

                complete: function () {

                    boton.prop('disabled', false);
                    boton.text('Sí, continuar');

                }
            });
        });


        // VISTA PREVIA DE IMAGEN PRINCIPAL
        $('input[type="file"][id^="nuevaImagen"]').on('change', function () {
            const archivo = this.files[0];
            if (!archivo) return;

            const id = this.id.replace('nuevaImagen', '');
            const imagen = document.querySelector(
                '#modalEditarProducto' + id + ' .imagenEditarProducto'
            );

            if (imagen) {
                if (imagen.dataset.objectUrl) {
                    URL.revokeObjectURL(imagen.dataset.objectUrl);
                }

                const objectUrl = URL.createObjectURL(archivo);
                imagen.src = objectUrl;
                imagen.dataset.objectUrl = objectUrl;
            }
        });

        // VISTA PREVIA DE IMÁGENES MULTIMEDIA
        $('.inputImagenMultimedia').on('change', function () {
            const archivo = this.files[0];
            if (!archivo) return;

            if (!['image/jpeg', 'image/png', 'image/webp'].includes(archivo.type)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Formato no permitido',
                    text: 'Selecciona una imagen JPG, PNG o WEBP.'
                });
                this.value = '';
                return;
            }

            const contenedor = $(this).closest('.campoImagenMultimedia');
            const imagen = contenedor.find('.imagenMultimediaActual')[0];
            const mensaje = contenedor.find('.mensajeImagenVacia');

            if (!imagen) return;

            if (imagen.dataset.objectUrl) {
                URL.revokeObjectURL(imagen.dataset.objectUrl);
            }

            const objectUrl = URL.createObjectURL(archivo);
            imagen.src = objectUrl;
            imagen.style.display = 'block';
            imagen.dataset.objectUrl = objectUrl;

            mensaje.hide();
            contenedor.find('.mensajeImagenError').hide();
        });

        // VISTA PREVIA DEL VIDEO MULTIMEDIA
        $('.inputVideoMultimedia').on('change', function () {
            const archivo = this.files[0];
            if (!archivo) return;

            if (!['video/mp4', 'video/webm', 'video/ogg'].includes(archivo.type)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Formato no permitido',
                    text: 'Selecciona un video MP4, WEBM u OGG.'
                });
                this.value = '';
                return;
            }

            const contenedor = $(this).closest('.campoModal');
            const video = contenedor.find('.videoMultimediaActual')[0];
            const mensaje = contenedor.find('.mensajeVideoVacio');

            if (!video) return;

            if (video.dataset.objectUrl) {
                URL.revokeObjectURL(video.dataset.objectUrl);
            }

            const objectUrl = URL.createObjectURL(archivo);
            video.pause();
            video.src = objectUrl;
            video.load();
            video.style.display = 'block';
            video.dataset.objectUrl = objectUrl;

            mensaje.hide();
        });

        // ACTUALIZAR PRODUCTO MEDIANTE AJAX
        $('.btnActualizarProducto').on('click', function () {
            const boton = $(this);
            const idProducto = String(boton.data('producto'));
            const modal = document.getElementById('modalEditarProducto' + idProducto);

            if (!modal) {
                Swal.fire({
                    icon: 'error',
                    title: 'No se encontró el formulario de edición.'
                });
                return;
            }

            const nombre = $('#nombreProducto' + idProducto).val().trim();
            const descripcion = $('#descripcionProducto' + idProducto).val().trim();
            const stock = $('#stockProducto' + idProducto).val();
            const idCategoria = $('#categoriaProducto' + idProducto).val();
            const idEstadoProducto = $('#estadoProducto' + idProducto).val();
            const tiempoProduccion = $('#tiempoProduccion' + idProducto).val();
            const precioFinal = $('#precioFinal' + idProducto).val();

            if (!nombre || !descripcion || stock === '' || !idCategoria ||
                !idEstadoProducto || tiempoProduccion === '' || precioFinal === '') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Completa los campos obligatorios.'
                });
                return;
            }

            if (!Number.isInteger(Number(stock)) || Number(stock) < 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Ingresa una cantidad de stock válida.'
                });
                return;
            }

            if (Number(tiempoProduccion) < 0 || Number(precioFinal) < 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'El tiempo y el precio deben ser iguales o mayores a cero.'
                });
                return;
            }

            const formulario = new FormData();

            formulario.append('idProducto', idProducto);
            formulario.append('nombre', nombre);
            formulario.append('descripcion', descripcion);
            formulario.append('stock', stock);
            formulario.append('idCategoria', idCategoria);
            formulario.append('idEstadoProducto', idEstadoProducto);

            formulario.append('costoMateriales', $('#costoMateriales' + idProducto).val());
            formulario.append('tiempoProduccion', tiempoProduccion);
            formulario.append('costoManoObra', $('#costoManoObra' + idProducto).val());
            formulario.append('porcentajeGanancia', $('#porcentajeGanancia' + idProducto).val());
            formulario.append('precioFinal', precioFinal);
            formulario.append('urlImagenActual', $('#urlImagenActual' + idProducto).val());

            const imagenPrincipal = $('#nuevaImagen' + idProducto)[0];
            if (imagenPrincipal && imagenPrincipal.files.length > 0) {
                formulario.append('imagenPrincipal', imagenPrincipal.files[0]);
            }

            // DESCRIPCIÓN, IMÁGENES Y VIDEO DE CADA REGISTRO MULTIMEDIA
            $(modal).find('.elementoMultimedia').each(function () {
                const bloque = $(this);
                const idMultimedia = String(bloque.data('id-multimedia'));

                formulario.append(
                    'descripcionMultimedia_' + idMultimedia,
                    bloque.find('.descripcionMultimedia').val() || ''
                );

                bloque.find('.inputImagenMultimedia').each(function () {
                    if (this.files && this.files.length > 0) {
                        const campo = $(this).data('campo');

                        formulario.append(
                            'imagenMultimedia_' + idMultimedia + '_' + campo,
                            this.files[0]
                        );
                    }
                });

                const video = bloque.find('.inputVideoMultimedia')[0];

                if (video && video.files && video.files.length > 0) {
                    formulario.append(
                        'videoMultimedia_' + idMultimedia,
                        video.files[0]
                    );
                }
            });

            boton.prop('disabled', true);
            boton.html('<i class="fas fa-spinner fa-spin"></i> Actualizando...');

            $.ajax({
                url: '<?= EDITAR_PRODUCTO['url'] ?>',
                type: 'POST',
                data: formulario,
                processData: false,
                contentType: false,
                dataType: 'json',

                success: function (respuesta) {
                    if (respuesta.status === 'OK') {

                        Swal.fire({
                            target: modal,
                            icon: respuesta.icon || 'success',
                            title: respuesta.title || 'Producto actualizado correctamente.',
                            confirmButtonText: 'Aceptar',
                            allowOutsideClick: false,
                            allowEscapeKey: false
                        }).then(function () {

                            // Cerrar el modal después de cerrar SweetAlert2.
                            modal.close();

                            // Recargar la página para visualizar los cambios.
                            window.location.reload();

                        });

                    } else {

                        Swal.fire({
                            target: modal,
                            icon: respuesta.icon || 'error',
                            title: respuesta.title || 'No fue posible actualizar el producto.',
                            text: respuesta.text || '',
                            confirmButtonText: 'Aceptar',
                            allowOutsideClick: false
                        });

                    }
                },

                error: function (xhr) {
                    let mensaje = 'Ocurrió un error al comunicarse con el servidor.';

                    if (xhr.responseJSON && xhr.responseJSON.text) {
                        mensaje = xhr.responseJSON.text;
                    } else if (xhr.responseText) {
                        console.error(xhr.responseText);
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Error al actualizar el producto',
                        text: mensaje
                    });
                },

                complete: function () {
                    boton.prop('disabled', false);
                    boton.html('<i class="fas fa-save"></i> Actualizar información');
                }
            });
        });

        // CARGA INICIAL
        if (filas.length) {
            buscarProductos();
        }

    });
</script>

</body>
</html>