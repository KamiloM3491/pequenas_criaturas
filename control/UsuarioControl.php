<?php


namespace control;

// Mostrar errores para depurar
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Cargar el autoload de Dompdf (con la ruta correcta)
// Esto debe estar antes de la clase para que las clases de Dompdf se carguen correctamente
require_once __DIR__ . '/../lib/dompdf/autoload.inc.php';  

// define('RECURSOS_UPLOAD_PDF', PROYECTO . 'vista/uploads/certificados');


use control\Sesion;
use modelo\dao\PrincipalDAO;
use modelo\dao\UsuarioDAO;
use PDO;

use Dompdf\Dompdf;  
use Dompdf\Options;


class UsuarioControl extends Sesion
{

    private $usuarioDAO;
    private $principalDAO;

    public function __construct(&$cnn)
    {
        parent::__construct($cnn);
        $this->usuarioDAO = new UsuarioDAO($cnn, 'usuario');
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
            header('Location: ' . VISTA_REGISTRAR_PRODUCTOS['url']);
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
            include RUTA_PRINCIPAL . '/vista/principalAdmin.php';
        } else {
            header('Location: ' . VISTA_REGISTRAR_PRODUCTOS['url']);
        }
    }

    

    function consultarUsuarios() {
        // Verificar si el usuario tiene el rol necesario para acceder
        if ($_SESSION['usuario']->getIdRol() == 1) {
            // Obtener el total de usuarios registrados
            $totalUsuarios = $this->usuarioDAO->obtenerTotalUsuarios();
    
            // Obtener los usuarios con id_rol = 2
            $id_rol = 2;
            $usuariosRolDos = $this->usuarioDAO->obtenerUsuariosPorRol($id_rol);

            // Renderizar la vista y pasar los datos necesarios
            include RUTA_PRINCIPAL . '/vista/listarUsuarios.php';
        } else {
            // Redirigir si el usuario no tiene permisos
            header('Location: ' . VISTA_REGISTRAR_PRODUCTOS['url']);
        }
    }

    // function consultarPreguntas() {
    //     if ($_SESSION['usuario']->getIdRol() == 1) {

    //         $tecnologias = $this->consultarTecnologiasAdmin();

    //         $tecnologiasConPreguntas = $this->consultarTecnologiasConPreguntas();

    //         include RUTA_PRINCIPAL . '/vista/listarPreguntas.php';
    //     } else {
    //         header('Location: ' . VISTA_REGISTRAR_PRODUCTOS['url']);
    //     }
    // }

    // function consultarPruebas() {
    //     if ($_SESSION['usuario']->getIdRol() == 1) {

    //         $detallesPruebas = $this->consultarPruebasConDetalles();

    //         $detallesEstadoPruebas = $this->consultarEstadoPruebas();

    //         include RUTA_PRINCIPAL . '/vista/listarPruebas.php';
    //     } else {
    //         header('Location: ' . VISTA_REGISTRAR_PRODUCTOS['url']);
    //     }
    // }

    // function consultarCertificados() {
    //     if ($_SESSION['usuario']->getIdRol() == 1) {

    //         $usuariosCertificados = $this->consultarUsuariosCertificados();

    //         $todosCertificados = $this->consultarTodosLosCertificados();

    //         include RUTA_PRINCIPAL . '/vista/listarCertificados.php';
    //     } else {
    //         header('Location: ' . VISTA_REGISTRAR_PRODUCTOS['url']);
    //     }
    // }


    // function consultarTecnologiasAdmin() {
    //     // Obtener las tecnologías desde el DAO
    //     $tecnologias = $this->usuarioDAO->obtenerTecnologiasPorCategoriaIT();
    
    //     // Inicializamos un array para organizar los datos
    //     $tecnologiasAgrupadas = [];
    //     $cantidadCategoriasIT = 0;
    
    //     // Recorremos las tecnologías y las agrupamos por categoría IT
    //     foreach ($tecnologias as $tecnologia) {
    //         // Si no existe la categoría en el array, la inicializamos
    //         if (!isset($tecnologiasAgrupadas[$tecnologia['categoria_IT']])) {
    //             $tecnologiasAgrupadas[$tecnologia['categoria_IT']] = [
    //                 'categoria_IT' => $tecnologia['categoria_IT'],
    //                 'cantidadNombreCategoria' => 0,
    //                 'tecnologias' => []
    //             ];
    //             // Aumentamos la cantidad de categorías IT
    //             $cantidadCategoriasIT++;
    //         }
    
    //         // Añadimos la tecnología a la categoría correspondiente
    //         $tecnologiasAgrupadas[$tecnologia['categoria_IT']]['tecnologias'][] = $tecnologia['nombre_tecnologia'];
    //         // Aumentamos el contador de tecnologías por categoría
    //         $tecnologiasAgrupadas[$tecnologia['categoria_IT']]['cantidadNombreCategoria']++;
    //     }
    
    //     // Retornamos la cantidad de categorías y las tecnologías agrupadas
    //     return [
    //         'cantidadCategoriasIT' => $cantidadCategoriasIT,
    //         'tecnologiasYCategorias' => $tecnologiasAgrupadas
    //     ];
    // }


    // // Método para obtener las tecnologías con preguntas
    // function consultarTecnologiasConPreguntas() {
    //     // Obtener las tecnologías con sus preguntas desde el DAO
    //     $tecnologiasConPreguntas = $this->usuarioDAO->obtenerTecnologiasConPreguntasPorCategoriaIT();
    
    //     // Inicializamos un array para organizar los datos
    //     $tecnologiasAgrupadas = [];
    //     $cantidadCategoriasIT = 0;
    
    //     // Recorremos las tecnologías y las agrupamos por categoría IT
    //     foreach ($tecnologiasConPreguntas as $tecnologia) {
    //         // Si no existe la categoría en el array, la inicializamos
    //         if (!isset($tecnologiasAgrupadas[$tecnologia['categoria_IT']])) {
    //             $tecnologiasAgrupadas[$tecnologia['categoria_IT']] = [
    //                 'categoria_IT' => $tecnologia['categoria_IT'],
    //                 'cantidadNombreCategoria' => 0,
    //                 'tecnologias' => []
    //             ];
    //             // Aumentamos la cantidad de categorías IT
    //             $cantidadCategoriasIT++;
    //         }
    
    //         // Añadimos la tecnología a la categoría correspondiente
    //         $tecnologiasAgrupadas[$tecnologia['categoria_IT']]['tecnologias'][] = [
    //             'nombre_tecnologia' => $tecnologia['nombre_tecnologia'],
    //             'total_preguntas' => $tecnologia['total_preguntas'],
    //             'total_preguntas_basico' => $tecnologia['total_preguntas_basico'],
    //             'total_preguntas_medio' => $tecnologia['total_preguntas_medio'],
    //             'total_preguntas_avanzado' => $tecnologia['total_preguntas_avanzado'],
    //         ];
    //         // Aumentamos el contador de tecnologías por categoría
    //         $tecnologiasAgrupadas[$tecnologia['categoria_IT']]['cantidadNombreCategoria']++;
    //     }
    
    //     // Retornamos la cantidad de categorías y las tecnologías agrupadas
    //     return [
    //         'cantidadCategoriasIT' => $cantidadCategoriasIT,
    //         'tecnologiasYCategorias' => $tecnologiasAgrupadas
    //     ];
    // }


    // // FUNCIONA DIVINAMENTE
    // function consultarPruebasConDetalles() {
    //     // Obtener las pruebas con detalles desde el DAO
    //     $pruebasConDetalles = $this->usuarioDAO->obtenerPruebasConDetalles();
        
    //     // Obtener todas las tecnologías, estados y usuarios
    //     $tecnologias = $this->usuarioDAO->obtenerTecnologias();
    //     $estados = $this->usuarioDAO->obtenerEstados();
    //     $usuarios = $this->usuarioDAO->obtenerUsuarios();
        
    //     // Inicializamos un array para organizar los datos
    //     $pruebasAgrupadas = [];
    //     $totalPruebasGeneradas = 0;
    
    //     // Verificamos si existen pruebas en el resultado
    //     if (!empty($pruebasConDetalles)) {
    //         // El total de pruebas generadas se encuentra en cualquier fila (gracias a COUNT OVER())
    //         $totalPruebasGeneradas = $pruebasConDetalles[0]['total_pruebas'];
    
    //         // Recorremos las pruebas y las organizamos en el array
    //         foreach ($pruebasConDetalles as $prueba) {
    //             $categoria = $prueba['categoria_IT'];
    //             $tecnologia = $prueba['nombre_tecnologia'];
    //             $dificultad = $prueba['dificultad'];
    
    //             // Si no existe la categoría en el array, la inicializamos
    //             if (!isset($pruebasAgrupadas[$categoria])) {
    //                 $pruebasAgrupadas[$categoria] = [];
    //             }
    
    //             // Si no existe la tecnología dentro de la categoría, la inicializamos
    //             if (!isset($pruebasAgrupadas[$categoria][$tecnologia])) {
    //                 $pruebasAgrupadas[$categoria][$tecnologia] = [];
    //             }
    
    //             // Si no existe la dificultad dentro de la tecnología, la inicializamos en 0
    //             if (!isset($pruebasAgrupadas[$categoria][$tecnologia][$dificultad])) {
    //                 $pruebasAgrupadas[$categoria][$tecnologia][$dificultad] = 0;
    //             }
    
    //             // Incrementamos el total de pruebas para esa categoría, tecnología y dificultad
    //             $pruebasAgrupadas[$categoria][$tecnologia][$dificultad]++;
    //         }
    //     }
    
    //     // Aseguramos que todas las categorías y tecnologías estén presentes, incluso si no tienen pruebas
    //     foreach ($tecnologias as $tecnologia) {
    //         foreach ($estados as $estado) {
    //             foreach ($usuarios as $usuario) {
    //                 $categoria = $tecnologia['categoria_IT'];  // Asegúrate de que esta columna exista en la tabla de tecnología o usa la que corresponda
    
    //                 // Si no existe la categoría en el array, la inicializamos
    //                 if (!isset($pruebasAgrupadas[$categoria])) {
    //                     $pruebasAgrupadas[$categoria] = [];
    //                 }
    
    //                 // Si no existe la tecnología dentro de la categoría, la inicializamos
    //                 if (!isset($pruebasAgrupadas[$categoria][$tecnologia['nombre_tecnologia']])) {
    //                     $pruebasAgrupadas[$categoria][$tecnologia['nombre_tecnologia']] = [];
    //                 }
    
    //                 // Aseguramos que haya campos para las dificultades
    //                 foreach (['Básico', 'Medio', 'Avanzado'] as $dificultad) {
    //                     if (!isset($pruebasAgrupadas[$categoria][$tecnologia['nombre_tecnologia']][$dificultad])) {
    //                         $pruebasAgrupadas[$categoria][$tecnologia['nombre_tecnologia']][$dificultad] = 0;
    //                     }
    //                 }
    //             }
    //         }
    //     }
    
    //     // Retornamos el total de pruebas generadas y los datos organizados por categoría, tecnología y dificultad
    //     return [
    //         'totalPruebasGeneradas' => $totalPruebasGeneradas,
    //         'pruebasAgrupadas' => $pruebasAgrupadas
    //     ];
    // }


    // function consultarEstadoPruebas() {
    //     // Obtener los estados desde la base de datos
    //     $estados = $this->usuarioDAO->obtenerEstados();
    //     $pruebasConDetalles = $this->usuarioDAO->obtenerPruebasConDetalles();
    
    //     // Crear un array con los estados como claves
    //     $estadoPruebas = [];
    //     foreach ($estados as $estado) {
    //         $estadoPruebas[$estado['nombre_estado']] = 0;
    //     }
    
    //     // Inicializar pruebas agrupadas
    //     $pruebasAgrupadas = [];
    //     $totalPruebasGeneradas = $pruebasConDetalles[0]['total_pruebas'] ?? 0;
    
    //     // Procesar las pruebas
    //     foreach ($pruebasConDetalles as $prueba) {
    //         $categoria = $prueba['categoria_IT'];
    //         $tecnologia = $prueba['nombre_tecnologia'];
    //         $dificultad = $prueba['dificultad'];
    //         $estado = $prueba['nombre_estado'];
    
    //         // Inicializar el array de pruebas agrupadas si es necesario
    //         if (!isset($pruebasAgrupadas[$categoria])) {
    //             $pruebasAgrupadas[$categoria] = [];
    //         }
    
    //         if (!isset($pruebasAgrupadas[$categoria][$tecnologia])) {
    //             $pruebasAgrupadas[$categoria][$tecnologia] = [];
    //         }
    
    //         if (!isset($pruebasAgrupadas[$categoria][$tecnologia][$dificultad])) {
    //             $pruebasAgrupadas[$categoria][$tecnologia][$dificultad] = [
    //                 'detalles' => []
    //             ];
    //             // Agregar el conteo por estado de manera dinámica
    //             foreach ($estadoPruebas as $key => $value) {
    //                 $pruebasAgrupadas[$categoria][$tecnologia][$dificultad][$key] = 0;
    //             }
    //         }
    
    //         // Contar el estado
    //         if (isset($pruebasAgrupadas[$categoria][$tecnologia][$dificultad][$estado])) {
    //             $pruebasAgrupadas[$categoria][$tecnologia][$dificultad][$estado]++;
    //         }
    
    //         // Almacenar detalles de la prueba
    //         $pruebasAgrupadas[$categoria][$tecnologia][$dificultad]['detalles'][] = [
    //             'id_prueba' => $prueba['id_prueba'],
    //             'usuario' => $prueba['nombre'],
    //             'usuario_apellido' => $prueba['apellido'],
    //             'estado' => $estado,
    //             'fecha_creacion' => $prueba['fecha_generacion'],
    //             'fecha_presentacion' => $prueba['fecha_presentacion']
    //         ];
    //     }
    
    //     return [
    //         'totalPruebasGeneradas' => $totalPruebasGeneradas,
    //         'estadoPruebas' => $estadoPruebas,
    //         'pruebasAgrupadas' => $pruebasAgrupadas
    //     ];
    // }

    
    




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

    // // FUNCIONA PARA AJUSTAR CON CARRITO
    // function vistaPerfilUser()
    // {
    //     if ($_SESSION['usuario']->getIdRol() == 2) {
    //         // Obtener los datos de la base de datos
    //         $listaTechs = $this->usuarioDAO->consultarTecnologiasPorCategoria();
    
    //         // Agrupar tecnologías por categoría
    //         $categoriasAgrupadas = [];
    //         foreach ($listaTechs as $tech) {
    //             $categoria = $tech->categoria_IT;
    
    //             // Si la categoría no existe en el array, la creamos
    //             if (!isset($categoriasAgrupadas[$categoria])) {
    //                 $categoriasAgrupadas[$categoria] = [];
    //             }
    
    //             // Añadir la tecnología bajo la categoría correspondiente
    //             $categoriasAgrupadas[$categoria][] = $tech;
    //         }

    //         // Consulta para verificar si el usuario tiene una prueba generada
    //         $id_usuario = $_SESSION['usuario']->getIdUsuario();
    //         $existePrueba = $this->usuarioDAO->verificarExistenciaPrueba($id_usuario);

    //         // Organizar las preguntas por id_prueba
    //         $preguntasPrueba = [];
    //         if ($existePrueba) {
    //             foreach ($existePrueba as $prueba) {
    //                 $id_tecnologia = $prueba->id_tecnologia;
    //                 $dificultad = $prueba->dificultad;
    //                 $preguntasPrueba[$prueba->id_prueba] = $this->usuarioDAO->obtenerPreguntasPruebaUser($id_tecnologia, $dificultad);
    //             }
    //         }
    
    //         // Pasar las categorías agrupadas a la vista
    //         include RUTA_PRINCIPAL . '/vista/miPerfil.php';

    //     } else {
    //         header('Location: ' . VISTA_REGISTRAR_PRODUCTOS['url']);
    //         // echo('error');
    //     }
    // }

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
