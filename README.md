# Pequeñas Criaturas - Aplicación web PHP

## Descripción general

**Pequeñas Criaturas** es una aplicación web orientada a la comercialización y gestión de productos tejidos a mano, especialmente amigurumis y otras creaciones artesanales.

El proyecto está desarrollado con PHP y MySQL, utilizando el patrón de arquitectura **Modelo-Vista-Controlador (MVC)** para organizar la lógica de negocio, el acceso a los datos y la presentación de la información.

La aplicación cuenta con una estructura de acceso a datos mediante PDO y clases DAO, así como objetos de valor (VO) para representar las entidades del sistema.

Actualmente, el desarrollo se encuentra enfocado en la construcción de los módulos administrativos y las funcionalidades de gestión de productos, usuarios y procesos relacionados con la operación de la tienda.

## Tecnologías utilizadas

- **PHP:** lenguaje de programación del lado del servidor.
- **MySQL:** sistema gestor de bases de datos.
- **PDO:** conexión y ejecución de consultas a la base de datos.
- **HTML5:** estructura de las interfaces.
- **CSS3:** estilos y presentación visual.
- **JavaScript:** funcionalidades e interacciones del lado del cliente.
- **jQuery:** manipulación del DOM y manejo de eventos.
- **Bootstrap:** diseño responsive y componentes de interfaz.
- **SweetAlert2:** visualización de alertas y mensajes de confirmación.
- **Font Awesome:** biblioteca de iconos.
- **Dompdf:** biblioteca incorporada al proyecto para la generación de documentos PDF.
- **XAMPP:** entorno de desarrollo local.
- **Git y GitHub:** control de versiones y alojamiento del repositorio.

## Estructura del proyecto

La aplicación está organizada de acuerdo con el patrón MVC y separa las responsabilidades de control, presentación y acceso a datos.

```text
pequenas_criaturas/

│
├── control/
│   ├── ClienteControl.php
│   ├── Sesion.php
│   └── UsuarioControl.php
│
├── modelo/
│   ├── base_datos/
│   │   └── Conexion.php
│   │
│   ├── dao/
│   │   ├── DetallePedidoDAO.php
│   │   ├── PagoDAO.php
│   │   ├── PedidoDAO.php
│   │   ├── PrincipalDAO.php
│   │   ├── ProductoDAO.php
│   │   └── UsuarioDAO.php
│   │
│   └── vo/
│       ├── Carrito.php
│       ├── Categoria.php
│       ├── CostoProduccion.php
│       ├── DetallePedido.php
│       ├── EstadoPago.php
│       ├── EstadoPedido.php
│       ├── EstadoProducto.php
│       ├── ItemCarrito.php
│       ├── Multimedia.php
│       ├── Pago.php
│       ├── Pedido.php
│       ├── Producto.php
│       ├── Rol.php
│       └── Usuario.php
│
├── vista/
│   ├── css/
│   │   ├── estilos.css
│   │   └── estilos_admin.css
│   │
│   ├── imagenes/
│   │   ├── marca/
│   │   └── productos/
│   │
│   ├── js/
│   │   └── validacion.js
│   │
│   ├── plugins/
│   │
│   ├── calcularCostos.php
│   ├── consultarProductos.php
│   ├── generarReportes.php
│   ├── gestionPedidos.php
│   ├── iniciarSesion.php
│   ├── listarClientes.php
│   ├── miPerfil.php
│   ├── principalAdmin.php
│   ├── principalCliente.php
│   ├── registrarProducto.php
│   └── registrarUsuario.php
│
├── lib/
│   └── dompdf/
│
├── cargar.php
├── index.php
├── rutas.php
├── README.md
└── pequenas_criaturas.sql
```

### Organización de los componentes

- **control/:** contiene las clases encargadas de recibir las solicitudes, ejecutar la lógica de la aplicación y coordinar la comunicación entre el modelo y las vistas.
- **modelo/base_datos/:** contiene la clase encargada de establecer la conexión con MySQL mediante PDO.
- **modelo/dao/:** contiene las clases de acceso a datos, responsables de ejecutar las operaciones y consultas sobre la base de datos.
- **modelo/vo/:** contiene los objetos de valor que representan las entidades y estructuras de información del sistema.
- **vista/:** contiene las interfaces de usuario desarrolladas con PHP, HTML, CSS, JavaScript, jQuery y Bootstrap.
- **lib/:** contiene bibliotecas externas incorporadas al proyecto, como Dompdf.
- **cargar.php:** implementa la carga automática de clases mediante `spl_autoload_register()`.
- **index.php:** funciona como punto de entrada de la aplicación y gestiona la identificación y ejecución de las rutas.
- **rutas.php:** centraliza la definición de constantes, direcciones y rutas de navegación.

## Requisitos previos

Para ejecutar el proyecto en un entorno local se requiere:

- PHP 8 o superior.
- MySQL o MariaDB.
- Servidor Apache.
- XAMPP o un entorno equivalente.
- Extensión PDO para PHP y controlador PDO MySQL habilitados.
- Navegador web actualizado.

## Instalación y configuración

### 1. Clonar el repositorio

Clonar el repositorio en el directorio de proyectos de XAMPP:

```bash
git clone https://github.com/KamiloM3491/pequenas_criaturas.git
```

Ubicar la carpeta del proyecto dentro de:

```text
C:\xampp\htdocs\
```

La estructura resultante debe ser:

```text
C:\xampp\htdocs\pequenas_criaturas\
```

### 2. Configurar el entorno local

