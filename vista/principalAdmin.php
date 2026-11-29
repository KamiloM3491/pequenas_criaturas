
<!-- <!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Panel de Administración</title>
</head>

<body>

    <h1>Panel de Administración</h1>

    <?php if (isset($_SESSION['usuario']) && $_SESSION['usuario']->getIdRol() == 1): ?>

        <h2>
            Bienvenido,
            <?= $_SESSION['usuario']->getNombre(); ?>
            <?= $_SESSION['usuario']->getApellido(); ?>
        </h2>

        <p>
            <strong>Rol:</strong>
            Administrador
        </p>

        <h3>Estadísticas</h3>

        <p>
            <strong>Total de clientes registrados:</strong>
            <?php
                if ($totalClientes > 0) {
                    echo $totalClientes;
                } else {
                    echo "No hay usuarios registrados";
                }
            ?>
        </p>

        <h3>Estadísticas de productos</h3>

        <p>
            <strong>Total de productos registrados:</strong>
            <?php
                if ($totalProductos > 0) {
                    echo $totalProductos;
                } else {
                    echo "No hay productos registrados";
                }
            ?>
        </p>

        <p>
            <strong>Total de productos disponibles:</strong>
            <?php
                if ($totalProductosDisponibles   > 0) {
                    echo $totalProductosDisponibles  ;
                } else {
                    echo "No hay productos registrados";
                }
            ?>
        </p>

        <p>
            <strong>Total de productos agotados:</strong>
            <?php
                if ($totalProductosAgotados   > 0) {
                    echo $totalProductosAgotados  ;
                } else {
                    echo "No hay productos registrados";
                }
            ?>
        </p>

        <p>
            <strong>Total de productos inactivos:</strong>
            <?php
                if ($totalProductosInactivos   > 0) {
                    echo $totalProductosInactivos  ;
                } else {
                    echo "No hay productos registrados";
                }
            ?>
        </p>

        <p>
            <strong>Total de categorías existentes:</strong>
            <?php
                if ($totalCategorias  > 0) {
                    echo $totalCategorias ;
                } else {
                    echo "No hay productos registrados";
                }
            ?>
        </p>

        <h3>Estadísticas de pedidos</h3>

        <p>
            <strong>Total de pedidos registrados:</strong>
            <?php
                if ($totalPedidos  > 0) {
                    echo $totalPedidos ;
                } else {
                    echo "No hay productos registrados";
                }
            ?>
        </p>

        <p>
            <strong>Total de pedidos pendientes:</strong>
            <?php
                if ($totalPedidosPendientes  > 0) {
                    echo $totalPedidosPendientes ;
                } else {
                    echo "No hay productos registrados";
                }
            ?>
        </p>

        <p>
            <strong>Total de pedidos enviados:</strong>
            <?php
                if ($totalPedidosEnviados  > 0) {
                    echo $totalPedidosEnviados ;
                } else {
                    echo "No hay productos registrados";
                }
            ?>
        </p>

        <p>
            <strong>Total de pedidos cancelados:</strong>
            <?php
                if ($totalPedidosCancelados  > 0) {
                    echo $totalPedidosCancelados ;
                } else {
                    echo "No hay productos registrados";
                }
            ?>
        </p>

        <h3>Total de productos por categoría</h3>

        <?php if (!empty($productosPorCategoria)): ?>

            <?php foreach ($productosPorCategoria as $categoria): ?>

                <p>
                    <strong>
                        <?= htmlspecialchars($categoria['nombreDescripcion']) ?>:
                    </strong>

                    <?= $categoria['totalProductos'] ?>
                </p>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No hay categorías registradas.</p>

        <?php endif; ?>

        <h3>Productos con stock bajo</h3>

        <p>
            <?php
            if ($totalProductosStockBajo > 0) {
                echo $totalProductosStockBajo . " productos con stock bajo";
            } else {
                echo "No hay productos con stock bajo";
            }
            ?>
        </p>


        <h3>Ventas del día</h3>

        <?php
            if ($totalVentasDiaActual > 0) {
                echo '$' . number_format($totalVentasDiaActual, 0, ',', '.');
            } else {
                echo 'No hay ventas registradas hoy.';
            }
        ?>



        <h3>Ventas del mes</h3>

        <?php
            if ($totalVentasMesActual > 0) {
                echo '$' . number_format($totalVentasMesActual, 0, ',', '.');
            } else {
                echo 'No hay ventas registradas este mes.';
            }
        ?>



        <h3>Ventas del año</h3>

        <?php
            if ($totalVentasAnioActual > 0) {
                echo '$' . number_format($totalVentasAnioActual, 0, ',', '.');
            } else {
                echo 'No hay ventas registradas este año.';
            }
        ?>

        <h3>Últimos pedidos realizados</h3>

        <?php if (!empty($pedidosRecientes)): ?>

            <table>
                <thead>
                    <tr>
                        <th>Pedido</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Total</th>
                        <th>Acción</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach (array_slice($pedidosRecientes, 0, 5) as $pedido): ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars($pedido['idPedido']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($pedido['nombreCliente']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($pedido['fechaPedido']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($pedido['nombreEstado'] ?? 'Sin estado') ?>
                            </td>

                            <td>
                                $<?= number_format($pedido['totalPedido'], 0, ',', '.') ?>
                            </td>

                            <td>
                                <button type="button">
                                    Ver pedido
                                </button>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>
            </table>

        <?php else: ?>

            <p>No hay pedidos recientes.</p>

        <?php endif; ?>



        <h3>Productos vendidos con pago aprobado</h3>

        <?php
            if ($totalProductosVendidosAprobados > 0) {
                echo $totalProductosVendidosAprobados . ' unidades vendidas.';
            } else {
                echo 'No hay productos vendidos con pago aprobado.';
            }
        ?>

        <?php if (!empty($productosVendidosAprobados)): ?>

            <table>
                <thead>
                    <tr>
                        <th>ID Producto</th>
                        <th>Producto</th>
                        <th>Unidades vendidas</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($productosVendidosAprobados as $producto): ?>

                        <tr>
                            <td><?= htmlspecialchars($producto['idProducto']) ?></td>
                            <td><?= htmlspecialchars($producto['nombre']) ?></td>
                            <td><?= htmlspecialchars($producto['totalUnidades']) ?></td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>
            </table>

        <?php else: ?>

            <p>No hay productos vendidos con pago aprobado.</p>

        <?php endif; ?>



        <h3>Productos en pedidos con pago pendiente</h3>

        <?php
            if ($totalProductosPendientesPago > 0) {
                echo $totalProductosPendientesPago . ' unidades pendientes de pago.';
            } else {
                echo 'No hay productos pendientes de pago.';
            }
        ?>

        <?php if (!empty($productosPendientesPago)): ?>

            <table>
                <thead>
                    <tr>
                        <th>ID Producto</th>
                        <th>Producto</th>
                        <th>Unidades pendientes</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($productosPendientesPago as $producto): ?>

                        <tr>
                            <td><?= htmlspecialchars($producto['idProducto']) ?></td>
                            <td><?= htmlspecialchars($producto['nombre']) ?></td>
                            <td><?= htmlspecialchars($producto['totalUnidades']) ?></td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>
            </table>

        <?php else: ?>

            <p>No hay productos pendientes de pago.</p>

        <?php endif; ?>





        <a href="<?= CERRAR_SESION['url'] ?>">
            <button type="button">Cerrar sesión</button>
        </a>

    <?php else: ?>

        <p>No tienes permisos para acceder a esta página.</p>

    <?php endif; ?>

</body>

</html> -->








<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Panel administrativo de Pequeñas Criaturas">

    <link rel="shortcut icon"
          href="<?= RECURSOS_IMG_MARCA . '/logo.png' ?>"
          type="image/x-icon">

    <link rel="stylesheet" href="<?= RECURSOS_CSS . '/bootstrap.css' ?>">
    <link rel="stylesheet" href="<?= RECURSOS_CSS . '/all.css' ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="<?= RECURSOS_CSS . '/estilos_admin.css' ?>">

    <title>Panel administrativo - Pequeñas Criaturas</title>
</head>

<body class="admin-body">

<?php if (isset($_SESSION['usuario']) && $_SESSION['usuario']->getIdRol() == 1): ?>

<div class="admin-layout" id="inicio">

    <!-- ==============================================
         MENÚ LATERAL DESKTOP
    =============================================== -->

    <aside class="admin-sidebar" id="adminSidebar">

        <div class="sidebar-logo">
            <img src="<?= RECURSOS_IMG_MARCA . '/logo.png' ?>"
                 alt="Pequeñas Criaturas">
        </div>

        <nav class="sidebar-navigation">

            <a href="<?= PRINCIPAL_ADMIN['url'] ?>" class="sidebar-link active">
                <i class="fas fa-house"></i>
                <span>Dashboard</span>
            </a>

            <a href="<?= LISTAR_PRODUCTOS['url'] ?>" class="sidebar-link">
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

            <img src="<?= RECURSOS_IMG_MARCA . '/producto.png' ?>"
                 alt="Producto artesanal">

            <div class="sidebar-message">
                <i class="fas fa-heart"></i>

                <p>
                    Hecho a mano<br>
                    con amor en Colombia
                </p>

                <span>🇨🇴</span>
            </div>

        </div>

    </aside>


    <!-- ==============================================
         CONTENIDO PRINCIPAL
    =============================================== -->

    <main class="admin-main">

        <!-- ==========================================
             ENCABEZADO
        =========================================== -->

        <header class="admin-header">

            <button type="button"
                    class="mobile-menu-button"
                    id="menuToggle"
                    aria-label="Abrir menú">
                <i class="fas fa-bars"></i>
            </button>

            <div class="header-title">
                Panel Administrativo
            </div>

            <div class="header-user">

                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>

                <div class="user-information">

                    <strong>
                        <?= htmlspecialchars(
                            $_SESSION['usuario']->getNombre() . ' ' .
                            $_SESSION['usuario']->getApellido(),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </strong>

                    <span>Administradora</span>

                </div>

                <a href="<?= CERRAR_SESION['url'] ?>"
                   class="logout-button">
                    <i class="fas fa-arrow-right-from-bracket"></i>
                    <span>Cerrar sesión</span>
                </a>

            </div>

            <!-- ENCABEZADO EXCLUSIVO MOBILE -->

            <div class="mobile-brand">
                <img src="<?= RECURSOS_IMG_MARCA . '/logo.png' ?>"
                     alt="Pequeñas Criaturas">
            </div>

            <button type="button"
                    class="mobile-notifications"
                    aria-label="Notificaciones">
                <i class="far fa-bell"></i>
            </button>

        </header>


        <!-- ==========================================
             CONTENIDO DEL DASHBOARD
        =========================================== -->

        <div class="admin-content">

            <!-- ======================================
                 TÍTULO DEL DASHBOARD
            ======================================= -->

            <section class="dashboard-heading">

                <div>
                    <h1>Dashboard</h1>

                    <p>
                        Resumen general del estado actual de la tienda.
                    </p>
                </div>

                <div class="dashboard-date">
                    <i class="far fa-calendar-alt"></i>

                    <span>
                        <?= date('d \d\e F \d\e Y') ?>
                    </span>
                </div>

            </section>


            <!-- ======================================
                 DISTRIBUCIÓN SUPERIOR:
                 ESTADÍSTICAS, ACCESOS Y RECORDATORIOS
            ======================================= -->

            <div class="dashboard-main-grid">

                <!-- ==================================
                     COLUMNA IZQUIERDA:
                     ESTADÍSTICAS Y ACCESOS RÁPIDOS
                =================================== -->

                <div class="dashboard-left-content">

                    <!-- ==================================
                         ESTADÍSTICAS PRINCIPALES
                    =================================== -->

                    <section class="statistics-grid">

                        <!-- PRODUCTOS -->

                        <article class="stat-card stat-purple">

                            <div class="stat-icon">
                                <i class="fas fa-cube"></i>
                            </div>

                            <div class="stat-information">

                                <strong>
                                    <?= $totalProductos ?>
                                </strong>

                                <span>Productos registrados</span>

                                <a href="<?= LISTAR_PRODUCTOS['url'] ?>">
                                    Ver catálogo
                                </a>

                            </div>

                        </article>


                        <!-- PEDIDOS PENDIENTES -->

                        <article class="stat-card stat-orange">

                            <div class="stat-icon">
                                <i class="fas fa-clipboard-check"></i>
                            </div>

                            <div class="stat-information">

                                <strong>
                                    <?= $totalPedidosPendientes ?>
                                </strong>

                                <span>Pedidos pendientes</span>

                                <a href="<?= VISTA_GESTION_PEDIDOS['url'] ?>">
                                    Ver pedidos
                                </a>

                            </div>

                        </article>


                        <!-- VENTAS DEL MES -->

                        <article class="stat-card stat-pink">

                            <div class="stat-icon">
                                <i class="fas fa-chart-column"></i>
                            </div>

                            <div class="stat-information">

                                <strong>
                                    $<?= number_format($totalVentasMesActual, 0, ',', '.') ?>
                                </strong>

                                <span>Ventas del mes</span>

                                <a href="<?= VISTA_GENERAR_REPORTES['url'] ?>">
                                    Ver reportes
                                </a>

                            </div>

                        </article>


                        <!-- CLIENTES -->

                        <article class="stat-card stat-blue">

                            <div class="stat-icon">
                                <i class="fas fa-users"></i>
                            </div>

                            <div class="stat-information">

                                <strong>
                                    <?= $totalClientes ?>
                                </strong>

                                <span>Clientes registrados</span>

                                <a href="<?= LISTAR_USUARIOS['url'] ?>">
                                    Ver clientes
                                </a>

                            </div>

                        </article>

                    </section>


                    <!-- ==================================
                         ACCESOS RÁPIDOS
                    =================================== -->

                    <section class="quick-access-section">

                        <div class="section-heading">

                            <h2>
                                <i class="fas fa-bolt"></i>
                                Accesos rápidos
                            </h2>

                        </div>

                        <div class="quick-access-grid">

                            <a href="<?= VISTA_REGISTRAR_PRODUCTOS['url'] ?>"
                               class="quick-access-card quick-purple">

                                <div class="quick-icon">
                                    <i class="fas fa-square-plus"></i>
                                </div>

                                <span>
                                    Registrar<br>producto
                                </span>

                            </a>


                            <a href="<?= VISTA_CALCULAR_COSTOS['url'] ?>"
                               class="quick-access-card quick-orange">

                                <div class="quick-icon">
                                    <i class="fas fa-calculator"></i>
                                </div>

                                <span>
                                    Calcular precio<br>de un producto
                                </span>

                            </a>


                            <a href="<?= VISTA_GESTION_PEDIDOS['url'] ?>"
                               class="quick-access-card quick-pink">

                                <div class="quick-icon">
                                    <i class="fas fa-clipboard-list"></i>
                                </div>

                                <span>
                                    Gestionar<br>pedidos
                                </span>

                            </a>


                            <a href="<?= VISTA_GENERAR_REPORTES['url'] ?>"
                               class="quick-access-card quick-blue">

                                <div class="quick-icon">
                                    <i class="fas fa-file-lines"></i>
                                </div>

                                <span>
                                    Generar<br>reporte
                                </span>

                            </a>

                        </div>

                    </section>

                </div>


                <!-- ==================================
                     COLUMNA DERECHA: RECORDATORIOS
                =================================== -->

                <aside class="dashboard-reminders"
                       id="recordatorios">

                    <div class="reminders-heading">

                        <h2>
                            <i class="far fa-bell"></i>
                            Recordatorios
                        </h2>

                    </div>


                    <!-- PEDIDOS PENDIENTES -->

                    <div class="reminder-card reminder-orange">

                        <div class="reminder-icon">
                            <i class="fas fa-cube"></i>
                        </div>

                        <strong>
                            <?= $totalPedidosPendientes ?>
                        </strong>

                        <span>
                            pedidos pendientes<br>
                            por enviar.
                        </span>

                    </div>


                    <!-- PRODUCTOS CON STOCK BAJO -->

                    <div class="reminder-card reminder-pink">

                        <div class="reminder-icon">
                            <i class="fas fa-triangle-exclamation"></i>
                        </div>

                        <strong>
                            <?= $totalProductosStockBajo ?>
                        </strong>

                        <span>
                            productos con bajo<br>
                            inventario de materiales.
                        </span>

                    </div>


                    <!-- REPORTE MENSUAL -->

                    <div class="reminder-card reminder-blue">

                        <div class="reminder-icon">
                            <i class="far fa-file-lines"></i>
                        </div>

                        <span class="monthly-report-text">
                            Reporte mensual<br>
                            disponible.
                        </span>

                    </div>


                    <!-- BOTÓN DE RECORDATORIOS -->

                    <a href="#recordatorios"
                       class="all-reminders-button">
                        Ver todos los recordatorios
                    </a>


                    <div class="reminders-decoration">

                        <img src="<?= RECURSOS_IMG_MARCA . '/producto.png' ?>"
                             alt="Decoración artesanal">

                        <i class="fas fa-heart"></i>

                    </div>

                </aside>

            </div>


            <!-- ======================================
                 TRES COLUMNAS INFERIORES
                 OCUPAN TODO EL ANCHO DISPONIBLE
            ======================================= -->

            <section class="dashboard-columns">

                <!-- ==================================
                     ÚLTIMOS PEDIDOS
                =================================== -->

                <article class="dashboard-panel orders-panel"
                         id="pedidos">

                    <div class="panel-heading">

                        <h2>
                            <i class="far fa-clipboard"></i>
                            Últimos pedidos
                        </h2>

                    </div>


                    <?php if (!empty($pedidosRecientes)): ?>

                        <div class="orders-table-wrapper">

                            <table class="admin-table">

                                <thead>
                                    <tr>
                                        <th>Pedido</th>
                                        <th>Cliente</th>
                                        <th>Fecha</th>
                                        <th>Estado</th>
                                        <th>Total</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php foreach (array_slice($pedidosRecientes, 0, 5) as $pedido): ?>

                                        <tr>

                                            <td class="order-id">
                                                <?= htmlspecialchars($pedido['idPedido'], ENT_QUOTES, 'UTF-8') ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($pedido['nombreCliente'], ENT_QUOTES, 'UTF-8') ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($pedido['fechaPedido'], ENT_QUOTES, 'UTF-8') ?>
                                            </td>

                                            <td>

                                                <?php

                                                $estado = $pedido['nombreEstado'] ?? 'Sin estado';

                                                $estadoClase = 'status-default';

                                                if (stripos($estado, 'enviado') !== false) {
                                                    $estadoClase = 'status-blue';
                                                } elseif (stripos($estado, 'entregado') !== false) {
                                                    $estadoClase = 'status-green';
                                                } elseif (
                                                    stripos($estado, 'pendiente') !== false ||
                                                    stripos($estado, 'elaboración') !== false
                                                ) {
                                                    $estadoClase = 'status-orange';
                                                } elseif (stripos($estado, 'cancelado') !== false) {
                                                    $estadoClase = 'status-pink';
                                                } elseif (stripos($estado, 'confirmado') !== false) {
                                                    $estadoClase = 'status-purple';
                                                }

                                                ?>

                                                <span class="order-status <?= $estadoClase ?>">
                                                    <?= htmlspecialchars($estado, ENT_QUOTES, 'UTF-8') ?>
                                                </span>

                                            </td>

                                            <td class="order-total">
                                                $<?= number_format($pedido['totalPedido'], 0, ',', '.') ?>
                                            </td>

                                            <td>

                                                <!--
                                                REFERENCIA:
                                                Integrar aquí la ruta para consultar
                                                el detalle del pedido.
                                                -->

                                                <button type="button"
                                                        class="view-order-button"
                                                        disabled>
                                                    Ver pedido
                                                </button>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                    <?php else: ?>

                        <div class="empty-state">

                            <i class="fas fa-clipboard-list"></i>

                            <p>
                                Aún no hay pedidos registrados.
                            </p>

                        </div>

                    <?php endif; ?>


                    <a href="<?= VISTA_GESTION_PEDIDOS['url'] ?>"
                       class="panel-footer-link">

                        Ver todos los pedidos
                        <i class="fas fa-arrow-right"></i>

                    </a>

                </article>


                <!-- ==================================
                     PRODUCTOS MÁS VENDIDOS
                =================================== -->

                <article class="dashboard-panel products-panel">

                    <div class="panel-heading">

                        <h2>
                            <i class="far fa-star"></i>
                            Productos más vendidos
                        </h2>

                    </div>


                    <?php if (!empty($productosVendidosAprobados)): ?>

                        <div class="best-products-list">

                            <?php foreach (array_slice($productosVendidosAprobados, 0, 5) as $producto): ?>

                                <div class="best-product-item">

                                    <div class="best-product-image">

                                        <img src="<?= RECURSOS_IMG_MARCA . '/producto.png' ?>"
                                             alt="<?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?>">

                                    </div>

                                    <div class="best-product-information">

                                        <strong>
                                            <?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?>
                                        </strong>

                                        <span>
                                            <?= htmlspecialchars($producto['totalUnidades'], ENT_QUOTES, 'UTF-8') ?>
                                            unidades vendidas
                                        </span>

                                    </div>

                                    <span class="best-product-indicator">
                                        <i class="fas fa-check"></i>
                                    </span>

                                </div>

                            <?php endforeach; ?>

                        </div>

                    <?php else: ?>

                        <div class="empty-state">

                            <i class="fas fa-box-open"></i>

                            <p>
                                Aún no hay productos vendidos.
                            </p>

                        </div>

                    <?php endif; ?>


                    <a href="<?= LISTAR_PRODUCTOS['url'] ?>"
                       class="panel-footer-link">

                        Ver catálogo completo
                        <i class="fas fa-arrow-right"></i>

                    </a>

                </article>


                <!-- ==================================
                     GRÁFICA DE VENTAS
                =================================== -->

                <article class="dashboard-panel chart-panel"
                         id="reportes">

                    <div class="panel-heading">

                        <h2>
                            <i class="fas fa-chart-column"></i>
                            Ventas de los últimos meses
                        </h2>

                    </div>


                    <!--
                    REFERENCIA PARA FUTURA FUNCIONALIDAD:

                    La gráfica está preparada visualmente.

                    Cuando el controlador proporcione los datos
                    históricos mensuales, se integrará aquí el
                    conjunto de datos y la representación gráfica.

                    No se utilizan cifras ficticias.
                    -->

                    <div class="sales-chart-placeholder">

                        <div class="chart-y-axis">
                            <span>$3.000.000</span>
                            <span>$2.000.000</span>
                            <span>$1.000.000</span>
                            <span>$0</span>
                        </div>

                        <div class="chart-content">

                            <div class="chart-grid-lines">
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>

                            <div class="chart-empty-message">

                                <i class="fas fa-chart-line"></i>

                                <span>
                                    Aún no hay datos históricos disponibles.
                                </span>

                            </div>

                        </div>

                    </div>


                    <div class="chart-month-labels">
                        <span>Nov</span>
                        <span>Dic</span>
                        <span>Ene</span>
                        <span>Feb</span>
                        <span>Mar</span>
                        <span>Abr</span>
                    </div>


                    <div class="chart-total">

                        <span>Total de ventas (mes)</span>

                        <strong>
                            $<?= number_format($totalVentasMesActual, 0, ',', '.') ?>
                        </strong>

                    </div>

                </article>

            </section>


            <!-- ======================================
                 MENSAJE INFORMATIVO
            ======================================= -->

            <section class="admin-information">

                <i class="fas fa-circle-info"></i>

                <p>
                    Cada producto es elaborado artesanalmente con
                    dedicación y amor. Los tiempos de producción
                    pueden variar según la complejidad del pedido
                    y la disponibilidad de materiales.
                </p>

            </section>


            <!-- ======================================
                 AYUDA Y WHATSAPP
            ======================================= -->

            <section class="admin-help">

                <div class="help-icon">
                    <i class="fab fa-whatsapp"></i>
                </div>

                <div class="help-information">

                    <strong>
                        ¿Necesitas ayuda o tienes alguna duda?
                    </strong>

                    <span>
                        Estoy aquí para ayudarte.
                    </span>

                    <!--
                    REFERENCIA:
                    Incorporar aquí el enlace de WhatsApp
                    de la administradora cuando esté disponible.
                    -->

                    <span class="help-button">
                        Hablar por WhatsApp
                    </span>

                </div>

                <img src="<?= RECURSOS_IMG_MARCA . '/producto.png' ?>"
                     alt="Amigurumi">

            </section>


            <!-- ======================================
                 PIE DE PÁGINA
            ======================================= -->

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

        </div>

    </main>


    <!-- ==============================================
         NAVEGACIÓN INFERIOR MOBILE
    =============================================== -->

    <nav class="mobile-bottom-navigation">

        <a href="<?= PRINCIPAL_ADMIN['url'] ?>" class="mobile-nav-item active">
            <i class="fas fa-house"></i>
            <span>Inicio</span>
        </a>

        <a href="<?= LISTAR_PRODUCTOS['url'] ?>" class="mobile-nav-item">
            <i class="fas fa-cube"></i>
            <span>Productos</span>
        </a>

        <a href="<?= VISTA_GESTION_PEDIDOS['url'] ?>" class="mobile-nav-item">
            <i class="far fa-clipboard"></i>
            <span>Pedidos</span>
        </a>

        <a href="<?= VISTA_GENERAR_REPORTES['url'] ?>" class="mobile-nav-item">
            <i class="fas fa-chart-column"></i>
            <span>Reportes</span>
        </a>

        <a href="#configuracion" class="mobile-nav-item">
            <i class="fas fa-gear"></i>
            <span>Configuración</span>
        </a>

    </nav>


<?php else: ?>

    <div class="admin-access-denied">

        <i class="fas fa-lock"></i>

        <h2>Acceso restringido</h2>

        <p>
            No tienes permisos para acceder a esta página.
        </p>

    </div>

<?php endif; ?>


<script>

    /* =========================================
       MENÚ RESPONSIVE
    ========================================= */

    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('adminSidebar');

    if (menuToggle && sidebar) {

        menuToggle.addEventListener('click', function () {

            sidebar.classList.toggle('sidebar-open');

            const icon = this.querySelector('i');

            if (sidebar.classList.contains('sidebar-open')) {
                icon.classList.replace('fa-bars', 'fa-xmark');
            } else {
                icon.classList.replace('fa-xmark', 'fa-bars');
            }

        });

    }


    /* =========================================
       NAVEGACIÓN MOBILE
    ========================================= */

    const mobileNavItems = document.querySelectorAll('.mobile-nav-item');

    mobileNavItems.forEach(item => {

        item.addEventListener('click', function () {

            mobileNavItems.forEach(nav => {
                nav.classList.remove('active');
            });

            this.classList.add('active');

        });

    });


    /* =========================================
       CERRAR MENÚ AL SELECCIONAR UNA OPCIÓN
    ========================================= */

    document.querySelectorAll('.sidebar-link').forEach(link => {

        link.addEventListener('click', function () {

            if (sidebar) {
                sidebar.classList.remove('sidebar-open');
            }

            if (menuToggle) {

                const icon = menuToggle.querySelector('i');

                if (icon) {
                    icon.classList.replace('fa-xmark', 'fa-bars');
                }

            }

        });

    });

</script>

</body>
</html>

