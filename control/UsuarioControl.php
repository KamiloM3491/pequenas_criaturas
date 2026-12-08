<?php


namespace control;

// Mostrar errores para depurar
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Cargar el autoload de Dompdf (con la ruta correcta)
// Esto debe estar antes de la clase para que las clases de Dompdf se carguen correctamente
require_once __DIR__ . '/../lib/dompdf/autoload.inc.php';  

// define('RECURSOS_UPLOAD_PDF', PROYECTO . 'vista/uploads/reportes');


use control\Sesion;
use modelo\dao\PrincipalDAO;
use modelo\dao\UsuarioDAO;
use modelo\dao\ProductoDAO;
use modelo\dao\PedidoDAO;
use modelo\dao\DetallePedidoDAO;
use modelo\dao\PagoDAO;
use modelo\dao\CostoProduccionDAO;
use modelo\dao\MultimediaDAO;
use PDO;

use Dompdf\Dompdf;  
use Dompdf\Options;


class UsuarioControl extends Sesion
{

    private $usuarioDAO;
    private $productoDAO;
    private $pedidoDAO;
    private $detallePedidoDAO;
    private $pagoDAO;
    private $principalDAO;
    private $costoProduccionDAO;
    private $multimediaDAO;
    // private $conexionBD;

    public function __construct(&$cnn)
    {
        parent::__construct($cnn);
        $this->usuarioDAO = new UsuarioDAO($cnn, 'usuario');
        $this->productoDAO = new ProductoDAO($cnn, 'producto');
        $this->pedidoDAO = new PedidoDAO($cnn, 'pedido');
        $this->detallePedidoDAO = new DetallePedidoDAO($cnn, 'detallepedido');
        $this->pagoDAO = new PagoDAO($cnn, 'pago');
        $this->principalDAO = new PrincipalDAO($cnn, 'recursos_principal');
        $this->costoProduccionDAO = new CostoProduccionDAO($cnn, 'costoproduccion');
        $this->multimediaDAO = new MultimediaDAO($cnn, 'multimedia');
    }

    // FLUJO INICIR SESIÓN
    function vistaIniciarSesion()
    {
        include RUTA_PRINCIPAL . '/vista/iniciarSesion.php';
    }


    // LOGUEAR CON CLAVE ENCRIPTADA
    function loguear()
    {
        $correo = $_POST['correo'];
        $claveEncrip = md5($_POST['contrasena']);
        $resultado = $this->usuarioDAO->autenticar($correo, $claveEncrip);
        $_SESSION['usuario'] = $resultado;
        if ($_SESSION['usuario']->getIdRol() == 1) {
            header('Location:' . PRINCIPAL_ADMIN['url']);
            return;
        } elseif ($_SESSION['usuario']->getIdRol() == 2) {
            // header('Location: ' . PRINCIPAL_CLIENTE['url']);
            header('Location: ' . VISTA_PERFIL_USER['url']);
            return;
        } else {
            header('Location: ' . PRINCIPAL_CLIENTE['url']);
            return;
        }
    }


    // INICIAR SESION CON CLAVE ENCRIPTADA
    function iniciarSesion()
    {
        $correo = $_POST['correo'];
        if ($this->usuarioDAO->consultarCorreo($correo) != null) {
            $claveEncrip = md5($_POST['contrasena']);
            $resultado = $this->usuarioDAO->autenticar($correo, $claveEncrip);
            if (is_null($resultado)) {
                session_destroy();
                header('Content-Type:application/json');
                echo json_encode(array('icon' => 'error', 'title' => 'Usuario o contrasena incorrectos, por favor vuelve a intentarlo.'));
                return;
            }

            // Recuperar el nombre del usuario
            $nombreUsuario = $resultado->getNombre(); 

            header('Content-Type:application/json');
            echo json_encode(array('status' => 'OK', 'icon' => 'success', 'title' => 'Bienvenido '. $nombreUsuario));
        } else {
            header('Content-Type:application/json');
            echo json_encode(array('icon' => 'error', 'title' => 'El correo ingresado no se encuentra registrado.'));
        }
    }


    function cerrarSesion()
    {
        session_destroy();
        header('Location:' . PRINCIPAL_CLIENTE['url']);
    }


    // FLUJO ADMIN
    function principalAdmin()
    {
        if ($_SESSION['usuario']->getIdRol() == 1) {
            // $usuario = $_SESSION['usuario']->getNombre();
            // INFORMACIÓN DE USUARIOS
            $totalClientes = $this->usuarioDAO->contarUsuariosPorRol(2);
            // var_dump($totalClientes);
            $usuariosClientes = $this->usuarioDAO->obtenerUsuariosPorRol(2);
            // var_dump($usuariosClientes);

            // INFORMACIÓN DE PRODUCTOS
            $totalProductos = $this->productoDAO->contarProductos();
            // var_dump($totalProductos);
            $productos = $this->productoDAO->obtenerProductos();
            // var_dump($productos);

            // INFORMACIÓN GENERAL DE PEDIDOS
            $totalPedidos = $this->pedidoDAO->contarPedidos();
            // var_dump($totalPedidos);
            $pedidos = $this->pedidoDAO->obtenerPedidos();
            // var_dump($pedidos);

            // PEDIDOS PENDIENTES
            $totalPedidosPendientes = $this->pedidoDAO->contarPedidosPorEstado('Pendiente');
            // var_dump($totalPedidosPendientes);
            $pedidosPendientes = $this->pedidoDAO->obtenerPedidosPorEstado('Pendiente');
            // var_dump($pedidosPendientes);

            // PEDIDOS ENVIADOS
            $totalPedidosEnviados = $this->pedidoDAO->contarPedidosPorEstado('Enviado');
            // var_dump($totalPedidosEnviados);
            $pedidosEnviados = $this->pedidoDAO->obtenerPedidosPorEstado('Enviado');
            // var_dump($pedidosEnviados);

            // PEDIDOS CANCELADOS
            $totalPedidosCancelados = $this->pedidoDAO->contarPedidosPorEstado('Cancelado');
            // var_dump($totalPedidosCancelados);
            $pedidosCancelados = $this->pedidoDAO->obtenerPedidosPorEstado('Cancelado');
            // var_dump($pedidosCancelados);

            // PRODUCTOS DISPONIBLES
            $totalProductosDisponibles = $this->productoDAO->contarProductosPorEstado('Disponible');
            // var_dump($totalProductosDisponibles);
            $productosDisponibles = $this->productoDAO->obtenerProductosPorEstado('Disponible');
            // var_dump($productosDisponibles);

            // PRODUCTOS AGOTADOS
            $totalProductosAgotados = $this->productoDAO->contarProductosPorEstado('Agotado');
            // var_dump($totalProductosAgotados);
            $productosAgotados = $this->productoDAO->obtenerProductosPorEstado('Agotado');
            // var_dump($productosAgotados);

            // PRODUCTOS INACTIVOS
            $totalProductosInactivos = $this->productoDAO->contarProductosPorEstado('Inactivo');
            // var_dump($totalProductosInactivos);
            $productosInactivos = $this->productoDAO->obtenerProductosPorEstado('Inactivo');
            // var_dump($productosInactivos);

            // CATEGORÍAS
            $totalCategorias = $this->productoDAO->contarCategorias();
            // var_dump($totalCategorias);

            // TOTAL DE PRODUCTOS POR CATEGORÍA
            $productosPorCategoria = $this->productoDAO->obtenerTotalProductosPorCategoria();
            // var_dump($productosPorCategoria);
            // // DETALLE DE PRODUCTOS POR CATEGORÍA
            // $detalleProductosPorCategoria = array();
            // // var_dump($detalleProductosPorCategoria);
            // foreach ($productosPorCategoria as $categoria) {

            //     $idCategoria = $categoria['idCategoria'];

            //     $detalleProductosPorCategoria[$idCategoria] =
            //         $this->productoDAO->obtenerProductosPorCategoria($idCategoria);
            //         // var_dump($detalleProductosPorCategoria);
            // }

            // DETALLE DE PRODUCTOS POR CATEGORÍA
            $detalleProductosPorCategoria = array();

            foreach ($productosPorCategoria as $categoria) {

                $idCategoria = $categoria['idCategoria'];

                $detalleProductosPorCategoria[$idCategoria] =
                    $this->productoDAO->obtenerProductosPorCategoria($idCategoria);

                // echo "<pre>";
                // echo "Productos de la categoría: " . $categoria['nombreDescripcion'] . "\n";

                if (!empty($detalleProductosPorCategoria[$idCategoria])) {
                    // var_dump($detalleProductosPorCategoria[$idCategoria]);
                } else {
                    echo "No hay productos registrados en esta categoría.";
                }

                // echo "</pre>";
            }

            // PRODUCTOS CON STOCK BAJO
            $totalProductosStockBajo = $this->productoDAO->contarProductosStockBajo();
            // var_dump($totalProductosStockBajo);
            $productosStockBajo = $this->productoDAO->obtenerProductosStockBajo();
            // var_dump($productosStockBajo);

            // INFORMACIÓN DE VENTAS
            // VENTAS DEL DÍA ACTUAL
            $totalVentasDiaActual = $this->pagoDAO->contarVentasDiaActual();
            // var_dump($totalVentasDiaActual);
            $ventasDiaActual = $this->pagoDAO->obtenerVentasDiaActual();
            // var_dump($ventasDiaActual);

            // VENTAS DEL MES ACTUAL
            $totalVentasMesActual = $this->pagoDAO->contarVentasMesActual();
            // var_dump($totalVentasMesActual);
            $ventasMesActual = $this->pagoDAO->obtenerVentasMesActual();
            // var_dump($ventasMesActual);

            // VENTAS DEL AÑO ACTUAL
            $totalVentasAnioActual = $this->pagoDAO->contarVentasAnioActual();
            // var_dump($totalVentasAnioActual);
            $ventasAnioActual = $this->pagoDAO->obtenerVentasAnioActual();
            // var_dump($ventasAnioActual);

            // PEDIDOS RECIENTES
            $pedidosRecientes = $this->pedidoDAO->obtenerPedidosRecientes();
            // var_dump PEDIDOS RECIENTES
            // echo "<pre>";
            // var_dump($pedidosRecientes);
            // echo "</pre>";

            // INFORMACIÓN DE PRODUCTOS EN PEDIDOS
            // PRODUCTOS VENDIDOS CON PAGO APROBADO
            $totalProductosVendidosAprobados = $this->detallePedidoDAO->contarProductosVendidosAprobados();
            // var_dump($totalProductosVendidosAprobados);
            $productosVendidosAprobados = $this->detallePedidoDAO->obtenerProductosVendidosAprobados();
            // var_dump($productosVendidosAprobados);

            // PRODUCTOS EN PEDIDOS CON PAGO PENDIENTE
            $totalProductosPendientesPago = $this->detallePedidoDAO->contarProductosPendientesPago();
            // var_dump($totalProductosPendientesPago);
            $productosPendientesPago = $this->detallePedidoDAO->obtenerProductosPendientesPago();
            // var_dump($productosPendientesPago);

            // TOTAL GENERAL DE PRODUCTOS EN PEDIDOS
            $totalProductosEnPedidos = $this->detallePedidoDAO->contarTotalProductosEnPedidos();
            // var_dump($totalProductosEnPedidos);
            $productosEnPedidos = $this->detallePedidoDAO->obtenerTotalProductosEnPedidos();
            // var_dump($productosEnPedidos);

            include RUTA_PRINCIPAL . '/vista/principalAdmin.php';
        } else {
            header('Location: ' . PRINCIPAL_CLIENTE['url']);
        }
    }


