<?php

namespace modelo\dao;

use modelo\vo\Usuario;
use PDO;

class UsuarioDAO {

    protected $cnn;
    protected $tabla;

    public function __construct(&$cnn, $tabla) {
        $this->cnn = $cnn;
        $this->tabla = 'usuario';
    }

    // FLUJO INICIAR SESIÓN
    function autenticar($correo, $contrasena){
        $sentencia = $this->cnn->prepare("SELECT * FROM usuario WHERE correo = :correo AND contrasena = :contrasena");
        $sentencia->execute(array('correo' => $correo, 'contrasena' => $contrasena));
        $resultado = $sentencia->fetchAll();
        if(empty($resultado)){
            return null;
        }
        $registro = $resultado[0];
        $usuario = new Usuario();
        $usuario->convertir($registro, false);
        return $usuario;
    }

    function consultarCorreo($correo){
        $sentencia = $this->cnn->prepare("SELECT * FROM usuario WHERE correo = :correo");
        $sentencia->execute(array('correo' => $correo));
        $resultado = $sentencia->fetchAll();
        if(!empty($resultado)){
            return $resultado;
        }else{
            return null;
        }
    }

    // FLUJO ADMIN
    function listarUsuarios() {
        // Consulta SQL para unir las tablas relacionadas
        $sql = "
            SELECT p.*, 
                   t.*, 
                   u.*, 
                   e.*, 
                   r.* 
            FROM usuario u
            INNER JOIN resultado r ON u.id_usuario = r.id_usuario
            INNER JOIN prueba p ON r.id_prueba = p.id_prueba
            INNER JOIN tecnologia t ON p.id_tecnologia = t.id_tecnologia
            INNER JOIN estado e ON r.id_estado = e.id_estado;
        ";
    
        // Preparar y ejecutar la consulta
        $sentencia = $this->cnn->prepare($sql);
        $sentencia->execute();
        
        // Retornar los resultados como un array de objetos
        return $sentencia->fetchAll(PDO::FETCH_OBJ);
    }


    // function listarInformacionCompleta() {
    //     $sentencia = $this->cnn->prepare("
    //         SELECT 
    //             u.*, 
    //             r.*, 
    //             p.*, 
    //             t.*, 
    //             es.*, 
    //             pr.*
    //         FROM usuario u
    //         LEFT JOIN rol r ON u.id_rol = r.id_rol
    //         LEFT JOIN resultado p ON u.id_usuario = p.id_usuario
    //         LEFT JOIN prueba t ON p.id_prueba = t.id_prueba
    //         LEFT JOIN tecnologia te ON t.id_tecnologia = te.id_tecnologia
    //         LEFT JOIN estado es ON t.id_estado = es.id_estado
    //         LEFT JOIN pregunta pr ON te.id_tecnologia = pr.id_tecnologia
    //         GROUP BY 
    //             u.id_usuario,
    //             t.id_prueba,
    //             pr.id_pregunta;
    //     ");
    //     $sentencia->execute();
    //     $resultado = $sentencia->fetchAll(PDO::FETCH_OBJ);
    //     return $resultado;
    // }
    
    
    

    function contarUsuariosPorRol($id_rol) {
        $sentencia = $this->cnn->prepare("
            SELECT COUNT(*) as total 
            FROM usuario 
            WHERE id_rol = :id_rol
        ");
        $sentencia->bindParam(':id_rol', $id_rol, PDO::PARAM_INT);
        $sentencia->execute();
        $resultado = $sentencia->fetch(PDO::FETCH_OBJ);
        return $resultado->total;
    }


    // Obtener todos los datos de la tabla usuarios junto con su rol
    function obtenerUsuariosConRoles() {
        $sentencia = $this->cnn->prepare("
            SELECT 
                u.*, 
                r.nombre_rol 
            FROM 
                usuario u
            LEFT JOIN 
                rol r ON u.id_rol = r.id_rol
        ");
        $sentencia->execute();
        $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);
        return $resultado;
    }

    // Obtener el total de usuarios registrados
    function obtenerTotalUsuarios() {
        $sentencia = $this->cnn->prepare("SELECT COUNT(*) AS total FROM usuario");
        $sentencia->execute();
        $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);
        return $resultado['total'];
    }

    // Obtener el total de usuarios por un rol específico
    function obtenerTotalPorRol($id_rol) {
        $sentencia = $this->cnn->prepare("
            SELECT COUNT(*) AS total 
            FROM usuario 
            WHERE id_rol = :id_rol
        ");
        $sentencia->execute(array('id_rol' => $id_rol));
        $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);
        return $resultado['total'];
    }