Abrir el panel de control de XAMPP e iniciar los servicios:

- Apache.
- MySQL.

### 3. Crear la base de datos

Ingresar a phpMyAdmin desde el navegador:

```text
http://localhost/phpmyadmin/
```

Crear una base de datos con el nombre:

```text
pequenas_criaturas
```

### 4. Importar la base de datos

Seleccionar la base de datos `pequenas_criaturas` y utilizar la opción **Importar** para cargar el archivo:

```text
pequenas_criaturas.sql
```

Este archivo contiene la estructura y los datos incluidos en la exportación de la base de datos del proyecto.

### 5. Configurar la conexión

La conexión a MySQL se encuentra definida en:

```text
modelo/base_datos/Conexion.php
```

Configuración actual:

```php
$cnn = new PDO(
    'mysql:host=localhost;port=3306;dbname=pequenas_criaturas;charset=UTF8',
    'root',
    ''
);
```

Si el entorno local utiliza credenciales diferentes, se deben ajustar el host, puerto, nombre de la base de datos, usuario y contraseña según corresponda.

## Ejecución del proyecto

Una vez iniciados Apache y MySQL, y configurada la base de datos, acceder desde el navegador a:

```text
http://localhost/pequenas_criaturas/
```

El archivo `index.php` funciona como punto de entrada de la aplicación. A partir de las rutas definidas en `rutas.php`, identifica la solicitud y ejecuta el método correspondiente de la clase de control.

## Gestión de rutas

Las rutas de navegación se centralizan en el archivo:

```text
rutas.php
```

En este archivo se definen las constantes utilizadas para identificar las rutas, sus clases de control y los métodos encargados de atender cada solicitud.

La definición e implementación de las rutas continúa en desarrollo a medida que se incorporan nuevas funcionalidades a la aplicación.

## Funcionalidades implementadas

Actualmente, el proyecto cuenta con los siguientes componentes y funcionalidades:

### Estructura y arquitectura

- Implementación de la arquitectura MVC.
- Desarrollo de las clases VO correspondientes a las entidades del sistema.
- Desarrollo de las clases DAO para el acceso a datos.
- Conexión a MySQL mediante PDO.
- Carga automática de clases.
- Definición de rutas de navegación.

### Gestión de usuarios

- Registro de usuarios.
- Inicio de sesión.
- Gestión de sesiones.
- Discriminación de acceso según el rol del usuario.

### Panel administrativo

- Implementación de la interfaz principal del administrador.
- Consulta de información general de productos.
- Consulta de la cantidad total de productos.
- Consulta de cantidades de productos clasificadas por estado.
- Consulta de indicadores relacionados con el inventario.

### Gestión de productos

- Consulta y visualización de productos.
- Filtro de búsqueda por nombre del producto.
- Filtro por categoría.
- Filtro por estado.
- Combinación de los criterios de búsqueda.
- Paginación de productos directamente en la tabla de consulta.
- Visualización de indicadores y estadísticas de productos.
- Modal para visualizar el detalle de un producto.
- Modal para editar la información de un producto.
- Actualización de información mediante solicitudes AJAX.
- Modal para habilitar e inhabilitar productos.
- Confirmación de las operaciones de cambio de estado.
- Actualización del estado de los productos mediante solicitudes AJAX.
- Control de disponibilidad según la cantidad de existencias.
- Reactivación de productos considerando su stock: los productos con existencias pasan al estado Disponible y aquellos sin existencias pasan al estado Agotado.

### Diseño e interfaz

- Diseño de interfaces de escritorio.
- Adaptación responsive para dispositivos móviles.
- Implementación de Bootstrap.
- Uso de jQuery para la interacción con los componentes de la interfaz.
- Implementación de SweetAlert2 para alertas, confirmaciones y mensajes de respuesta.
- Integración de Font Awesome para los iconos.
- Adaptación de las interfaces a los diseños realizados previamente en las evidencias del proyecto.

## Estado actual del proyecto

El proyecto **Pequeñas Criaturas** se encuentra en desarrollo. Cuenta con una estructura MVC, clases de acceso a datos, objetos de valor y funcionalidades iniciales de autenticación y administración.

El módulo administrativo ha avanzado especialmente en la gestión de productos, incluyendo consulta, filtrado, paginación, edición y control de estados según las existencias disponibles.

Todavía existen componentes y procesos pendientes de implementación e integración para completar el funcionamiento general de la aplicación.

### Funcionalidades pendientes

- Completar la definición e implementación de las rutas restantes.
- Continuar con el desarrollo de los módulos de gestión de pedidos y sus detalles.
- Completar los procesos relacionados con los pagos.
- Desarrollar las funcionalidades del carrito de compras y el proceso de compra.
- Completar el módulo de cálculo de costos de producción.
- Completar la generación de reportes.
- Finalizar las funcionalidades correspondientes al perfil del cliente.
- Realizar pruebas de funcionamiento e integración de los módulos.

El estado de cada funcionalidad puede cambiar a medida que avance el desarrollo del proyecto.

## Control de versiones

El proyecto utiliza Git para el control de versiones y GitHub como plataforma de alojamiento del repositorio.

Para consultar los cambios y versiones del proyecto, se puede acceder al historial de commits del repositorio.

Repositorio:

https://github.com/KamiloM3491/pequenas_criaturas

## Contribuciones

El proyecto se encuentra en desarrollo. Las mejoras, correcciones y sugerencias pueden gestionarse mediante el repositorio de GitHub.

## Licencia

Actualmente, el proyecto no cuenta con una licencia de distribución definida.