    function consultarUsuarios()
    {
        if ($_SESSION['usuario']->getIdRol() == 1) {

            // Consultar total de clientes
            $idRol = 2;
            $totalUsuarios = $this->usuarioDAO->contarUsuariosPorRol($idRol);

            // Consultar información de todos los clientes
            $usuariosRolDos = $this->usuarioDAO->obtenerUsuariosPorRol($idRol);

            // Cargar vista
            include RUTA_PRINCIPAL . '/vista/listarClientes.php';

        } else {

            header('Location: ' . PRINCIPAL_CLIENTE['url']);
            exit();
        }
    }

    

    // function consultarUsuarios() {
    //     // Verificar si el usuario tiene el rol necesario para acceder
    //     if ($_SESSION['usuario']->getIdRol() == 1) {
    //         // Obtener el total de usuarios registrados
    //         $totalUsuarios = $this->usuarioDAO->obtenerTotalUsuarios();
    
    //         // Obtener los usuarios con id_rol = 2
    //         $id_rol = 2;
    //         $usuariosRolDos = $this->usuarioDAO->obtenerUsuariosPorRol($id_rol);

    //         // Renderizar la vista y pasar los datos necesarios
    //         include RUTA_PRINCIPAL . '/vista/listarUsuarios.php';
    //     } else {
    //         // Redirigir si el usuario no tiene permisos
    //         header('Location: ' . VISTA_REGISTRAR_PRODUCTOS['url']);
    //     }
    // }

    // VISTA REGISTRAR PRODUCTOS
    function vistaRegistrarProductos()
    {
        if ($_SESSION['usuario']->getIdRol() == 1) {

            // CATEGORÍAS EXISTENTES
            $categorias = $this->productoDAO->obtenerCategorias();
            // var_dump($categorias );
            // echo "<pre>";
            // var_dump($categorias );
            // echo "</pre>";

            // ESTADOS DE LOS PRODUCTOS
            $estadosProducto = $this->productoDAO->obtenerEstadosProducto();
            // var_dump($estadosProducto );
            // echo "<pre>";
            // var_dump($estadosProducto );
            // echo "</pre>";

            include RUTA_PRINCIPAL . '/vista/registrarProductos.php';

        } else {

            header('Location: ' . PRINCIPAL_CLIENTE['url']);
            return;
        }
    }

    // LISTAR PRODUCTOS
    function listarProductos()
    {
        if ($_SESSION['usuario']->getIdRol() == 1) {

            // TODOS LOS PRODUCTOS
            $totalProductos  = $this->productoDAO->contarProductos();
            // var_dump($totalProductos );
            // echo "<pre>";
            // var_dump($totalProductos );
            // echo "</pre>";

            // TOTAL DE PRODUCTOS DISPONIBLES
            $totalDisponibles = $this->productoDAO->contarProductosPorEstado('Disponible');
            // var_dump($totalDisponibles );
            // echo "<pre>";
            // var_dump($totalDisponibles );
            // echo "</pre>";

            // TOTAL DE PRODUCTOS AGOTADOS
            $totalAgotados = $this->productoDAO->contarProductosPorEstado('Agotado');
            // var_dump($totalAgotados );
            // echo "<pre>";
            // var_dump($totalAgotados );
            // echo "</pre>";

            // TOTAL DE PRODUCTOS INHABILITADOS
            $totalInactivos = $this->productoDAO->contarProductosPorEstado('Inactivo');
            // var_dump($totalInactivos );
            // echo "<pre>";
            // var_dump($totalInactivos );
            // echo "</pre>";

            // TODOS LOS PRODUCTOS ORDENADOS POR STOCK
            $productos = $this->productoDAO->obtenerProductosOrdenadosPorStock();
            // var_dump($productos);
            // echo "<pre>";
            // var_dump($productos);
            // echo "</pre>";

            // CATEGORIAS
            // $totalCategorias = $this->productoDAO->contarCategorias();
            // var_dump($totalCategorias);
            // echo "<pre>";
            // var_dump($totalCategorias);
            // echo "</pre>";

            $categorias = $this->productoDAO->obtenerCategorias();
            // var_dump($categorias);
            // echo "<pre>";
            // var_dump($categorias);
            // echo "</pre>";

            // ESTADOS DE PRODUCTOS
            $estadosProducto = $this->productoDAO->obtenerEstadosProducto();
            // var_dump($estadosProducto);
            // echo "<pre>";
            // var_dump($estadosProducto);
            // echo "</pre>";

            // ORDEN POR CANTIDAD STOCK
            $productosStockBajo = $this->productoDAO->obtenerProductosStockBajo();
            // var_dump($productosStockBajo);
            // echo "<pre>";
            // var_dump($productosStockBajo);
            // echo "</pre>";

            // MULTIMEDIA DE CADA PRODUCTO
            $multimediaProductos = [];

            foreach ($productos as $producto) {

                $idProducto = $producto['idProducto'];

                $multimediaProductos[$idProducto] =
                    $this->productoDAO->obtenerMultimediaPorProducto($idProducto);

            }

            include RUTA_PRINCIPAL . '/vista/consultarProductos.php';

        } else {

            header('Location: ' . PRINCIPAL_CLIENTE['url']);
            return;
        }
    }

