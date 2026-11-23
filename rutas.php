<?php

define('RUTA_PRINCIPAL', __DIR__);
define('PROYECTO', '/pequenas_criaturas/');
define('RECURSOS_CSS', PROYECTO . 'vista/css');
define('RECURSOS_JS', PROYECTO . 'vista/js');
define('RECURSOS_IMG_MARCA', PROYECTO . 'vista/imagenes/marca');
define('RECURSOS_IMG', PROYECTO . 'vista/imagenes');
define('RECURSOS_IMG_PRODUCTOS', PROYECTO . '/vista/imagenes/productos');
define('RECURSOS_IMG_PRODUCTOS_VIDEOS', PROYECTO . '/vista/imagenes/productos/videos');
define('RECURSOS_PLUGINS', PROYECTO . 'vista/plugins');
define('URL_PRINCIPAL', PROYECTO . 'index.php');
define('URL_INICIAR_SESION', URL_PRINCIPAL . '/vista/iniciarSesion.php');
define('RUTA_DOMPDF', __DIR__ . '/../lib/dompdf');
define('RECURSOS_IMG_MARCA_PDF', PROYECTO . 'vista/imagenes/marca');
define('RECURSOS_UPLOAD_PDF', __DIR__ . 'vista/uploads/ventas');


// FLUJO INICIAR SESIÓN
define('VISTA_INICIAR_SESION', array(
    'clase' => 'UsuarioControl',
    'metodo' => 'vistaIniciarSesion',
    'url' => URL_PRINCIPAL . '/iniciar-sesion'
));

define('INICIAR_SESION', array(
    'clase' => 'UsuarioControl',
    'metodo' => 'iniciarSesion',
    'url' => URL_PRINCIPAL . '/iniciar-sesion/validar'
));

define('LOGUEAR', array(
    'clase' => 'UsuarioControl',
    'metodo' => 'loguear',
    'url' => URL_PRINCIPAL . '/iniciar-sesion/loguear'
));

define('CERRAR_SESION', array(
    'clase' => 'UsuarioControl',
    'metodo' => 'cerrarSesion',
    'url' => URL_PRINCIPAL . '/cerrar-sesion'
));


// FLUJO ADMIN
define('PRINCIPAL_ADMIN', array(
    'clase' => 'UsuarioControl',
    'metodo' => 'principalAdmin',
    'url' => URL_PRINCIPAL . '/admin/home'
));

define('LISTAR_USUARIOS', array(
    'clase' => 'UsuarioControl',
    'metodo' => 'consultarUsuarios',
    'url' => URL_PRINCIPAL . '/admin/consultar-usuarios'
));

// // HACE PARTE DEL FLUJO DEL ADMIN
// define('VISTA_REGISTRAR_CATEGORIAS', array(
//     'clase' => 'UsuarioControl',
//     'metodo' => 'vistaRegistrarCategorias',
//     'url' => URL_PRINCIPAL . '/admin/registrar-categoria'
// ));

// define('REGISTRAR_CATEGORIA', array(
//     'clase' => 'UsuarioControl',
//     'metodo' => 'registrarCategoria',
//     'url' => URL_PRINCIPAL . '/admin/registrar-categoria/guardar'
// ));

// define('REGISTRAR_SUBCATEGORIA', array(
//     'clase' => 'UsuarioControl',
//     'metodo' => 'registrarSubcategoria',
//     'url' => URL_PRINCIPAL . '/admin/registrar-subcategoria/guardar'
// ));

// define('LISTAR_CATEGORIAS', array(
//     'clase' => 'UsuarioControl',
//     'metodo' => 'vistaConsultarCategorias',
//     'url' => URL_PRINCIPAL . '/admin/listar-categorias'
// ));

// define('INACTIVAR_CATEGORIA', array(
//     'clase' => 'UsuarioControl',
//     'metodo' => 'inactivarCategoria',
//     'url' => URL_PRINCIPAL . '/admin/listar-categorias/inactivar'
// ));

// define('ACTIVAR_CATEGORIA', array(
//     'clase' => 'UsuarioControl',
//     'metodo' => 'activarCategoria',
//     'url' => URL_PRINCIPAL . '/admin/listar-categorias/activar'
// ));

// define('INACTIVAR_SUBCATEGORIA', array(
//     'clase' => 'UsuarioControl',
//     'metodo' => 'inactivarSubcategoria',
//     'url' => URL_PRINCIPAL . '/admin/consultar-subcategoria/inactivar'
// ));

// define('ACTIVAR_SUBCATEGORIA', array(
//     'clase' => 'UsuarioControl',
//     'metodo' => 'activarSubcategoria',
//     'url' => URL_PRINCIPAL . '/admin/consultar-subcategoria/activar'
// ));

// define('CONSULTAR_SUBCATEGORIA_ID', array(
//     'clase' => 'UsuarioControl',
//     'metodo' => 'consultarSubcategoriasID',
//     'url' => URL_PRINCIPAL . '/admin/consultar-subcategoria/editar'
// ));