    // Obtener los datos de usuarios y su rol para un id_rol específico
    function obtenerUsuariosPorRol($id_rol) {
        $sentencia = $this->cnn->prepare("
            SELECT 
                u.*, 
                r.nombre_rol 
            FROM 
                usuario u
            LEFT JOIN 
                rol r ON u.id_rol = r.id_rol
            WHERE 
                u.id_rol = :id_rol
        ");
        $sentencia->execute(array('id_rol' => $id_rol));
        $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);
        return $resultado;
    }

    
    // // Método para obtener todos los estados
    // function obtenerEstados() {
    //     $sentencia = $this->cnn->prepare("SELECT * FROM estado");
    //     $sentencia->execute();
    //     $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);
    //     return $resultado;
    // }
    
    // Método para obtener todos los usuarios
    function obtenerUsuarios() {
        $sentencia = $this->cnn->prepare("SELECT * FROM usuario");
        $sentencia->execute();
        $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC); 
        return $resultado;
    }

    public function obtenerConteoPorEstado() {
        $sentencia = $this->cnn->prepare("
            SELECT 
                e.nombre_estado,
                COUNT(p.id_prueba) AS total_por_estado
            FROM prueba p
            LEFT JOIN estado e ON p.id_estado = e.id_estado
            GROUP BY e.nombre_estado
        ");
        
        $sentencia->execute();
        $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);
        return $resultado;
    }


    // function obtenerTodosLosResultados() {
    //     $sentencia = $this->cnn->prepare("
    //         SELECT 
    //             r.*, 
    //             p.*, 
    //             t.*, 
    //             e.*, 
    //             u.*, 
    //             rol.*, 
    //             COUNT(r.id_certificado) OVER() AS total_resultados
    //         FROM 
    //             resultado r
    //         LEFT JOIN prueba p ON r.id_prueba = p.id_prueba
    //         LEFT JOIN tecnologia t ON p.id_tecnologia = t.id_tecnologia
    //         LEFT JOIN estado e ON p.id_estado = e.id_estado
    //         LEFT JOIN usuario u ON r.id_usuario = u.id_usuario
    //         LEFT JOIN rol ON u.id_rol = rol.id_rol;
    //     ");

    //     $sentencia->execute();
    //     $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);
    //     return $resultado;

    // }

    



    // FLUJO USUARIO
    function userExistente($correo){
        $sentencia = $this->cnn->prepare("SELECT * FROM usuario WHERE correo = :correo");
        $sentencia->execute(array('correo' => $correo));
        $resultado = $sentencia->fetchAll();
        if(!empty($resultado)){
            return $resultado;
        }else{
            return null;
        }
    }

    // CLAVE ENCRIPTADA
    function insertarUser($nombre, $apellido, $correo, $contrasena, $telefono, $direccion, $estadoUsuario, $idRol){
        $sentencia = $this->cnn->prepare("INSERT INTO usuario (nombre, apellido, correo, contrasena, telefono, direccion, estadoUsuario, idRol) VALUES(:nombre, :apellido, :correo, md5(:contrasena), :telefono, :direccion, :estadoUsuario, :idRol)");
        $sentencia->execute(array('nombre' => $nombre, 'apellido' => $apellido, 'correo' => $correo, 'contrasena' => $contrasena, 'telefono' => $telefono, 'direccion' => $direccion, 'estadoUsuario' => $estadoUsuario, 'idRol' => $idRol));
        return $sentencia;
    }


    

    // function consultarContrasena($idUsuario){
    //     $sentencia = $this->cnn->prepare("SELECT contrasena FROM usuario WHERE id_usuario = :id_usuario");
    //     $sentencia->execute(array('id_usuario' => $idUsuario));
    //     $resultado = $sentencia->fetchAll();
    //     return $resultado[0]['contrasena'];
    // }

    // function cambiarContrasena($contrasena, $idUsuario){
    //     $sentencia = $this->cnn->prepare("UPDATE usuario SET contrasena = md5(:contrasena) WHERE id_usuario = :id_usuario");
    //     $resultado = $sentencia->execute(array('contrasena' => $contrasena, 'id_usuario' => $idUsuario));
    //     return $resultado;
    // }

    // function inactivarUsuario($idUsuario){
    //     $sentencia = $this->cnn->prepare("UPDATE usuario SET id_estado = 2 WHERE id_usuario = :id_usuario");
    //     $resultado = $sentencia->execute(array('id_usuario' => $idUsuario));
    //     return $resultado;
    // }

    // function activarUsuario($idUsuario){
    //     $sentencia = $this->cnn->prepare("UPDATE usuario SET id_estado = 1 WHERE id_usuario = :id_usuario");
    //     $resultado = $sentencia->execute(array('id_usuario' => $idUsuario));
    //     return $resultado;
    // }

}