    // VISTA CALCULADORA DE COSTOS
    function vistaCalcularCostos()
    {
        if ($_SESSION['usuario']->getIdRol() == 1) {

            include RUTA_PRINCIPAL . '/vista/calcularCostos.php';

        } else {

            header('Location: ' . PRINCIPAL_CLIENTE['url']);
            return;
        }
    }

    // VISTA GESTIÓN DE PEDIDOS
    function vistaGestionPedidos()
    {
        if ($_SESSION['usuario']->getIdRol() == 1) {

            include RUTA_PRINCIPAL . '/vista/gestionPedidos.php';

        } else {

            header('Location: ' . PRINCIPAL_CLIENTE['url']);
            return;
        }
    }

    // VISTA GENERAR REPORTES
    function vistaGenerarReportes()
    {
        if ($_SESSION['usuario']->getIdRol() == 1) {

            include RUTA_PRINCIPAL . '/vista/generarReportes.php';

        } else {

            header('Location: ' . PRINCIPAL_CLIENTE['url']);
            return;
        }
    }

    // FLUJO USUARIO
    function vistaRegistrarUsuario()
    {
        include RUTA_PRINCIPAL . '/vista/registrarUsuario.php';

    }

    // FUNCIONA CON VALIDACIÓN DE DATO EXISTENTE
    function registrarUsuario()
    {
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $correo = $_POST['correo'];
        $contrasena = $_POST['contrasena'];
        $telefono = $_POST['telefono'];
        $direccion = $_POST['direccion'];
        $estadoUsuario = 'Activo';
        $idRol = 2;

        $valDocumentoCorreo = $this->usuarioDAO->userExistente($correo);
        if ($valDocumentoCorreo == null) {
            $resultado = $this->usuarioDAO->insertarUser($nombre, $apellido, $correo, $contrasena, $telefono, $direccion, $estadoUsuario, $idRol);
            if ($resultado) {
                header('Content-Type:application/json');
                echo json_encode(array('status' => 'OK', 'icon' => 'success', 'title' => '¡Bien hecho! El registro fue exitoso.'));
            } else {
                header('Content-Type:application/json');
                echo json_encode(array('icon' => 'error', 'title' => 'Ha ocurrido un error, por favor vuelve a intentarlo.'));
            }
        } else {
            header('Content-Type:application/json');
            echo json_encode(array('icon' => 'error', 'title' => 'El usuario ya se encuentra registrado.'));
        }
        
    }


    function principalCliente()
    {
        include RUTA_PRINCIPAL . '/vista/principalCliente.php';
    }

    
    function vistaPerfilUser()
    {
        if ($_SESSION['usuario']->getIdRol() == 2) {
            $id_usuario = $_SESSION['usuario']->getIdUsuario();

            include RUTA_PRINCIPAL . '/vista/miPerfil.php';
        } else {
            header('Location: ' . PRINCIPAL_CLIENTE['url']);
            return;
        }
    }


