
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Crea tu cuenta en Pequeñas Criaturas y disfruta de nuestros productos artesanales.">
    <meta name="keywords" content="amigurumis, registro, cuenta, tienda, tejidos, flores, accesorios">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <link rel="shortcut icon"
          href="<?= RECURSOS_IMG_MARCA . '/logo.png' ?>"
          type="image/x-icon">

    <link rel="stylesheet" href="<?= RECURSOS_CSS . '/bootstrap.css' ?>">
    <link rel="stylesheet" href="<?= RECURSOS_CSS . '/all.css' ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="<?= RECURSOS_CSS . '/estilos.css' ?>">

    <title>Crear cuenta - Pequeñas Criaturas</title>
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

            <a href="<?= PRINCIPAL_CLIENTE['url'] ?>" class="brand-logo">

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

                <a href="<?= PRINCIPAL_CLIENTE['url'] ?>">Inicio</a>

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
    <main class="register-page">


        <!-- MIGAS DE PAN: ESCRITORIO -->
        <div class="register-breadcrumb container">

            <a href="<?= PRINCIPAL_CLIENTE['url'] ?>">
                Inicio
            </a>

            <i class="fas fa-chevron-right"></i>

            <span>Crear cuenta</span>

        </div>


        <!-- FORMULARIO DE REGISTRO -->
        <section class="register-section container">


            <!-- DECORACIONES SUPERIORES -->
            <div class="register-decoration-top">

                <div class="register-bunny">

                    <img src="<?= RECURSOS_IMG_MARCA . '/producto.png' ?>"
                         alt="Amigurumi artesanal">

                </div>

                <span class="register-heart heart-one">♥</span>
                <span class="register-heart heart-two">♡</span>
                <span class="register-heart heart-three">♥</span>

                <span class="register-flower flower-one">✿</span>
                <span class="register-flower flower-two">✿</span>

            </div>


            <!-- TARJETA -->
            <div class="register-card">


                <div class="register-card-header">

                    <h1>¡Crea tu cuenta!</h1>

                    <span class="register-title-heart">♥</span>

                    <p>
                        Regístrate para realizar tus compras
                        y hacer seguimiento a tus pedidos.
                    </p>

                </div>


                <!-- FORMULARIO -->
                <form id="form_registrar_user"
                      method="POST"
                      action="<?= REGISTRAR_USER['url'] ?>"
                      autocomplete="on">


                    <!-- NOMBRE COMPLETO -->
                    <div class="register-field">

                        <label for="nombre_completo">
                            Nombre completo <span>*</span>
                        </label>

                        <div class="register-input-container">

                            <i class="far fa-user"></i>

                            <input type="text"
                                   id="nombre_completo"
                                   name="nombre_completo"
                                   placeholder="Ingresa tu nombre completo"
                                   autocomplete="name"
                                   required>

                            <span class="field-status"></span>

                        </div>

                        <!-- Se separa para conservar los campos
                             nombre y apellido enviados al backend -->
                        <input type="hidden"
                               id="nombre"
                               name="nombre">

                        <input type="hidden"
                               id="apellido"
                               name="apellido">

                    </div>


                    <!-- CORREO -->
                    <div class="register-field">

                        <label for="correo">
                            Correo electrónico <span>*</span>
                        </label>

                        <div class="register-input-container">

                            <i class="far fa-envelope"></i>

                            <input type="email"
                                   id="correo"
                                   name="correo"
                                   placeholder="ejemplo@correo.com"
                                   autocomplete="email"
                                   required>

                            <span class="field-status"></span>

                        </div>

                    </div>


                    <!-- TELEFONO -->
                    <div class="register-field">

                        <label for="telefono">
                            Número de teléfono <span>*</span>
                        </label>

                        <div class="register-input-container">

                            <i class="fas fa-phone"></i>

                            <input type="tel"
                                   id="telefono"
                                   name="telefono"
                                   placeholder="300 123 4567"
                                   autocomplete="tel"
                                   required>

                            <span class="field-status"></span>

                        </div>

                    </div>


                    <!-- DIRECCION -->
                    <div class="register-field">

                        <label for="direccion">
                            Dirección de residencia <span>*</span>
                        </label>

                        <div class="register-input-container">

                            <i class="fas fa-home"></i>

                            <input type="text"
                                   id="direccion"
                                   name="direccion"
                                   placeholder="Calle, carrera, número, apartamento..."
                                   autocomplete="street-address"
                                   required>

                            <span class="field-status"></span>

                        </div>

                        <small class="register-field-help">
                            Incluye calle, carrera, número, apartamento
                            y cualquier información adicional para la entrega.
                        </small>

                    </div>


                    <!-- CONTRASEÑA -->
                    <div class="register-field">

                        <label for="contrasena">
                            Contraseña <span>*</span>
                        </label>

                        <div class="register-input-container">

                            <i class="fas fa-lock"></i>

                            <input type="password"
                                   id="contrasena"
                                   name="contrasena"
                                   placeholder="Crea una contraseña"
                                   autocomplete="new-password"
                                   required>

                            <button type="button"
                                    class="toggle-password"
                                    data-target="contrasena"
                                    aria-label="Mostrar contraseña">

                                <i class="far fa-eye"></i>

                            </button>

                        </div>


                        <!-- FORTALEZA -->
                        <div class="password-strength">

                            <div class="password-strength-heading">

                                <span>Fortaleza:</span>

                                <strong id="password-strength-text">
                                    Sin contraseña
                                </strong>

                            </div>

                            <div class="password-strength-bar">

                                <span id="password-strength-progress"></span>

                            </div>

                        </div>


                        <!-- REQUISITOS -->
                        <div class="password-requirements">

                            <div class="password-requirement"
                                 id="requirement-length">

                                <i class="far fa-circle"></i>

                                <span>Mínimo ocho caracteres</span>

                            </div>

                            <div class="password-requirement"
                                 id="requirement-letters">

                                <i class="far fa-circle"></i>

                                <span>Combinar letras y números</span>

                            </div>

                            <div class="password-requirement"
                                 id="requirement-special">

                                <i class="far fa-circle"></i>

                                <span>Incluir al menos un carácter especial</span>

                            </div>

                        </div>

                    </div>


                    <!-- CONFIRMAR CONTRASEÑA -->
                    <div class="register-field">

                        <label for="contrasena_confirmar">
                            Confirmar contraseña <span>*</span>
                        </label>

                        <div class="register-input-container">

                            <i class="fas fa-lock"></i>

                            <input type="password"
                                   id="contrasena_confirmar"
                                   name="contrasena_confirmar"
                                   placeholder="Confirma tu contraseña"
                                   autocomplete="new-password"
                                   required>

                            <button type="button"
                                    class="toggle-password"
                                    data-target="contrasena_confirmar"
                                    aria-label="Mostrar contraseña">

                                <i class="far fa-eye"></i>

                            </button>

                            <span class="field-status"></span>

                        </div>

                        <small id="password-match-message"
                               class="password-match-message"></small>

                    </div>


                    <!-- TERMINOS -->
                    <div class="register-legal">

                        <label class="register-checkbox">

                            <input type="checkbox"
                                   id="terminos"
                                   name="terminos"
                                   value="1"
                                   required>

                            <span class="custom-checkbox"></span>

                            <span>
                                Acepto los
                                <a href="#terminos-condiciones">
                                    términos y condiciones
                                </a>.
                                <b>*</b>
                            </span>

                        </label>


                        <label class="register-checkbox">

                            <input type="checkbox"
                                   id="datos_personales"
                                   name="datos_personales"
                                   value="1"
                                   required>

                            <span class="custom-checkbox"></span>

                            <span>
                                Autorizo el tratamiento de mis
                                <a href="#politica-privacidad">
                                    datos personales
                                </a>.
                                <b>*</b>
                            </span>

                        </label>

                    </div>


                    <!-- BOTÓN REGISTRAR -->
                    <button type="button"
                            id="btn-enviar-registro-user"
                            class="register-submit-button">

                        <i class="fas fa-user-plus"></i>

                        Crear cuenta

                    </button>


                    <!-- DIVISOR -->
                    <div class="register-divider">

                        <span></span>

                        <i class="far fa-heart"></i>

                        <span></span>

                    </div>


                    <!-- INICIAR SESIÓN -->
                    <div class="register-login">

                        <p>¿Ya tienes una cuenta?</p>

                        <a href="<?= VISTA_INICIAR_SESION['url'] ?>"
                           class="register-login-button">

                            <i class="fas fa-user"></i>

                            Iniciar sesión

                        </a>

                    </div>


                </form>

            </div>


            <!-- DECORACIONES LATERALES -->
            <div class="register-side-decoration register-decoration-left">

                <img src="<?= RECURSOS_IMG_MARCA . '/producto.png' ?>"
                     alt="Flores tejidas">

            </div>


            <div class="register-side-decoration register-decoration-right">

                <img src="<?= RECURSOS_IMG_MARCA . '/producto.png' ?>"
                     alt="Tejido artesanal">

            </div>


        </section>


        <!-- BENEFICIOS -->
        <section class="register-benefits container">

            <h2>
                Beneficios de registrarte
                <span>♥</span>
            </h2>


            <div class="register-benefits-grid">


                <article class="register-benefit-card">

                    <div class="register-benefit-icon purple">

                        <i class="fas fa-box"></i>

                    </div>

                    <div>

                        <h3>Consultar el estado de los pedidos</h3>

                        <p>
                            Haz seguimiento en tiempo real
                            a cada una de tus compras.
                        </p>

                    </div>

                </article>


                <article class="register-benefit-card">

                    <div class="register-benefit-icon pink">

                        <i class="fas fa-shopping-cart"></i>

                    </div>

                    <div>

                        <h3>Comprar más rápido</h3>

                        <p>
                            Tus datos y dirección se guardan
                            para agilizar futuras compras.
                        </p>

                    </div>

                </article>


                <article class="register-benefit-card">

                    <div class="register-benefit-icon blue">

                        <i class="far fa-heart"></i>

                    </div>

                    <div>

                        <h3>Guardar información</h3>

                        <p>
                            Almacena tus datos de envío
                            y métodos de pago de forma segura.
                        </p>

                    </div>

                </article>


            </div>

        </section>


        <!-- BANNER DE AYUDA -->
        <section class="register-help-banner container">

            <div class="register-help-image">

                <img src="<?= RECURSOS_IMG_MARCA . '/producto.png' ?>"
                     alt="Amigurumi">

            </div>


            <div class="register-help-content">

                <h2>
                    ¿Necesitas ayuda para crear tu cuenta?
                </h2>

                <p>
                    Nuestro equipo está listo para apoyarte.
                </p>

                <a href="https://wa.me/573187860658"
                   class="register-whatsapp-button"
                   target="_blank">

                    <i class="fab fa-whatsapp"></i>

                    Hablar por WhatsApp

                </a>

            </div>


            <div class="register-help-flower">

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
                           target="_blank">

                            <i class="fab fa-instagram"></i>

                        </a>

                        <a href="#" target="_blank">
                            <i class="fab fa-facebook-f"></i>
                        </a>

                        <a href="#" target="_blank">
                            <i class="fab fa-tiktok"></i>
                        </a>

                        <a href="https://wa.me/573187860658" target="_blank">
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
                            <a href="#">Preguntas Frecuentes</a>
                        </li>

                    </ul>

                </div>


                <!-- INFORMACIÓN -->
                <div class="col-md-3">

                    <h5>Información</h5>

                    <ul>

                        <li>
                            <a href="#">Términos y Condiciones</a>
                        </li>

                        <li>
                            <a href="#">Política de Privacidad</a>
                        </li>

                        <li>
                            <a href="#">Política de Envíos</a>
                        </li>

                        <li>
                            <a href="#">Cambios y Devoluciones</a>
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

        <p>Síguenos en nuestras redes ♥</p>

        <div class="footer-social">

            <a href="https://www.instagram.com/peques_criaturas"
               target="_blank">

                <i class="fab fa-instagram"></i>

            </a>

            <a href="#" target="_blank">
                <i class="fab fa-facebook-f"></i>
            </a>

            <a href="#" target="_blank">
                <i class="fab fa-tiktok"></i>
            </a>

            <a href="https://wa.me/573187860658" target="_blank">
                <i class="fab fa-whatsapp"></i>
            </a>

        </div>

        <small>© Pequeñas Criaturas.</small>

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


    <!-- SCRIPT DEL REGISTRO -->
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
               VALIDAR FORTALEZA DE CONTRASEÑA
            ========================================== */

            $('#contrasena').on('input', function() {

                let password = $(this).val();

                let tieneLongitud = password.length >= 8;

                let tieneLetrasNumeros =
                    /[a-zA-Z]/.test(password) &&
                    /[0-9]/.test(password);

                let tieneEspecial =
                    /[^a-zA-Z0-9]/.test(password);

                actualizarRequisito(
                    '#requirement-length',
                    tieneLongitud
                );

                actualizarRequisito(
                    '#requirement-letters',
                    tieneLetrasNumeros
                );

                actualizarRequisito(
                    '#requirement-special',
                    tieneEspecial
                );


                let puntos = 0;

                if (tieneLongitud) puntos++;

                if (tieneLetrasNumeros) puntos++;

                if (tieneEspecial) puntos++;


                let progreso = $('#password-strength-progress');

                let texto = $('#password-strength-text');


                progreso.removeClass(
                    'strength-weak strength-medium strength-strong'
                );


                if (password.length === 0) {

                    progreso.css('width', '0%');

                    texto.text('Sin contraseña');

                } else if (puntos <= 1) {

                    progreso.css('width', '33%')
                            .addClass('strength-weak');

                    texto.text('Débil');

                } else if (puntos === 2) {

                    progreso.css('width', '66%')
                            .addClass('strength-medium');

                    texto.text('Media');

                } else {

                    progreso.css('width', '100%')
                            .addClass('strength-strong');

                    texto.text('Fuerte');

                }


                validarCoincidenciaContrasenas();

            });


            /* ==========================================
               CONFIRMAR CONTRASEÑA
            ========================================== */

            $('#contrasena_confirmar').on('input', function() {

                validarCoincidenciaContrasenas();

            });


            /* ==========================================
               VALIDAR NOMBRE COMPLETO
            ========================================== */

            $('#nombre_completo').on('input', function() {

                let nombreCompleto = $(this).val().trim();

                let partes = nombreCompleto.split(/\s+/);

                $('#nombre').val(partes.shift() || '');

                $('#apellido').val(partes.join(' '));

            });


            /* ==========================================
               ENVÍO DEL REGISTRO
            ========================================== */

            $('#btn-enviar-registro-user').on('click', function(event) {

                event.preventDefault();


                let nombreCompleto =
                    $('#nombre_completo').val().trim();

                let nombre = $('#nombre').val().trim();

                let apellido = $('#apellido').val().trim();

                let telefono = $('#telefono').val().trim();

                let direccion = $('#direccion').val().trim();

                let correo = $('#correo').val().trim();

                let contrasena = $('#contrasena').val();

                let contrasena_confirmar =
                    $('#contrasena_confirmar').val();


                // Validar campos obligatorios

                if (
                    nombreCompleto === '' ||
                    correo === '' ||
                    telefono === '' ||
                    direccion === '' ||
                    contrasena === '' ||
                    contrasena_confirmar === ''
                ) {

                    Swal.fire({
                        icon: 'error',
                        title: 'Completa todos los campos.'
                    });

                    return;

                }


                // Separar nombre y apellido

                if (nombre === '' || apellido === '') {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Ingresa tu nombre y apellido.'
                    });

                    return;

                }


                // Validar formato de correo

                let formatoCorreo =
                    /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                if (!formatoCorreo.test(correo)) {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Ingresa un correo electrónico válido.'
                    });

                    return;

                }


                // Validar teléfono

                if (!/^[0-9+\s()-]{7,20}$/.test(telefono)) {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Ingresa un número de teléfono válido.'
                    });

                    return;

                }


                // Validar contraseñas

                if (contrasena !== contrasena_confirmar) {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Las contraseñas no coinciden.'
                    });

                    return;

                }


                // Validar fortaleza

                if (
                    contrasena.length < 8 ||
                    !/[a-zA-Z]/.test(contrasena) ||
                    !/[0-9]/.test(contrasena) ||
                    !/[^a-zA-Z0-9]/.test(contrasena)
                ) {

                    Swal.fire({
                        icon: 'warning',
                        title: 'La contraseña no cumple los requisitos.'
                    });

                    return;

                }


                // Validar términos

                if (
                    !$('#terminos').is(':checked') ||
                    !$('#datos_personales').is(':checked')
                ) {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Debes aceptar los términos y autorizar el tratamiento de datos.'
                    });

                    return;

                }


                // Validación adicional existente,
                // si está definida en validacion.js

                if (
                    typeof validarRegistroUsuario === 'function' &&
                    !validarRegistroUsuario()
                ) {

                    Swal.fire({
                        icon: 'error',
                        title: 'Verifica los datos ingresados.'
                    });

                    return;

                }


                // Enviar AJAX

                $.ajax({

                    url: '<?= REGISTRAR_USER['url'] ?>',

                    type: 'POST',

                    data: $('#form_registrar_user').serialize(),

                    dataType: 'json',

                    beforeSend: function() {

                        $('#btn-enviar-registro-user')
                            .prop('disabled', true)
                            .html(
                                '<i class="fas fa-spinner fa-spin"></i> Registrando...'
                            );

                    },

                    success: function(res) {
                        // console.log('Respuesta del servidor:', res);

                        if (res.status != 'OK') {

                            Swal.fire({

                                icon: res.icon || 'error',

                                title: res.title ||
                                    'No fue posible crear la cuenta.'

                            });

                        } else {

                            Swal.fire({

                                icon: res.icon || 'success',

                                title: res.title ||
                                    '¡Cuenta creada correctamente!'

                            }).then(function() {

                                window.location.href =
                                    "<?= VISTA_INICIAR_SESION['url'] ?>";

                            });

                        }

                    },

                    error: function(xhr) {

                        console.error(xhr.responseText);

                        Swal.fire({

                            icon: 'error',

                            title: 'Error al registrar',

                            text: 'No fue posible procesar la solicitud. Intenta nuevamente.'

                        });

                    },

                    complete: function() {

                        $('#btn-enviar-registro-user')
                            .prop('disabled', false)
                            .html(
                                '<i class="fas fa-user-plus"></i> Crear cuenta'
                            );

                    }

                });

            });


            /* ==========================================
               FUNCIONES AUXILIARES
            ========================================== */

            function actualizarRequisito(selector, valido) {

                let elemento = $(selector);

                let icono = elemento.find('i');

                if (valido) {

                    elemento.addClass('valid');

                    icono.removeClass('far fa-circle')
                         .addClass('fas fa-check-circle');

                } else {

                    elemento.removeClass('valid');

                    icono.removeClass('fas fa-check-circle')
                         .addClass('far fa-circle');

                }

            }


            function validarCoincidenciaContrasenas() {

                let contrasena = $('#contrasena').val();

                let confirmar = $('#contrasena_confirmar').val();

                let mensaje = $('#password-match-message');

                let contenedor =
                    $('#contrasena_confirmar').closest(
                        '.register-input-container'
                    );


                if (confirmar === '') {

                    mensaje.text('')
                           .removeClass('match-valid match-invalid');

                    contenedor.removeClass('input-valid input-invalid');

                    return;

                }


                if (contrasena === confirmar) {

                    mensaje.html(
                        '<i class="fas fa-check-circle"></i> Las contraseñas coinciden.'
                    );

                    mensaje.addClass('match-valid')
                           .removeClass('match-invalid');

                    contenedor.addClass('input-valid')
                              .removeClass('input-invalid');

                } else {

                    mensaje.html(
                        '<i class="fas fa-exclamation-circle"></i> Las contraseñas no coinciden.'
                    );

                    mensaje.addClass('match-invalid')
                           .removeClass('match-valid');

                    contenedor.addClass('input-invalid')
                              .removeClass('input-valid');

                }

            }


        });

    </script>

</body>
</html>
