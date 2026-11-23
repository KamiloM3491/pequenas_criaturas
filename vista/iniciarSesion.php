
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Inicia sesión en Pequeñas Criaturas y accede a tus pedidos y productos favoritos.">
    <meta name="keywords" content="amigurumis, iniciar sesión, cuenta, tienda, tejidos, flores, accesorios">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <link rel="shortcut icon"
          href="<?= RECURSOS_IMG_MARCA . '/logo.png' ?>"
          type="image/x-icon">

    <link rel="stylesheet" href="<?= RECURSOS_CSS . '/bootstrap.css' ?>">
    <link rel="stylesheet" href="<?= RECURSOS_CSS . '/all.css' ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="<?= RECURSOS_CSS . '/estilos.css' ?>">

    <title>Iniciar sesión - Pequeñas Criaturas</title>
</head>

<body>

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

            <a href="<?= PRINCIPAL_CLIENTE['url'] ?>"
               class="brand-logo">

                <img src="<?= RECURSOS_IMG_MARCA . '/logo.png' ?>"
                     alt="Pequeñas Criaturas"
                     class="logo">

            </a>


            <!-- BOTÓN REGRESAR RESPONSIVE -->
            <a href="<?= PRINCIPAL_CLIENTE['url'] ?>"
               class="register-back-button"
               title="Volver al inicio">

                <i class="fas fa-arrow-left"></i>

            </a>


            <!-- MENÚ -->
            <button class="menu-toggle"
                    id="menu-toggle"
                    aria-label="Abrir menú">

                <i class="fas fa-bars"></i>

            </button>


            <nav class="main-navigation" id="main-navigation">

                <a href="<?= PRINCIPAL_CLIENTE['url'] ?>">
                    Inicio
                </a>

                <a href="<?= PRINCIPAL_CLIENTE['url'] ?>#categorias">
                    Catálogo
                </a>

                <a href="<?= PRINCIPAL_CLIENTE['url'] ?>#nosotros">
                    Sobre Nosotros
                </a>

                <a href="<?= PRINCIPAL_CLIENTE['url'] ?>#contacto">
                    Contacto
                </a>

            </nav>


            <!-- ACCIONES DEL ENCABEZADO -->
            <div class="header-actions">

                <div class="search-container">

                    <input type="search"
                           placeholder="Buscar productos...">

                    <i class="fas fa-search"></i>

                </div>


                <?php if (isset($_SESSION['usuario'])): ?>

                    <div class="user-actions d-flex align-items-center">

                        <span class="user-name">

                            <i class="far fa-user"></i>

                            Hola <?= $_SESSION['usuario']->getNombre(); ?>

                        </span>


                        <a class="nav-link cerrar-sesion ms-3"
                           href="<?= CERRAR_SESION['url'] ?>"
                           title="Cerrar Sesión">

                            <i class="fas fa-sign-out-alt"></i>
                            Cerrar Sesión

                        </a>


                        <?php if ($_SESSION['usuario']->getIdRol() == 1): ?>

                            <a href="<?= PRINCIPAL_ADMIN['url'] ?>"
                               class="btn btn-link ms-3"
                               title="Panel Admin">

                                Ir a Panel Admin

                            </a>

                        <?php elseif ($_SESSION['usuario']->getIdRol() == 2): ?>

                            <a href="<?= VISTA_PERFIL_USER['url'] ?>"
                               class="btn btn-link ms-3"
                               title="Mi Perfil">

                                Ir a Mi Perfil

                            </a>

                        <?php endif; ?>

                    </div>

                <?php else: ?>

                    <a href="<?= VISTA_INICIAR_SESION['url'] ?>"
                       class="user-icon"
                       title="Iniciar Sesión">

                        <i class="fas fa-user-circle"></i>

                    </a>

                <?php endif; ?>


                <a href="#favoritos"
                   class="header-icon desktop-icon"
                   title="Favoritos">

                    <i class="far fa-heart"></i>

                </a>


                <a href="#carrito"
                   class="header-icon cart-icon"
                   title="Carrito">

                    <i class="fas fa-shopping-cart"></i>

                    <span class="cart-counter">0</span>

                </a>

            </div>

        </div>

    </header>


    <!-- CONTENIDO PRINCIPAL -->
    <main class="login-page">


        <!-- MIGAS DE PAN: ESCRITORIO -->
        <div class="register-breadcrumb container">

            <a href="<?= PRINCIPAL_CLIENTE['url'] ?>">
                Inicio
            </a>

            <i class="fas fa-chevron-right"></i>

            <span>Iniciar sesión</span>

        </div>


        <!-- SECCIÓN DE LOGIN -->
        <section class="login-section container">


            <!-- DECORACIONES SUPERIORES -->
            <div class="login-decoration-top">

                <div class="login-bunny">

                    <img src="<?= RECURSOS_IMG_MARCA . '/producto.png' ?>"
                         alt="Amigurumi artesanal">

                </div>


                <span class="login-heart heart-one">♥</span>

                <span class="login-heart heart-two">♡</span>

                <span class="login-heart heart-three">♥</span>


                <span class="login-flower flower-one">✿</span>

                <span class="login-flower flower-two">✿</span>

            </div>


            <!-- TARJETA -->
            <div class="login-card">


                <!-- ENCABEZADO -->
                <div class="login-card-header">

                    <h1>¡Bienvenido nuevamente!</h1>

                    <span class="login-title-heart">♥</span>

                    <p>
                        Inicia sesión para continuar con tu compra
                        o consultar tus pedidos.
                    </p>

                </div>


                <!-- FORMULARIO -->
                <form id="form_iniciar_sesion"
                      method="POST"
                      action="<?= LOGUEAR['url'] ?>"
                      autocomplete="on">


                    <!-- CORREO -->
                    <div class="login-field">

                        <label for="correo">
                            Correo electrónico
                        </label>

                        <div class="login-input-container">

                            <i class="far fa-envelope"></i>

                            <input type="email"
                                   id="correo"
                                   name="correo"
                                   placeholder="Ingresa tu correo electrónico"
                                   autocomplete="email"
                                   required>

                        </div>

                    </div>


                    <!-- CONTRASEÑA -->
                    <div class="login-field">

                        <label for="contrasena">
                            Contraseña
                        </label>

                        <div class="login-input-container">

                            <i class="fas fa-lock"></i>

                            <input type="password"
                                   id="contrasena"
                                   name="contrasena"
                                   placeholder="Ingresa tu contraseña"
                                   autocomplete="current-password"
                                   required>


                            <!-- MOSTRAR / OCULTAR -->
                            <button type="button"
                                    class="toggle-password"
                                    data-target="contrasena"
                                    aria-label="Mostrar contraseña">

                                <i class="far fa-eye"></i>

                            </button>

                        </div>

                    </div>


                    <!-- OPCIONES DE SESIÓN -->
                    <div class="login-options">


                        <!-- RECORDAR SESIÓN -->
                        <label class="login-checkbox">

                            <input type="checkbox"
                                   id="recordar_sesion"
                                   name="recordar_sesion"
                                   value="1">

                            <span class="custom-checkbox"></span>

                            <span>
                                Recordar mi sesión
                            </span>

                        </label>


                        <!-- RECUPERAR CONTRASEÑA -->
                        <a href="#recuperar-contrasena"
                           class="login-forgot-password">

                            ¿Olvidaste tu contraseña?

                        </a>


                    </div>


                    <!-- BOTÓN INICIAR SESIÓN -->
                    <button type="button"
                            id="btn-enviar-sesion"
                            class="login-submit-button">

                        <i class="fas fa-lock"></i>

                        Iniciar sesión

                    </button>


                    <!-- DIVISOR -->
                    <div class="login-divider">

                        <span></span>

                        <i class="far fa-circle"></i>

                        <span></span>

                    </div>


                    <!-- CREAR CUENTA -->
                    <div class="login-register">

                        <p>
                            ¿Aún no tienes una cuenta?
                        </p>

                        <a href="<?= VISTA_REGISTRAR_USER['url'] ?>"
                           class="login-register-button">

                            <i class="fas fa-user-plus"></i>

                            Crear cuenta

                        </a>

                    </div>


                </form>

            </div>


            <!-- DECORACIONES LATERALES -->
            <div class="register-side-decoration register-decoration-left">

                <img src="<?= RECURSOS_IMG_MARCA . '/producto.png' ?>"
                     alt="Amigurumi artesanal">

            </div>


            <div class="register-side-decoration register-decoration-right">

                <img src="<?= RECURSOS_IMG_MARCA . '/producto.png' ?>"
                     alt="Flores tejidas">

            </div>


        </section>


        <!-- BENEFICIOS -->
        <section class="login-benefits container">

            <h2>
                Beneficios de tener una cuenta
                <span>♥</span>
            </h2>


            <div class="login-benefits-grid">


                <!-- BENEFICIO 1 -->
                <article class="login-benefit-card">

                    <div class="login-benefit-icon purple">

                        <i class="fas fa-box"></i>

                    </div>

                    <div>

                        <h3>
                            Consultar el estado de tus pedidos
                        </h3>

                        <p>
                            Mantente al tanto del progreso
                            de cada compra.
                        </p>

                    </div>

                </article>


                <!-- BENEFICIO 2 -->
                <article class="login-benefit-card">

                    <div class="login-benefit-icon pink">

                        <i class="far fa-heart"></i>

                    </div>

                    <div>

                        <h3>
                            Guardar productos favoritos
                        </h3>

                        <p>
                            Crea tu lista de favoritos y
                            encuéntralos siempre.
                        </p>

                    </div>

                </article>


                <!-- BENEFICIO 3 -->
                <article class="login-benefit-card">

                    <div class="login-benefit-icon blue">

                        <i class="fas fa-shopping-cart"></i>

                    </div>

                    <div>

                        <h3>
                            Comprar más rápido
                        </h3>

                        <p>
                            Tus datos guardados para
                            una compra fácil y segura.
                        </p>

                    </div>

                </article>


            </div>

        </section>


        <!-- BANNER DE AYUDA -->
        <section class="login-help-banner container">


            <!-- IMAGEN -->
            <div class="login-help-image">

                <img src="<?= RECURSOS_IMG_MARCA . '/producto.png' ?>"
                     alt="Amigurumi artesanal">

            </div>


            <!-- CONTENIDO -->
            <div class="login-help-content">

                <h2>
                    ¿Necesitas ayuda para ingresar?
                </h2>

                <p>
                    Nuestro equipo está listo para ayudarte.
                </p>

                <a href="https://wa.me/573187860658"
                   class="login-whatsapp-button"
                   target="_blank"
                   rel="noopener noreferrer">

                    <i class="fab fa-whatsapp"></i>

                    Hablar por WhatsApp

                </a>

            </div>


            <!-- FLORES -->
            <div class="login-help-flower">

                <img src="<?= RECURSOS_IMG_MARCA . '/producto.png' ?>"
                     alt="Flores tejidas">

            </div>


        </section>


    </main>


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

                        <a href="https://www.instagram.com/peques_criaturas"
                           target="_blank"
                           rel="noopener noreferrer">

                            <i class="fab fa-instagram"></i>

                        </a>


                        <a href="#"
                           target="_blank">

                            <i class="fab fa-facebook-f"></i>

                        </a>


                        <a href="#"
                           target="_blank">

                            <i class="fab fa-tiktok"></i>

                        </a>


                        <a href="https://wa.me/573187860658"
                           target="_blank"
                           rel="noopener noreferrer">

                            <i class="fab fa-whatsapp"></i>

                        </a>

                    </div>

                </div>


                <!-- ENLACES -->
                <div class="col-md-3">

                    <h5>Enlaces rápidos</h5>

                    <ul>

                        <li>
                            <a href="<?= PRINCIPAL_CLIENTE['url'] ?>">
                                Inicio
                            </a>
                        </li>

                        <li>
                            <a href="<?= PRINCIPAL_CLIENTE['url'] ?>#categorias">
                                Catálogo
                            </a>
                        </li>

                        <li>
                            <a href="<?= PRINCIPAL_CLIENTE['url'] ?>#nosotros">
                                Sobre Nosotros
                            </a>
                        </li>

                        <li>
                            <a href="<?= PRINCIPAL_CLIENTE['url'] ?>#contacto">
                                Contacto
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                Preguntas Frecuentes
                            </a>
                        </li>

                    </ul>

                </div>


                <!-- INFORMACIÓN -->
                <div class="col-md-3">

                    <h5>Información</h5>

                    <ul>

                        <li>
                            <a href="#">
                                Términos y Condiciones
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                Política de Privacidad
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                Política de Envíos
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                Cambios y Devoluciones
                            </a>
                        </li>

                    </ul>

                </div>


                <!-- CONTACTO -->
                <div class="col-md-3">

                    <h5>Contacto</h5>

                    <p>
                        <i class="fas fa-map-marker-alt"></i>
                        Colombia
                    </p>

                    <p>
                        <i class="fas fa-phone"></i>
                        +57 318 786 0658
                    </p>

                    <p>
                        <i class="far fa-envelope"></i>
                        hola@pequenascriaturas.com
                    </p>

                    <p>
                        <i class="far fa-clock"></i>
                        Lunes a sábado 9:00 a.m. - 6:00 p.m.
                    </p>

                </div>


            </div>

        </div>

    </footer>


    <!-- FOOTER INFERIOR -->
    <div class="footer-bottom">

        <div class="container d-flex justify-content-between align-items-center">

            <small>
                © 2026 Pequeñas Criaturas.
                Todos los derechos reservados.
            </small>

            <small>
                Diseñado con ♥ en Colombia
            </small>

        </div>

    </div>


    <!-- REDES SOCIALES RESPONSIVE -->
    <div class="mobile-social">

        <p>
            Síguenos en nuestras redes ♥
        </p>


        <div class="footer-social">

            <a href="https://www.instagram.com/peques_criaturas"
               target="_blank"
               rel="noopener noreferrer">

                <i class="fab fa-instagram"></i>

            </a>


            <a href="#"
               target="_blank">

                <i class="fab fa-facebook-f"></i>

            </a>


            <a href="#"
               target="_blank">

                <i class="fab fa-tiktok"></i>

            </a>


            <a href="https://wa.me/573187860658"
               target="_blank"
               rel="noopener noreferrer">

                <i class="fab fa-whatsapp"></i>

            </a>

        </div>


        <small>
            © Pequeñas Criaturas.
        </small>

    </div>


    <!-- NAVEGACIÓN INFERIOR RESPONSIVE -->
    <nav class="mobile-navigation">


        <a href="<?= PRINCIPAL_CLIENTE['url'] ?>">

            <i class="fas fa-home"></i>

            <span>Inicio</span>

        </a>


        <a href="<?= PRINCIPAL_CLIENTE['url'] ?>#categorias">

            <i class="fas fa-th-large"></i>

            <span>Catálogo</span>

        </a>


        <a href="<?= PRINCIPAL_CLIENTE['url'] ?>#productos">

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


    <!-- SCRIPT DEL LOGIN -->
    <script>

        $(document).ready(function() {


            /* ==========================================
               MENÚ RESPONSIVE
            ========================================== */

            $('#menu-toggle').click(function() {

                $('#main-navigation').toggleClass('show-menu');

            });


            $('#main-navigation a').click(function() {

                $('#main-navigation').removeClass('show-menu');

            });


            /* ==========================================
               MOSTRAR / OCULTAR CONTRASEÑA
            ========================================== */

            $('.toggle-password').on('click', function() {

                let target = $(this).data('target');

                let input = $('#' + target);

                let icon = $(this).find('i');


                if (input.attr('type') === 'password') {

                    input.attr('type', 'text');

                    icon.removeClass('fa-eye')
                        .addClass('fa-eye-slash');

                } else {

                    input.attr('type', 'password');

                    icon.removeClass('fa-eye-slash')
                        .addClass('fa-eye');

                }

            });


            /* ==========================================
               INICIAR SESIÓN
            ========================================== */

            $('#btn-enviar-sesion').on('click', function() {


                if (validarInicioSesion()) {


                    $.ajax({

                        url: '<?= INICIAR_SESION['url'] ?>',

                        type: 'POST',

                        data: $('#form_iniciar_sesion').serialize(),

                        success: function(res) {


                            console.log(res);


                            if (res.status != 'OK') {


                                $('#form_iniciar_sesion').trigger("reset");


                                Swal.fire({

                                    icon: res.icon,

                                    title: res.title

                                });


                            } else {


                                Swal.fire({

                                    icon: res.icon,

                                    title: res.title

                                }).then(() => {


                                    $('#form_iniciar_sesion').submit();


                                });


                            }

                        }

                    });


                } else {


                    Swal.fire({

                        icon: 'error',

                        title: 'Los campos no pueden estar vacíos.'

                    });


                }


            });


        });

    </script>

</body>
</html>