    // GUARDAR ARCHIVOS DEL PRODUCTO
    function guardarArchivoProducto($archivo, $tipo)
    {
        if (!isset($archivo['error']) || $archivo['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            throw new \Exception('Error al cargar uno de los archivos.');
        }

        if ($tipo === 'imagen') {

            $directorioFisico = RUTA_PRINCIPAL . '/vista/imagenes/productos/img/';
            $directorioPublico = RECURSOS_IMG_PRODUCTOS_IMG . '/';

            $tiposPermitidos = array(
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            );

        } else {

            $directorioFisico = RUTA_PRINCIPAL . '/vista/imagenes/productos/videos/';
            $directorioPublico = RECURSOS_IMG_PRODUCTOS_VIDEOS . '/';

            $tiposPermitidos = array(
                'video/mp4' => 'mp4',
                'video/webm' => 'webm',
                'video/ogg' => 'ogv'
            );
        }

        // VALIDAR QUE EL ARCHIVO EXISTA
        if (!is_uploaded_file($archivo['tmp_name'])) {
            throw new \Exception('El archivo recibido no es válido.');
        }

        // VALIDAR TIPO MIME
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $tipoArchivo = $finfo->file($archivo['tmp_name']);

        if (!isset($tiposPermitidos[$tipoArchivo])) {
            throw new \Exception('El formato de uno de los archivos no está permitido.');
        }

        // CREAR DIRECTORIO SI NO EXISTE
        if (!is_dir($directorioFisico)) {

            if (!mkdir($directorioFisico, 0755, true)) {
                throw new \Exception('No fue posible preparar la carpeta de almacenamiento.');
            }
        }

        // GENERAR NOMBRE ÚNICO
        $nombreArchivo = bin2hex(random_bytes(16)) . '.' . $tiposPermitidos[$tipoArchivo];

        $rutaFisica = $directorioFisico . $nombreArchivo;

        $rutaPublica = $directorioPublico . $nombreArchivo;

        // MOVER ARCHIVO
        if (!move_uploaded_file($archivo['tmp_name'], $rutaFisica)) {
            throw new \Exception('No fue posible guardar uno de los archivos.');
        }

        return array(
            'fisica' => $rutaFisica,
            'publica' => $rutaPublica
        );
    }



    // // // // REGISTRAR PRODUCTOS
    // // // function registrarProductos() {
    // // //     header('Content-Type: application/json');

    // // //     if (!isset($_SESSION['usuario']) || $_SESSION['usuario']->getIdRol() != 1) {

    // // //         echo json_encode(array(
    // // //             'icon' => 'error',
    // // //             'title' => 'No tienes permisos para registrar productos.'
    // // //         ));

    // // //         return;
    // // //     }

    // // //     $archivosGuardados = array();

    // // //     try {

    // // //         // DATOS DEL PRODUCTO
    // // //         $nombre = trim($_POST['nombre'] ?? '');
    // // //         $descripcion = trim($_POST['descripcion'] ?? '');
    // // //         $stock = $_POST['stock'] ?? '';
    // // //         $idCategoria = $_POST['idCategoria'] ?? '';
    // // //         $idEstadoProducto = $_POST['idEstadoProducto'] ?? '';

    // // //         // DATOS DE COSTO
    // // //         $precioFinal = $_POST['precioFinal'] ?? '';
    // // //         $tiempoProduccion = $_POST['tiempoProduccion'] ?? '';

    // // //         // VALIDAR CAMPOS OBLIGATORIOS
    // // //         if (
    // // //             $nombre === '' ||
    // // //             $descripcion === '' ||
    // // //             $stock === '' ||
    // // //             $idCategoria === '' ||
    // // //             $idEstadoProducto === '' ||
    // // //             $precioFinal === '' ||
    // // //             $tiempoProduccion === ''
    // // //         ) {
    // // //             throw new \Exception('Completa todos los campos obligatorios.');
    // // //         }

    // // //         if (
    // // //             !is_numeric($stock) ||
    // // //             (int)$stock < 0 ||
    // // //             (string)(int)$stock !== (string)$stock
    // // //         ) {
    // // //             throw new \Exception('Ingresa una cantidad de stock válida.');
    // // //         }

    // // //         if (!is_numeric($precioFinal) || $precioFinal < 0) {
    // // //             throw new \Exception('Ingresa un precio válido.');
    // // //         }

    // // //         if (!is_numeric($tiempoProduccion) || $tiempoProduccion < 0) {
    // // //             throw new \Exception('Ingresa un tiempo de producción válido.');
    // // //         }

    // // //         if (
    // // //             !ctype_digit((string)$idCategoria) ||
    // // //             !ctype_digit((string)$idEstadoProducto)
    // // //         ) {
    // // //             throw new \Exception('La categoría o disponibilidad seleccionada no es válida.');
    // // //         }

    // // //         // VALIDAR IMAGEN PRINCIPAL
    // // //         if (
    // // //             !isset($_FILES['imagenPrincipal']) ||
    // // //             $_FILES['imagenPrincipal']['error'] === UPLOAD_ERR_NO_FILE
    // // //         ) {
    // // //             throw new \Exception('Debes seleccionar una imagen principal.');
    // // //         }

    // // //         // VALIDAR CANTIDAD DE IMÁGENES ADICIONALES
    // // //         $cantidadImagenes = 0;

    // // //         if (isset($_FILES['imagenesAdicionales'])) {

    // // //             foreach ($_FILES['imagenesAdicionales']['error'] as $error) {

    // // //                 if ($error !== UPLOAD_ERR_NO_FILE) {
    // // //                     $cantidadImagenes++;
    // // //                 }
    // // //             }
    // // //         }

    // // //         if ($cantidadImagenes > 4) {
    // // //             throw new \Exception('Solo puedes agregar un máximo de cuatro imágenes adicionales.');
    // // //         }

    // // //         // INICIAR TRANSACCIÓN
    // // //         $this->conexionBD->beginTransaction();

    // // //         // GUARDAR IMAGEN PRINCIPAL
    // // //         $imagenPrincipal = $this->guardarArchivoProducto(
    // // //             $_FILES['imagenPrincipal'],
    // // //             'imagen'
    // // //         );

    // // //         $archivosGuardados[] = $imagenPrincipal['fisica'];

    // // //         // GUARDAR IMÁGENES ADICIONALES
    // // //         $imagenesAdicionales = array(
    // // //             null,
    // // //             null,
    // // //             null,
    // // //             null
    // // //         );

    // // //         if (isset($_FILES['imagenesAdicionales'])) {

    // // //             $archivos = $_FILES['imagenesAdicionales'];

    // // //             $indiceImagen = 0;

    // // //             for ($i = 0; $i < count($archivos['name']); $i++) {

    // // //                 if ($archivos['error'][$i] === UPLOAD_ERR_NO_FILE) {
    // // //                     continue;
    // // //                 }

    // // //                 $archivo = array(
    // // //                     'name' => $archivos['name'][$i],
    // // //                     'type' => $archivos['type'][$i],
    // // //                     'tmp_name' => $archivos['tmp_name'][$i],
    // // //                     'error' => $archivos['error'][$i],
    // // //                     'size' => $archivos['size'][$i]
    // // //                 );

    // // //                 $imagen = $this->guardarArchivoProducto($archivo, 'imagen');

    // // //                 $archivosGuardados[] = $imagen['fisica'];

    // // //                 $imagenesAdicionales[$indiceImagen] = $imagen['publica'];

    // // //                 $indiceImagen++;
    // // //             }
    // // //         }

    // // //         // GUARDAR VIDEO
    // // //         $urlVideo = null;

    // // //         if (
    // // //             isset($_FILES['videoProducto']) &&
    // // //             $_FILES['videoProducto']['error'] !== UPLOAD_ERR_NO_FILE
    // // //         ) {

    // // //             $video = $this->guardarArchivoProducto(
    // // //                 $_FILES['videoProducto'],
    // // //                 'video'
    // // //             );

    // // //             $archivosGuardados[] = $video['fisica'];

    // // //             $urlVideo = $video['publica'];
    // // //         }

    // // //         // REGISTRAR PRODUCTO
    // // //         $idProducto = $this->productoDAO->insertarProducto(
    // // //             $nombre,
    // // //             $descripcion,
    // // //             (int)$stock,
    // // //             $imagenPrincipal['publica'],
    // // //             (int)$idEstadoProducto,
    // // //             (int)$idCategoria
    // // //         );

    // // //         if (!$idProducto) {
    // // //             throw new \Exception('No fue posible registrar el producto.');
    // // //         }

    // // //         // REGISTRAR COSTO DE PRODUCCIÓN
    // // //         $resultadoCosto = $this->costoProduccionDAO->insertarCostoProduccion(
    // // //             $idProducto,
    // // //             $tiempoProduccion,
    // // //             $precioFinal
    // // //         );

    // // //         if (!$resultadoCosto) {
    // // //             throw new \Exception('No fue posible registrar el precio y el tiempo de producción.');
    // // //         }

    // // //         // REGISTRAR MULTIMEDIA
    // // //         $resultadoMultimedia = $this->multimediaDAO->insertarMultimedia(
    // // //             $imagenesAdicionales[0],
    // // //             $imagenesAdicionales[1],
    // // //             $imagenesAdicionales[2],
    // // //             $imagenesAdicionales[3],
    // // //             $urlVideo,
    // // //             $idProducto
    // // //         );

    // // //         if (!$resultadoMultimedia) {
    // // //             throw new \Exception('No fue posible registrar los archivos multimedia.');
    // // //         }

    // // //         // CONFIRMAR TRANSACCIÓN
    // // //         $this->conexionBD->commit();

    // // //         echo json_encode(array(
    // // //             'status' => 'OK',
    // // //             'icon' => 'success',
    // // //             'title' => '¡Producto registrado correctamente!'
    // // //         ));

    // // //     } catch (\Throwable $e) {

    // // //         // REVERTIR TRANSACCIÓN
    // // //         if ($this->conexionBD->inTransaction()) {
    // // //             $this->conexionBD->rollBack();
    // // //         }

    // // //         // ELIMINAR ARCHIVOS SI EL REGISTRO FALLÓ
    // // //         foreach ($archivosGuardados as $archivo) {

    // // //             if (file_exists($archivo)) {
    // // //                 unlink($archivo);
    // // //             }
    // // //         }

    // // //         echo json_encode(array(
    // // //             'icon' => 'error',
    // // //             'title' => 'No fue posible registrar el producto.',
    // // //             'text' => $e->getMessage()
    // // //         ));
    // // //     }
    // // // }


    // REGISTRAR PRODUCTOS
    function registrarProductos() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']->getIdRol() != 1) {

            echo json_encode(array(
                'status' => 'ERROR',
                'icon' => 'error',
                'title' => 'No tienes permisos para registrar productos.'
            ));

            return;
        }