// define('EDITAR_SUBCATEGORIA', array(
//     'clase' => 'UsuarioControl',
//     'metodo' => 'editarSubcategoria',
//     'url' => URL_PRINCIPAL . '/admin/consultar-subcategoria/editar/guardar'
// ));

// define('CONSULTAR_CATEGORIA_ID', array(
//     'clase' => 'UsuarioControl',
//     'metodo' => 'consultarCategoriaID',
//     'url' => URL_PRINCIPAL . '/admin/consultar-categoria/editar'
// ));

// define('CONSULTAR_SUBCATEGORIAS_ID', array(
//     'clase' => 'UsuarioControl',
//     'metodo' => 'consultarSubcategorias',
//     'url' => URL_PRINCIPAL . '/admin/consultar-subcategoria'
// ));

// define('EDITAR_CATEGORIA', array(
//     'clase' => 'UsuarioControl',
//     'metodo' => 'editarCategoria',
//     'url' => URL_PRINCIPAL . '/admin/consultar-categoria/editar/guardar'
// ));

define('VISTA_REGISTRAR_PRODUCTOS', array(
    'clase' => 'UsuarioControl',
    'metodo' => 'vistaRegistrarProductos',
    'url' => URL_PRINCIPAL . '/admin/registrar-productos'
));

define('REGISTRAR_PRODUCTOS', array(
    'clase' => 'UsuarioControl',
    'metodo' => 'registrarProductos',
    'url' => URL_PRINCIPAL . '/admin/registrar-productos/guardar'
));

define('REGISTRAR_PRODUCTOS_VIDEOS', array(
    'clase' => 'UsuarioControl',
    'metodo' => 'registrarProductosVideos',
    'url' => URL_PRINCIPAL . '/admin/registrar-productos/guardar-video'
));

define('LISTAR_PRODUCTOS', array(
    'clase' => 'UsuarioControl',
    'metodo' => 'listarProductos',
    'url' => URL_PRINCIPAL . '/admin/consultar-productos'
));

define('LISTAR_PRODUCTO_ID', array(
    'clase' => 'UsuarioControl',
    'metodo' => 'consultarProductoID',
    'url' => URL_PRINCIPAL . '/admin/consultar-producto/id'
));

define('EDITAR_PRODUCTO', array(
    'clase' => 'UsuarioControl',
    'metodo' => 'editarProducto',
    'url' => URL_PRINCIPAL . '/admin/consultar-producto/editar'
));

define('INACTIVAR_PRODUCTO', array(
    'clase' => 'UsuarioControl',
    'metodo' => 'inactivarProducto',
    'url' => URL_PRINCIPAL . '/admin/consultar-producto/inactivar'
));

define('ACTIVAR_PRODUCTO', array(
    'clase' => 'UsuarioControl',
    'metodo' => 'activarProducto',
    'url' => URL_PRINCIPAL . '/admin/consultar-producto/activar'
));

define('ELIMINAR_PRODUCTO', array(
    'clase' => 'UsuarioControl',
    'metodo' => 'eliminarProducto',
    'url' => URL_PRINCIPAL . '/admin/consultar-producto/eliminar'
));

define('INACTIVAR_PRODUCTO_VIDEO', array(
    'clase' => 'UsuarioControl',
    'metodo' => 'inactivarProductoVideo',
    'url' => URL_PRINCIPAL . '/admin/consultar-producto-video/inactivar'
));

define('ACTIVAR_PRODUCTO_VIDEO', array(
    'clase' => 'UsuarioControl',
    'metodo' => 'activarProductoVideo',
    'url' => URL_PRINCIPAL . '/admin/consultar-producto-video/activar'
));

define('ELIMINAR_PRODUCTO_VIDEO', array(
    'clase' => 'UsuarioControl',
    'metodo' => 'eliminarProductoVideo',
    'url' => URL_PRINCIPAL . '/admin/consultar-producto-video/eliminar'
));


// FLUJO REGISTRAR USUARIO
define('VISTA_REGISTRAR_USER', array(
    'clase' => 'UsuarioControl',
    'metodo' => 'vistaRegistrarUsuario',
    'url' => URL_PRINCIPAL . '/registrar-usuario'
));

define('REGISTRAR_USER', array(
    'clase' => 'UsuarioControl',
    'metodo' => 'registrarUsuario',
    'url' => URL_PRINCIPAL . '/registrar-usuario/guardar'
));


// FLUJO CLIENTE
define('PRINCIPAL_CLIENTE', array(
    'clase' => 'UsuarioControl',
    'metodo' => 'principalCliente',
    'url' => URL_PRINCIPAL . '/home'
));


define('VISTA_PERFIL_USER', array(
    'clase' => 'UsuarioControl',
    'metodo' => 'vistaPerfilUser',
    'url' => URL_PRINCIPAL . '/mi-perfil'
));

