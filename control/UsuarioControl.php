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

    public function __construct(&$cnn)
    {
        parent::__construct($cnn);
        $this->usuarioDAO = new UsuarioDAO($cnn, 'usuario');
        $this->productoDAO = new ProductoDAO($cnn, 'producto');
        $this->pedidoDAO = new PedidoDAO($cnn, 'pedido');
        $this->detallePedidoDAO = new DetallePedidoDAO($cnn, 'detallepedido');
        $this->pagoDAO = new PagoDAO($cnn, 'pago');
        $this->principalDAO = new PrincipalDAO($cnn, 'recursos_principal');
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

        
}
