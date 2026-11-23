
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Pequeñas Criaturas. Amigurumis, flores tejidas y accesorios artesanales hechos a mano con amor en Colombia.">
    <meta name="keywords" content="amigurumis, tienda, domicilios, colombia, bogota, tejidos, accesorios, flores, personalizados, temporada, especiales">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="shortcut icon" href="<?= RECURSOS_IMG_MARCA . '/logo.png' ?>" type="image/x-icon">

    <link rel="stylesheet" href="<?= RECURSOS_CSS . '/bootstrap.css' ?>">
    <link rel="stylesheet" href="<?= RECURSOS_CSS . '/all.css' ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="<?= RECURSOS_CSS . '/estilos.css' ?>">

    <title>Inicio - Pequeñas Criaturas</title>
</head>

<body>

    <?php
        $categorias = [
            'Amigurumis',
            'Flores tejidas',
            'Accesorios',
            'Temporadas Especiales'
        ];

        $productos = [
            ['nombre' => 'Vaquita Muu', 'precio' => '$89.000', 'categoria' => 'Amigurumi'],
            ['nombre' => 'Ramo de Tulipanes', 'precio' => '$75.000', 'categoria' => 'Flores tejidas'],
            ['nombre' => 'Osito con Corazón', 'precio' => '$85.000', 'categoria' => 'Amigurumi'],
            ['nombre' => 'Girasol Tejido', 'precio' => '$60.000', 'categoria' => 'Flores tejidas'],
            ['nombre' => 'Bolso Tejido Rosa', 'precio' => '$95.000', 'categoria' => 'Accesorios'],
            ['nombre' => 'Dino Amigurumi', 'precio' => '$90.000', 'categoria' => 'Amigurumi']
        ];
    ?>

    <!-- BARRA SUPERIOR -->
    <div class="top-bar">
        <span>
            <i class="far fa-heart"></i>
            Hecho a mano con amor en Colombia 🇨🇴
        </span>

        <span>
            <i class="fas fa-truck"></i>
            Envíos a todo el país
        </span>
    </div>

    <!-- ENCABEZADO -->
    <header class="header-banner">

        <div class="container header-content">

            <a href="<?= PRINCIPAL_CLIENTE['url'] ?>" class="brand-logo">
                <img src="<?= RECURSOS_IMG_MARCA . '/logo.png' ?>"
                     alt="Pequeñas Criaturas"
                     class="logo">
            </a>

            <button class="menu-toggle" id="menu-toggle" aria-label="Abrir menú">
                <i class="fas fa-bars"></i>
            </button>

            <nav class="main-navigation" id="main-navigation">
                <a href="<?= PRINCIPAL_CLIENTE['url'] ?>" class="active">Inicio</a>
                <a href="#categorias">Catálogo</a>
                <a href="#nosotros">Sobre Nosotros</a>
                <a href="#contacto">Contacto</a>
            </nav>

            <div class="header-actions">

                <div class="search-container">
                    <input type="search" placeholder="Buscar productos...">
                    <i class="fas fa-search"></i>
                </div>

                <?php if (isset($_SESSION['usuario'])): ?>

                    <div class="user-actions">

                        <span id="usuario-nombre" class="user-name">
                            <i class="far fa-user"></i>
                            Hola <?php echo $_SESSION['usuario']->getNombre(); ?>
                        </span>

                        <div id="menu-desplegable" class="dropdown-menu">

                            <?php if ($_SESSION['usuario']->getIdRol() == 1): ?>

                                <a href="<?= PRINCIPAL_ADMIN['url'] ?>" class="dropdown-item">
                                    Ir a Panel Admin
                                </a>

                            <?php elseif ($_SESSION['usuario']->getIdRol() == 2): ?>

                                <a href="<?= PRINCIPAL_CLIENTE['url'] ?>" class="dropdown-item">
                                    Inicio
                                </a>

                                <a href="<?= VISTA_PERFIL_USER['url'] ?>" class="dropdown-item">
                                    Mi Cuenta
                                </a>

                            <?php endif; ?>

                            <a class="dropdown-item cerrar-sesion"
                               href="<?= CERRAR_SESION['url'] ?>">
                                <i class="fas fa-sign-out-alt"></i>
                                Salir
                            </a>

                        </div>

                    </div>

                <?php else: ?>

                    <a href="<?= VISTA_INICIAR_SESION['url'] ?>"
                       class="user-icon"
                       title="Iniciar Sesión">
                        <i class="far fa-user"></i>
                    </a>

                <?php endif; ?>

                <a href="#favoritos" class="header-icon desktop-icon" title="Favoritos">
                    <i class="far fa-heart"></i>
                </a>

                <a href="#carrito" class="header-icon cart-icon" title="Carrito">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-counter">0</span>
                </a>

            </div>

        </div>

    </header>


    <!-- CONTENIDO PRINCIPAL -->
    <main>

        <!-- BANNER PRINCIPAL -->
        <section class="hero-section container" id="inicio">

            <div class="hero-content">

                <h1>
                    Detalles tejidos
                    <span>con amor</span>
                    para regalar momentos especiales.
                </h1>

                <p>
                    Descubre amigurumis, flores tejidas y accesorios
                    artesanales elaborados a mano con dedicación
                    para cada ocasión.
                </p>

                <a href="#productos" class="hero-button">
                    Explorar catálogo
                    <i class="fas fa-arrow-right"></i>
                </a>

            </div>

            <div class="hero-image">

                <img src="<?= RECURSOS_IMG_MARCA . '/producto.png' ?>"
                     alt="Detalles tejidos hechos a mano">

                <span class="hero-decoration decoration-one">♡</span>
                <span class="hero-decoration decoration-two">♡</span>

            </div>

            <div class="hero-indicators">
                <span class="active"></span>
                <span></span>
                <span></span>
            </div>

        </section>


        <!-- CATEGORÍAS -->
        <section class="categories-section container" id="categorias">

            <div class="section-title">
                <h2>Explora por categorías</h2>
            </div>

            <div class="categories-grid">

                <?php foreach ($categorias as $categoria): ?>

                    <a href="#productos" class="category-card">

                        <div class="category-image">
                            <img src="<?= RECURSOS_IMG_MARCA . '/producto.png' ?>"
                                 alt="<?= $categoria ?>">
                        </div>

                        <h3><?= $categoria ?></h3>

                        <span class="category-button">
                            Ver productos
                        </span>

                    </a>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- PRODUCTOS DESTACADOS -->
        <section class="products-section container" id="productos">

            <div class="section-title">
                <h2>Productos destacados</h2>
            </div>

            <div class="products-grid">

                <?php foreach ($productos as $producto): ?>

                    <article class="product-card">

                        <div class="product-image">

                            <img src="<?= RECURSOS_IMG_MARCA . '/producto.png' ?>"
                                 alt="<?= $producto['nombre'] ?>">

                        </div>

                        <div class="product-information">

                            <h3><?= $producto['nombre'] ?></h3>

                            <p><?= $producto['categoria'] ?></p>

                            <div class="product-rating">
                                <span>★★★★★</span>
                                <small>(32)</small>
                            </div>

                            <strong><?= $producto['precio'] ?></strong>

                            <a href="#detalle-producto" class="product-button">
                                Ver producto
                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- SOBRE NOSOTROS -->
        <section class="about-section container" id="nosotros">

            <div class="about-image">
                <img src="<?= RECURSOS_IMG_MARCA . '/producto.png' ?>"
                     alt="Productos tejidos artesanalmente">
            </div>

            <div class="about-content">

                <span>Sobre Pequeñas Criaturas ♥</span>

                <h2>Hecho a mano, con amor y dedicación</h2>

                <p>
                    Cada pieza que creamos está tejida a mano con hilos
                    de alta calidad y mucho amor. Nuestros productos son
                    elaborados bajo pedido para garantizar que cada detalle
                    sea único y especial para ti.
                </p>

                <p>
                    Apoyamos un emprendimiento colombiano que cree en el
                    poder de lo hecho a mano.
                </p>

                <a href="#contacto" class="about-button">
                    Leer más
                    <i class="fas fa-arrow-right"></i>
                </a>

            </div>

        </section>


        <!-- BENEFICIOS -->
        <section class="benefits-section container">

            <div class="benefit-card">

                <i class="fas fa-hands"></i>

                <div>
                    <h3>Hecho a mano</h3>
                    <p>Cada producto es tejido artesanalmente con amor.</p>
                </div>

            </div>

            <div class="benefit-card">

                <i class="fas fa-truck"></i>

                <div>
                    <h3>Envíos nacionales</h3>
                    <p>Llevamos nuestros productos a todo Colombia.</p>
                </div>

            </div>

            <div class="benefit-card">

                <i class="fas fa-gift"></i>

                <div>
                    <h3>Productos personalizados</h3>
                    <p>Creamos piezas únicas para cada ocasión especial.</p>
                </div>

            </div>

            <div class="benefit-card">

                <i class="far fa-heart"></i>

                <div>
                    <h3>Atención personalizada</h3>
                    <p>Estamos aquí para ayudarte en lo que necesites.</p>
                </div>

            </div>

        </section>


        <!-- TESTIMONIOS -->
        <section class="testimonials-section container">

            <div class="section-title">
                <h2>Lo que dicen nuestras clientas</h2>
            </div>

            <div class="testimonials-grid">

                <article class="testimonial-card">

                    <div class="testimonial-avatar">
                        <i class="fas fa-user"></i>
                    </div>

                    <div class="testimonial-content">

                        <div class="stars">★★★★★</div>

                        <p>
                            "Los amigurumis son hermosos, se nota el amor
                            en cada detalle. Llegó todo perfecto y en el
                            tiempo acordado."
                        </p>

                        <strong>Laura Gómez</strong>
                        <small>Bogotá, Colombia</small>

                    </div>

                </article>

                <article class="testimonial-card">

                    <div class="testimonial-avatar">
                        <i class="fas fa-user"></i>
                    </div>

                    <div class="testimonial-content">

                        <div class="stars">★★★★★</div>

                        <p>
                            "Pedí un ramo de flores tejidas y quedó
                            espectacular. Ideal para regalar, diferente
                            y que dura para siempre."
                        </p>

                        <strong>María Fernanda R.</strong>
                        <small>Medellín, Colombia</small>

                    </div>

                </article>

                <article class="testimonial-card">

                    <div class="testimonial-avatar">
                        <i class="fas fa-user"></i>
                    </div>

                    <div class="testimonial-content">

                        <div class="stars">★★★★★</div>

                        <p>
                            "Me encantó la calidad y el diseño de los
                            accesorios. Además, la atención fue muy
                            amable y personalizada."
                        </p>

                        <strong>Carolina M.</strong>
                        <small>Cali, Colombia</small>

                    </div>

                </article>

            </div>

        </section>


        <!-- CONTACTO WHATSAPP -->
        <section class="contact-banner container" id="contacto">

            <div class="contact-decoration">
                <i class="fas fa-heart"></i>
            </div>

            <div class="contact-content">

                <h2>¿Necesitas un diseño personalizado?</h2>

                <p>
                    Cuéntanos tu idea y la hacemos realidad.
                </p>

                <a href="https://wa.me/573187860658" class="whatsapp-button" target="_blank">
                    <i class="fab fa-whatsapp"></i>
                    Escríbenos por WhatsApp
                </a>

            </div>

            <div class="contact-image">
                <img src="<?= RECURSOS_IMG_MARCA . '/producto.png' ?>"
                     alt="Detalles tejidos">
            </div>

        </section>


        <!-- FOOTER -->
        <footer class="footer">

            <div class="container py-4">

                <div class="row">

                    <!-- LOGO Y DESCRIPCIÓN -->
                    <div class="col-md-3 footer-brand">

                        <img src="<?= RECURSOS_IMG_MARCA . '/logo.png' ?>"
                             alt="Pequeñas Criaturas"
                             class="logo">

                        <p>
                            Detalles hechos a mano para regalar momentos
                            especiales. Amigurumis, flores tejidas y
                            accesorios artesanales elaborados con amor
                            en Colombia.
                        </p>

                        <div class="footer-social">

                            <a href="https://www.instagram.com/peques_criaturas" target="_blank"><i class="fab fa-instagram"></i></a>
                            <a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" target="_blank"><i class="fab fa-tiktok"></i></a>
                            <a href="https://wa.me/573187860658" target="_blank"><i class="fab fa-whatsapp"></i></a>

                        </div>

                    </div>


                    <!-- ENLACES -->
                    <div class="col-md-3">

                        <h5>Enlaces rápidos</h5>

                        <ul>
                            <li><a href="<?= PRINCIPAL_CLIENTE['url'] ?>">Inicio</a></li>
                            <li><a href="#categorias">Catálogo</a></li>
                            <li><a href="#nosotros">Sobre Nosotros</a></li>
                            <li><a href="#contacto">Contacto</a></li>
                            <li><a href="#">Preguntas Frecuentes</a></li>
                        </ul>

                    </div>


                    <!-- INFORMACIÓN -->
                    <div class="col-md-3">

                        <h5>Información</h5>

                        <ul>
                            <li><a href="#">Términos y Condiciones</a></li>
                            <li><a href="#">Política de Privacidad</a></li>
                            <li><a href="#">Política de Envíos</a></li>
                            <li><a href="#">Cambios y Devoluciones</a></li>
                        </ul>

                    </div>


                    <!-- CONTACTO -->
                    <div class="col-md-3">

                        <h5>Contacto</h5>

                        <p><i class="fas fa-map-marker-alt"></i> Colombia</p>
                        <p><i class="fas fa-phone"></i> +57 318 786 0658</p>
                        <p><i class="far fa-envelope"></i> hola@pequenascriaturas.com</p>
                        <p><i class="far fa-clock"></i> Lunes a sábado 9:00 a.m. - 6:00 p.m.</p>

                    </div>

                </div>

            </div>

        </footer>

    </main>


    <!-- SECCIÓN FINAL -->
    <div class="footer-bottom">

        <div class="container d-flex justify-content-between align-items-center">

            <small>
                © 2026 Pequeñas Criaturas. Todos los derechos reservados.
            </small>

            <small>
                Diseñado con ♥ en Colombia
            </small>

        </div>

    </div>


    <!-- REDES SOCIALES RESPONSIVE -->
    <div class="mobile-social">

        <p>Síguenos en nuestras redes ♥</p>

        <div class="footer-social">

            <a href="https://www.instagram.com/peques_criaturas" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a>
            <a href="#" target="_blank"><i class="fab fa-tiktok"></i></a>
            <a href="https://wa.me/573187860658" target="_blank"><i class="fab fa-whatsapp"></i></a>

        </div>

        <small>© Pequeñas Criaturas.</small>

    </div>


    <!-- NAVEGACIÓN INFERIOR RESPONSIVE -->
    <nav class="mobile-navigation">

        <a href="<?= PRINCIPAL_CLIENTE['url'] ?>" class="active">
            <i class="fas fa-home"></i>
            <span>Inicio</span>
        </a>

        <a href="#categorias">
            <i class="fas fa-th-large"></i>
            <span>Catálogo</span>
        </a>

        <a href="#productos">
            <i class="fas fa-search"></i>
            <span>Buscar</span>
        </a>

        <a href="#carrito">
            <i class="fas fa-shopping-cart"></i>
            <span>Carrito</span>
            <b>0</b>
        </a>

        <?php if (isset($_SESSION['usuario'])): ?>

            <a href="<?= VISTA_PERFIL_USER['url'] ?>">
                <i class="far fa-user"></i>
                <span>Mi cuenta</span>
            </a>

        <?php else: ?>

            <a href="<?= VISTA_INICIAR_SESION['url'] ?>">
                <i class="far fa-user"></i>
                <span>Mi cuenta</span>
            </a>

        <?php endif; ?>

    </nav>


    <!-- SCRIPTS -->
    <script src="<?= RECURSOS_JS . '/jquery.js' ?>"></script>
    <script src="<?= RECURSOS_JS . '/bootstrap.js' ?>"></script>
    <script src="<?= RECURSOS_PLUGINS . '/dist/sweetalert2.all.min.js' ?>"></script>
    <script src="<?= RECURSOS_JS . '/efecto.js' ?>"></script>
    <script src="<?= RECURSOS_JS . '/validacion.js' ?>"></script>

    <script>
        $(document).ready(function() {

            $('#usuario-nombre').click(function(event) {

                event.stopPropagation();

                $('#menu-desplegable').toggle();

            });

            $(document).click(function(event) {

                if (!$(event.target).closest('#usuario-nombre, #menu-desplegable').length) {

                    $('#menu-desplegable').hide();

                }

            });

            $('#menu-toggle').click(function() {

                $('#main-navigation').toggleClass('show-menu');

            });

            $('#main-navigation a').click(function() {

                $('#main-navigation').removeClass('show-menu');

            });

        });
    </script>

</body>
</html>