        try {

            // DATOS DEL PRODUCTO
            $nombre = trim($_POST['nombre'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $stock = $_POST['stock'] ?? '';
            $idCategoria = $_POST['idCategoria'] ?? '';
            $idEstadoProducto = $_POST['idEstadoProducto'] ?? '';

            // DATOS DE COSTO
            $precioFinal = $_POST['precioFinal'] ?? '';
            $tiempoProduccion = $_POST['tiempoProduccion'] ?? '';

            // VALIDAR CAMPOS OBLIGATORIOS
            if (
                $nombre === '' ||
                $descripcion === '' ||
                $stock === '' ||
                $idCategoria === '' ||
                $idEstadoProducto === '' ||
                $precioFinal === '' ||
                $tiempoProduccion === ''
            ) {
                throw new \Exception('Completa todos los campos obligatorios.');
            }

            if (
                !is_numeric($stock) ||
                (int)$stock < 0 ||
                (string)(int)$stock !== (string)$stock
            ) {
                throw new \Exception('Ingresa una cantidad de stock válida.');
            }

            if (!is_numeric($precioFinal) || $precioFinal < 0) {
                throw new \Exception('Ingresa un precio válido.');
            }

            if (!is_numeric($tiempoProduccion) || $tiempoProduccion < 0) {
                throw new \Exception('Ingresa un tiempo de producción válido.');
            }

            if (
                !ctype_digit((string)$idCategoria) ||
                !ctype_digit((string)$idEstadoProducto)
            ) {
                throw new \Exception('La categoría o disponibilidad seleccionada no es válida.');
            }

            // VALIDAR IMAGEN PRINCIPAL
            if (
                !isset($_FILES['imagenPrincipal']) ||
                $_FILES['imagenPrincipal']['error'] === UPLOAD_ERR_NO_FILE
            ) {
                throw new \Exception('Debes seleccionar una imagen principal.');
            }

            // VALIDAR CANTIDAD DE IMÁGENES ADICIONALES
            $cantidadImagenes = 0;

            if (isset($_FILES['imagenesAdicionales'])) {

                foreach ($_FILES['imagenesAdicionales']['error'] as $error) {

                    if ($error !== UPLOAD_ERR_NO_FILE) {
                        $cantidadImagenes++;
                    }
                }
            }

            if ($cantidadImagenes > 4) {
                throw new \Exception('Solo puedes agregar un máximo de cuatro imágenes adicionales.');
            }

            // GUARDAR IMAGEN PRINCIPAL
            $imagenPrincipal = $this->guardarArchivoProducto(
                $_FILES['imagenPrincipal'],
                'imagen'
            );

            // GUARDAR IMÁGENES ADICIONALES
            $imagenesAdicionales = array(
                null,
                null,
                null,
                null
            );

            if (isset($_FILES['imagenesAdicionales'])) {

                $archivos = $_FILES['imagenesAdicionales'];

                $indiceImagen = 0;

                for ($i = 0; $i < count($archivos['name']); $i++) {

                    if ($archivos['error'][$i] === UPLOAD_ERR_NO_FILE) {
                        continue;
                    }

                    $archivo = array(
                        'name' => $archivos['name'][$i],
                        'type' => $archivos['type'][$i],
                        'tmp_name' => $archivos['tmp_name'][$i],
                        'error' => $archivos['error'][$i],
                        'size' => $archivos['size'][$i]
                    );

                    $imagen = $this->guardarArchivoProducto(
                        $archivo,
                        'imagen'
                    );

                    $imagenesAdicionales[$indiceImagen] = $imagen['publica'];

                    $indiceImagen++;
                }
            }

            // GUARDAR VIDEO
            $urlVideo = null;

            if (
                isset($_FILES['videoProducto']) &&
                $_FILES['videoProducto']['error'] !== UPLOAD_ERR_NO_FILE
            ) {

                $video = $this->guardarArchivoProducto(
                    $_FILES['videoProducto'],
                    'video'
                );

                $urlVideo = $video['publica'];
            }

            // REGISTRAR PRODUCTO
            $idProducto = $this->productoDAO->insertarProducto(
                $nombre,
                $descripcion,
                (int)$stock,
                $imagenPrincipal['publica'],
                (int)$idEstadoProducto,
                (int)$idCategoria
            );

            if (!$idProducto) {
                throw new \Exception('No fue posible registrar el producto.');
            }

            // REGISTRAR COSTO DE PRODUCCIÓN
            $resultadoCosto = $this->costoProduccionDAO->insertarCostoProduccion(
                $idProducto,
                $tiempoProduccion,
                $precioFinal
            );

            if (!$resultadoCosto) {
                throw new \Exception('No fue posible registrar el precio y el tiempo de producción.');
            }

            // REGISTRAR MULTIMEDIA
            $resultadoMultimedia = $this->multimediaDAO->insertarMultimedia(
                $imagenesAdicionales[0],
                $imagenesAdicionales[1],
                $imagenesAdicionales[2],
                $imagenesAdicionales[3],
                $urlVideo,
                $idProducto
            );

            if (!$resultadoMultimedia) {
                throw new \Exception('No fue posible registrar los archivos multimedia.');
            }

            // RESPUESTA EXITOSA
            echo json_encode(array(
                'status' => 'OK',
                'icon' => 'success',
                'title' => '¡Producto registrado correctamente!'
            ));

        } catch (\Throwable $e) {

            echo json_encode(array(
                'status' => 'ERROR',
                'icon' => 'error',
                'title' => 'No fue posible registrar el producto.',
                'text' => $e->getMessage()
            ));
        }
    }



    
    // // EDITAR PRODUCTO
    // function editarProducto()
    // {
    //     header('Content-Type: application/json');

    //     if (!isset($_SESSION['usuario']) || $_SESSION['usuario']->getIdRol() != 1) {
    //         echo json_encode(array(
    //             'status' => 'ERROR',
    //             'icon' => 'error',
    //             'title' => 'No tienes permisos para editar productos.'
    //         ));
    //         return;
    //     }

    //     try {

    //         // INFORMACIÓN GENERAL
    //         $idProducto = $_POST['idProducto'] ?? '';
    //         $nombre = trim($_POST['nombre'] ?? '');
    //         $descripcion = trim($_POST['descripcion'] ?? '');
    //         $stock = $_POST['stock'] ?? '';
    //         $idCategoria = $_POST['idCategoria'] ?? '';
    //         $idEstadoProducto = $_POST['idEstadoProducto'] ?? '';

    //         // VALIDAR INFORMACIÓN GENERAL
    //         if (
    //             !ctype_digit((string)$idProducto) ||
    //             $nombre === '' ||
    //             $descripcion === '' ||
    //             $stock === '' ||
    //             $idCategoria === '' ||
    //             $idEstadoProducto === ''
    //         ) {
    //             throw new \Exception('Completa correctamente la información del producto.');
    //         }

    //         if (
    //             !is_numeric($stock) ||
    //             (int)$stock < 0 ||
    //             (string)(int)$stock !== (string)$stock
    //         ) {
    //             throw new \Exception('Ingresa una cantidad de stock válida.');
    //         }

    //         if (
    //             !ctype_digit((string)$idCategoria) ||
    //             !ctype_digit((string)$idEstadoProducto)
    //         ) {
    //             throw new \Exception('La categoría o el estado seleccionado no es válido.');
    //         }

    //         // IMAGEN PRINCIPAL ACTUAL
    //         $urlImagen = $_POST['urlImagenActual'] ?? '';

    //         // REEMPLAZAR IMAGEN PRINCIPAL SI SE SELECCIONÓ UNA NUEVA
    //         if (
    //             isset($_FILES['imagenPrincipal']) &&
    //             $_FILES['imagenPrincipal']['error'] !== UPLOAD_ERR_NO_FILE
    //         ) {
    //             $imagenPrincipal = $this->guardarArchivoProducto(
    //                 $_FILES['imagenPrincipal'],
    //                 'imagen'
    //             );

    //             $urlImagen = $imagenPrincipal['publica'];
    //         }

    //         if ($urlImagen === '') {
    //             throw new \Exception('El producto debe tener una imagen principal.');
    //         }

    //         // ACTUALIZAR INFORMACIÓN DEL PRODUCTO
    //         $resultadoProducto = $this->productoDAO->actualizarProducto(
    //             (int)$idProducto,
    //             $nombre,
    //             $descripcion,
    //             (int)$stock,
    //             $urlImagen,
    //             (int)$idEstadoProducto,
    //             (int)$idCategoria
    //         );

    //         if (!$resultadoProducto) {
    //             throw new \Exception('No fue posible actualizar la información del producto.');
    //         }

    //         // INFORMACIÓN DE COSTOS
    //         $costoMateriales = $_POST['costoMateriales'] ?? '';
    //         $tiempoProduccion = $_POST['tiempoProduccion'] ?? '';
    //         $costoManoObra = $_POST['costoManoObra'] ?? '';
    //         $porcentajeGanancia = $_POST['porcentajeGanancia'] ?? '';
    //         $precioFinal = $_POST['precioFinal'] ?? '';

    //         // VALIDAR TIEMPO Y PRECIO
    //         if (
    //             $tiempoProduccion === '' ||
    //             $precioFinal === '' ||
    //             !is_numeric($tiempoProduccion) ||
    //             !is_numeric($precioFinal) ||
    //             $tiempoProduccion < 0 ||
    //             $precioFinal < 0
    //         ) {
    //             throw new \Exception('Ingresa un tiempo de producción y un precio final válidos.');
    //         }

    //         // VALIDAR COSTOS OPCIONALES
    //         $valoresCostos = array(
    //             $costoMateriales,
    //             $costoManoObra,
    //             $porcentajeGanancia
    //         );

    //         foreach ($valoresCostos as $valor) {
    //             if ($valor !== '' && (!is_numeric($valor) || $valor < 0)) {
    //                 throw new \Exception('Los valores de costos deben ser números iguales o mayores a cero.');
    //             }
    //         }

    //         $costoMateriales = $costoMateriales === '' ? null : $costoMateriales;
    //         $costoManoObra = $costoManoObra === '' ? null : $costoManoObra;
    //         $porcentajeGanancia = $porcentajeGanancia === '' ? null : $porcentajeGanancia;

    //         // CONSULTAR COSTO VIGENTE DEL PRODUCTO
    //         $costoActual = $this->costoProduccionDAO->obtenerCostoProduccionPorProducto(
    //             (int)$idProducto
    //         );

    //         if ($costoActual) {

    //             // ACTUALIZAR COSTO EXISTENTE
    //             $resultadoCosto = $this->costoProduccionDAO->actualizarCostoProduccion(
    //                 $costoActual['idCosto'],
    //                 $costoMateriales,
    //                 $tiempoProduccion,
    //                 $costoManoObra,
    //                 $porcentajeGanancia,
    //                 $precioFinal
    //             );

    //         } else {

    //             // INSERTAR COSTO SI TODAVÍA NO EXISTE
    //             $resultadoCosto = $this->costoProduccionDAO->insertarCostoProduccionCompleto(
    //                 (int)$idProducto,
    //                 $costoMateriales,
    //                 $tiempoProduccion,
    //                 $costoManoObra,
    //                 $porcentajeGanancia,
    //                 $precioFinal
    //             );
    //         }

    //         if (!$resultadoCosto) {
    //             throw new \Exception('No fue posible actualizar los costos de producción.');
    //         }

    //         // CONSULTAR MULTIMEDIA EXISTENTE
    //         $multimediaActual = $this->productoDAO->obtenerMultimediaPorProducto(
    //             (int)$idProducto
    //         );

    //         // CAMPOS DE IMÁGENES ADICIONALES
    //         $camposImagenes = array(
    //             'urlImagen1',
    //             'urlImagen2',
    //             'urlImagen3',
    //             'urlImagen4'
    //         );

    //         // ACTUALIZAR CADA REGISTRO MULTIMEDIA
    //         foreach ($multimediaActual as $registro) {

    //             $idMultimedia = $registro['idMultimedia'];

    //             $descripcionMultimedia = $_POST['descripcionMultimedia_' . $idMultimedia]
    //                 ?? ($registro['descripcion'] ?? '');

    //             $urlsImagenes = array();

    //             // CONSERVAR O REEMPLAZAR CADA IMAGEN
    //             foreach ($camposImagenes as $campo) {

    //                 $urlActual = $registro[$campo] ?? null;

    //                 $nombreArchivo = 'imagenMultimedia_' . $idMultimedia . '_' . $campo;

    //                 if (
    //                     isset($_FILES[$nombreArchivo]) &&
    //                     $_FILES[$nombreArchivo]['error'] !== UPLOAD_ERR_NO_FILE
    //                 ) {
    //                     $imagen = $this->guardarArchivoProducto(
    //                         $_FILES[$nombreArchivo],
    //                         'imagen'
    //                     );

    //                     $urlActual = $imagen['publica'];
    //                 }

    //                 $urlsImagenes[$campo] = $urlActual;
    //             }

    //             // CONSERVAR O REEMPLAZAR VIDEO
    //             $urlVideo = $registro['urlVideo'] ?? null;

    //             $nombreVideo = 'videoMultimedia_' . $idMultimedia;

    //             if (
    //                 isset($_FILES[$nombreVideo]) &&
    //                 $_FILES[$nombreVideo]['error'] !== UPLOAD_ERR_NO_FILE
    //             ) {
    //                 $video = $this->guardarArchivoProducto(
    //                     $_FILES[$nombreVideo],
    //                     'video'
    //                 );

    //                 $urlVideo = $video['publica'];
    //             }

    //             // ACTUALIZAR REGISTRO POR SU ID
    //             $resultadoMultimedia = $this->multimediaDAO->actualizarMultimedia(
    //                 (int)$idMultimedia,
    //                 $descripcionMultimedia,
    //                 $urlsImagenes['urlImagen1'],
    //                 $urlsImagenes['urlImagen2'],
    //                 $urlsImagenes['urlImagen3'],
    //                 $urlsImagenes['urlImagen4'],
    //                 $urlVideo
    //             );

    //             if (!$resultadoMultimedia) {
    //                 throw new \Exception('No fue posible actualizar uno de los registros multimedia.');
    //             }
    //         }

    //         // REGISTRAR MULTIMEDIA SI EL PRODUCTO NO TENÍA REGISTROS
    //         if (empty($multimediaActual)) {

    //             $imagenesNuevas = array(
    //                 null,
    //                 null,
    //                 null,
    //                 null
    //             );

    //             $hayArchivosMultimedia = false;

    //             foreach ($camposImagenes as $indice => $campo) {

    //                 $nombreArchivo = 'imagenMultimedia_nuevo_' . $campo;

    //                 if (
    //                     isset($_FILES[$nombreArchivo]) &&
    //                     $_FILES[$nombreArchivo]['error'] !== UPLOAD_ERR_NO_FILE
    //                 ) {
    //                     $imagen = $this->guardarArchivoProducto(
    //                         $_FILES[$nombreArchivo],
    //                         'imagen'
    //                     );

    //                     $imagenesNuevas[$indice] = $imagen['publica'];
    //                     $hayArchivosMultimedia = true;
    //                 }
    //             }

    //             // VIDEO NUEVO
    //             $urlVideoNuevo = null;

    //             if (
    //                 isset($_FILES['videoMultimedia_nuevo']) &&
    //                 $_FILES['videoMultimedia_nuevo']['error'] !== UPLOAD_ERR_NO_FILE
    //             ) {
    //                 $video = $this->guardarArchivoProducto(
    //                     $_FILES['videoMultimedia_nuevo'],
    //                     'video'
    //                 );

    //                 $urlVideoNuevo = $video['publica'];
    //                 $hayArchivosMultimedia = true;
    //             }

    //             // INSERTAR REGISTRO MULTIMEDIA
    //             if ($hayArchivosMultimedia) {

    //                 $resultadoMultimedia = $this->multimediaDAO->insertarMultimedia(
    //                     $imagenesNuevas[0],
    //                     $imagenesNuevas[1],
    //                     $imagenesNuevas[2],
    //                     $imagenesNuevas[3],
    //                     $urlVideoNuevo,
    //                     (int)$idProducto
    //                 );

    //                 if (!$resultadoMultimedia) {
    //                     throw new \Exception('No fue posible registrar los archivos multimedia.');
    //                 }
    //             }
    //         }

    //         // RESPUESTA EXITOSA
    //         echo json_encode(array(
    //             'status' => 'OK',
    //             'icon' => 'success',
    //             'title' => '¡Producto actualizado correctamente!'
    //         ));

    //     } catch (\Throwable $e) {

    //         echo json_encode(array(
    //             'status' => 'ERROR',
    //             'icon' => 'error',
    //             'title' => 'No fue posible actualizar el producto.',
    //             'text' => $e->getMessage()
    //         ));
    //     }
    // }


    // EDITAR PRODUCTO
    function editarProducto()
    {
        header('Content-Type: application/json');

        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']->getIdRol() != 1) {
            echo json_encode(array(
                'status' => 'ERROR',
                'icon' => 'error',
                'title' => 'No tienes permisos para editar productos.'
            ));
            return;
        }

        try {

            // INFORMACIÓN GENERAL
            $idProducto = $_POST['idProducto'] ?? '';
            $nombre = trim($_POST['nombre'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $stock = $_POST['stock'] ?? '';
            $idCategoria = $_POST['idCategoria'] ?? '';
            $idEstadoProducto = $_POST['idEstadoProducto'] ?? '';

            // VALIDAR INFORMACIÓN GENERAL
            if (
                !ctype_digit((string)$idProducto) ||
                $nombre === '' ||
                $descripcion === '' ||
                $stock === '' ||
                $idCategoria === '' ||
                $idEstadoProducto === ''
            ) {
                throw new \Exception('Completa correctamente la información del producto.');
            }

            if (
                !is_numeric($stock) ||
                (int)$stock < 0 ||
                (string)(int)$stock !== (string)$stock
            ) {
                throw new \Exception('Ingresa una cantidad de stock válida.');
            }

            if (
                !ctype_digit((string)$idCategoria) ||
                !ctype_digit((string)$idEstadoProducto)
            ) {
                throw new \Exception('La categoría o el estado seleccionado no es válido.');
            }

            // IMAGEN PRINCIPAL ACTUAL
            $urlImagen = $_POST['urlImagenActual'] ?? '';

            // REEMPLAZAR IMAGEN PRINCIPAL SI SE SELECCIONÓ UNA NUEVA
            if (
                isset($_FILES['imagenPrincipal']) &&
                $_FILES['imagenPrincipal']['error'] !== UPLOAD_ERR_NO_FILE
            ) {
                $imagenPrincipal = $this->guardarArchivoProducto(
                    $_FILES['imagenPrincipal'],
                    'imagen'
                );

                $urlImagen = $imagenPrincipal['publica'];
            }

            if ($urlImagen === '') {
                throw new \Exception('El producto debe tener una imagen principal.');
            }

            // ACTUALIZAR INFORMACIÓN DEL PRODUCTO
            $resultadoProducto = $this->productoDAO->actualizarProducto(
                (int)$idProducto,
                $nombre,
                $descripcion,
                (int)$stock,
                $urlImagen,
                (int)$idEstadoProducto,
                (int)$idCategoria
            );

            if (!$resultadoProducto) {
                throw new \Exception('No fue posible actualizar la información del producto.');
            }

            // INFORMACIÓN DE COSTOS
            $costoMateriales = $_POST['costoMateriales'] ?? '';
            $tiempoProduccion = $_POST['tiempoProduccion'] ?? '';
            $costoManoObra = $_POST['costoManoObra'] ?? '';
            $porcentajeGanancia = $_POST['porcentajeGanancia'] ?? '';
            $precioFinal = $_POST['precioFinal'] ?? '';

            // VALIDAR TIEMPO Y PRECIO
            if (
                $tiempoProduccion === '' ||
                $precioFinal === '' ||
                !is_numeric($tiempoProduccion) ||
                !is_numeric($precioFinal) ||
                $tiempoProduccion < 0 ||
                $precioFinal < 0
            ) {
                throw new \Exception('Ingresa un tiempo de producción y un precio final válidos.');
            }

            // VALIDAR COSTOS OPCIONALES
            $valoresCostos = array(
                $costoMateriales,
                $costoManoObra,
                $porcentajeGanancia
            );

            foreach ($valoresCostos as $valor) {
                if ($valor !== '' && (!is_numeric($valor) || $valor < 0)) {
                    throw new \Exception('Los valores de costos deben ser números iguales o mayores a cero.');
                }
            }

            $costoMateriales = $costoMateriales === '' ? null : $costoMateriales;
            $costoManoObra = $costoManoObra === '' ? null : $costoManoObra;
            $porcentajeGanancia = $porcentajeGanancia === '' ? null : $porcentajeGanancia;

            // CONSULTAR COSTO VIGENTE DEL PRODUCTO
            $costoActual = $this->costoProduccionDAO->obtenerCostoProduccionPorProducto(
                (int)$idProducto
            );

            if ($costoActual) {

                // ACTUALIZAR COSTO EXISTENTE
                $resultadoCosto = $this->costoProduccionDAO->actualizarCostoProduccion(
                    $costoActual['idCosto'],
                    $costoMateriales,
                    $tiempoProduccion,
                    $costoManoObra,
                    $porcentajeGanancia,
                    $precioFinal
                );

            } else {

                // INSERTAR COSTO SI TODAVÍA NO EXISTE
                $resultadoCosto = $this->costoProduccionDAO->insertarCostoProduccionCompleto(
                    (int)$idProducto,
                    $costoMateriales,
                    $tiempoProduccion,
                    $costoManoObra,
                    $porcentajeGanancia,
                    $precioFinal
                );
            }

            if (!$resultadoCosto) {
                throw new \Exception('No fue posible actualizar los costos de producción.');
            }

            // CONSULTAR MULTIMEDIA EXISTENTE
            $multimediaActual = $this->productoDAO->obtenerMultimediaPorProducto(
                (int)$idProducto
            );

            // CAMPOS DE IMÁGENES ADICIONALES
            $camposImagenes = array(
                'urlImagen1',
                'urlImagen2',
                'urlImagen3',
                'urlImagen4'
            );

            // ACTUALIZAR CADA REGISTRO MULTIMEDIA
            foreach ($multimediaActual as $registro) {

                $idMultimedia = $registro['idMultimedia'];

                $descripcionMultimedia = trim(
                    $_POST['descripcionMultimedia_' . $idMultimedia]
                    ?? ($registro['descripcion'] ?? '')
                );

                $urlsImagenes = array();

                // CONSERVAR O REEMPLAZAR CADA IMAGEN
                foreach ($camposImagenes as $campo) {

                    $urlActual = $registro[$campo] ?? null;

                    $nombreArchivo = 'imagenMultimedia_' . $idMultimedia . '_' . $campo;

                    if (
                        isset($_FILES[$nombreArchivo]) &&
                        $_FILES[$nombreArchivo]['error'] !== UPLOAD_ERR_NO_FILE
                    ) {
                        $imagen = $this->guardarArchivoProducto(
                            $_FILES[$nombreArchivo],
                            'imagen'
                        );

                        $urlActual = $imagen['publica'];
                    }

                    $urlsImagenes[$campo] = $urlActual;
                }

                // CONSERVAR O REEMPLAZAR VIDEO
                $urlVideo = $registro['urlVideo'] ?? null;

                $nombreVideo = 'videoMultimedia_' . $idMultimedia;

                if (
                    isset($_FILES[$nombreVideo]) &&
                    $_FILES[$nombreVideo]['error'] !== UPLOAD_ERR_NO_FILE
                ) {
                    $video = $this->guardarArchivoProducto(
                        $_FILES[$nombreVideo],
                        'video'
                    );

                    $urlVideo = $video['publica'];
                }

                // ACTUALIZAR REGISTRO POR SU ID
                $resultadoMultimedia = $this->multimediaDAO->actualizarMultimedia(
                    (int)$idMultimedia,
                    $descripcionMultimedia,
                    $urlsImagenes['urlImagen1'],
                    $urlsImagenes['urlImagen2'],
                    $urlsImagenes['urlImagen3'],
                    $urlsImagenes['urlImagen4'],
                    $urlVideo
                );

                if (!$resultadoMultimedia) {
                    throw new \Exception('No fue posible actualizar uno de los registros multimedia.');
                }
            }

            // REGISTRAR MULTIMEDIA SI EL PRODUCTO NO TENÍA REGISTROS
            if (empty($multimediaActual)) {

                $imagenesNuevas = array(
                    null,
                    null,
                    null,
                    null
                );

                $hayArchivosMultimedia = false;

                // DESCRIPCIÓN DEL NUEVO REGISTRO MULTIMEDIA
                $descripcionMultimedia = trim(
                    $_POST['descripcionMultimedia_nuevo'] ?? ''
                );

                // GUARDAR IMÁGENES NUEVAS
                foreach ($camposImagenes as $indice => $campo) {

                    $nombreArchivo = 'imagenMultimedia_nuevo_' . $campo;

                    if (
                        isset($_FILES[$nombreArchivo]) &&
                        $_FILES[$nombreArchivo]['error'] !== UPLOAD_ERR_NO_FILE
                    ) {
                        $imagen = $this->guardarArchivoProducto(
                            $_FILES[$nombreArchivo],
                            'imagen'
                        );

                        $imagenesNuevas[$indice] = $imagen['publica'];
                        $hayArchivosMultimedia = true;
                    }
                }

                // VIDEO NUEVO
                $urlVideoNuevo = null;

                if (
                    isset($_FILES['videoMultimedia_nuevo']) &&
                    $_FILES['videoMultimedia_nuevo']['error'] !== UPLOAD_ERR_NO_FILE
                ) {
                    $video = $this->guardarArchivoProducto(
                        $_FILES['videoMultimedia_nuevo'],
                        'video'
                    );

                    $urlVideoNuevo = $video['publica'];
                    $hayArchivosMultimedia = true;
                }

                // INSERTAR REGISTRO MULTIMEDIA CON SU DESCRIPCIÓN
                if ($hayArchivosMultimedia) {

                    $resultadoMultimedia = $this->multimediaDAO->insertarMultimediaCompleta(
                        $descripcionMultimedia,
                        $imagenesNuevas[0],
                        $imagenesNuevas[1],
                        $imagenesNuevas[2],
                        $imagenesNuevas[3],
                        $urlVideoNuevo,
                        (int)$idProducto
                    );

                    if (!$resultadoMultimedia) {
                        throw new \Exception('No fue posible registrar los archivos multimedia.');
                    }
                }
            }

            // RESPUESTA EXITOSA
            echo json_encode(array(
                'status' => 'OK',
                'icon' => 'success',
                'title' => '¡Producto actualizado correctamente!'
            ));

        } catch (\Throwable $e) {

            echo json_encode(array(
                'status' => 'ERROR',
                'icon' => 'error',
                'title' => 'No fue posible actualizar el producto.',
                'text' => $e->getMessage()
            ));
        }
    }


    // // INACTIVAR PRODUCTO
    // function inactivarProducto()
    // {
    //     header('Content-Type: application/json; charset=utf-8');

    //     if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idRol'] != 1) {
    //         echo json_encode(array(
    //             'status' => 'ERROR',
    //             'icon' => 'error',
    //             'title' => 'Acceso denegado',
    //             'text' => 'No tienes permisos para realizar esta acción.'
    //         ));
    //         return;
    //     }

    //     $idProducto = filter_input(INPUT_POST, 'idProducto', FILTER_VALIDATE_INT);

    //     if (!$idProducto || $idProducto <= 0) {
    //         echo json_encode(array(
    //             'status' => 'ERROR',
    //             'icon' => 'error',
    //             'title' => 'Producto no válido',
    //             'text' => 'No se recibió un identificador de producto válido.'
    //         ));
    //         return;
    //     }

    //     $resultado = $this->productoDAO->actualizarEstadoProducto($idProducto, 3);

    //     if ($resultado) {
    //         echo json_encode(array(
    //             'status' => 'OK',
    //             'icon' => 'success',
    //             'title' => 'Producto inhabilitado correctamente.',
    //             'text' => 'El producto ahora se encuentra en estado Inactivo.'
    //         ));
    //     } else {
    //         echo json_encode(array(
    //             'status' => 'ERROR',
    //             'icon' => 'error',
    //             'title' => 'No fue posible inhabilitar el producto.'
    //         ));
    //     }
    // }


    // // ACTIVAR PRODUCTO
    // function activarProducto()
    // {
    //     header('Content-Type: application/json; charset=utf-8');

    //     if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idRol'] != 1) {
    //         echo json_encode(array(
    //             'status' => 'ERROR',
    //             'icon' => 'error',
    //             'title' => 'Acceso denegado',
    //             'text' => 'No tienes permisos para realizar esta acción.'
    //         ));
    //         return;
    //     }

    //     $idProducto = filter_input(INPUT_POST, 'idProducto', FILTER_VALIDATE_INT);

    //     if (!$idProducto || $idProducto <= 0) {
    //         echo json_encode(array(
    //             'status' => 'ERROR',
    //             'icon' => 'error',
    //             'title' => 'Producto no válido',
    //             'text' => 'No se recibió un identificador de producto válido.'
    //         ));
    //         return;
    //     }

    //     $resultado = $this->productoDAO->actualizarEstadoProducto($idProducto, 1);

    //     if ($resultado) {
    //         echo json_encode(array(
    //             'status' => 'OK',
    //             'icon' => 'success',
    //             'title' => 'Producto habilitado correctamente.',
    //             'text' => 'El producto ahora se encuentra en estado Disponible.'
    //         ));
    //     } else {
    //         echo json_encode(array(
    //             'status' => 'ERROR',
    //             'icon' => 'error',
    //             'title' => 'No fue posible habilitar el producto.'
    //         ));
    //     }
    // }

    // INACTIVAR PRODUCTO
    function inactivarProducto()
    {
        header('Content-Type: application/json; charset=utf-8');

        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']->getIdRol() != 1) {
            echo json_encode(array(
                'status' => 'ERROR',
                'icon' => 'error',
                'title' => 'Acceso denegado',
                'text' => 'No tienes permisos para realizar esta acción.'
            ));
            return;
        }

        $idProducto = filter_input(INPUT_POST, 'idProducto', FILTER_VALIDATE_INT);

        if (!$idProducto || $idProducto <= 0) {
            echo json_encode(array(
                'status' => 'ERROR',
                'icon' => 'error',
                'title' => 'Producto no válido',
                'text' => 'No se recibió un identificador de producto válido.'
            ));
            return;
        }

        $resultado = $this->productoDAO->actualizarEstadoProducto($idProducto, 3);

        if ($resultado) {
            echo json_encode(array(
                'status' => 'OK',
                'icon' => 'success',
                'title' => 'Producto inhabilitado correctamente.',
                'text' => 'El producto ahora se encuentra en estado Inactivo.'
            ));
        } else {
            echo json_encode(array(
                'status' => 'ERROR',
                'icon' => 'error',
                'title' => 'No fue posible inhabilitar el producto.',
                'text' => 'Ocurrió un error al actualizar el estado del producto.'
            ));
        }
    }

    // ACTIVAR PRODUCTO
    function activarProducto()
    {
        header('Content-Type: application/json; charset=utf-8');

        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']->getIdRol() != 1) {
            echo json_encode(array(
                'status' => 'ERROR',
                'icon' => 'error',
                'title' => 'Acceso denegado',
                'text' => 'No tienes permisos para realizar esta acción.'
            ));
            return;
        }

        $idProducto = filter_input(INPUT_POST, 'idProducto', FILTER_VALIDATE_INT);

        if (!$idProducto || $idProducto <= 0) {
            echo json_encode(array(
                'status' => 'ERROR',
                'icon' => 'error',
                'title' => 'Producto no válido',
                'text' => 'No se recibió un identificador de producto válido.'
            ));
            return;
        }

        $resultado = $this->productoDAO->actualizarEstadoProducto($idProducto, 1);

        if ($resultado) {
            echo json_encode(array(
                'status' => 'OK',
                'icon' => 'success',
                'title' => 'Producto habilitado correctamente.',
                'text' => 'El producto ahora se encuentra en estado Disponible.'
            ));
        } else {
            echo json_encode(array(
                'status' => 'ERROR',
                'icon' => 'error',
                'title' => 'No fue posible habilitar el producto.',
                'text' => 'Ocurrió un error al actualizar el estado del producto.'
            ));
        }
    }



        
}
