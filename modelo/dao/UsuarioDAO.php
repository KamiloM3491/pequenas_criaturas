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
    // Obtener el total de usuarios registrados
    function obtenerTotalUsuarios() {
        $sentencia = $this->cnn->prepare("SELECT COUNT(*) AS total FROM usuario");
        $sentencia->execute();
        $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);
        return $resultado['total'];
    }

    // Obtener el total de usuarios por un rol específico
    function obtenerTotalPorRol($idRol) {
        $sentencia = $this->cnn->prepare("
            SELECT COUNT(*) AS total 
            FROM usuario 
            WHERE idRol = :idRol
        ");
        $sentencia->execute(array('idRol' => $idRol));
        $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);
        return $resultado['total'];
    }

    function contarUsuariosPorRol($idRol) {
        $sentencia = $this->cnn->prepare("
            SELECT COUNT(*) as total 
            FROM usuario 
            WHERE idRol = :idRol
        ");
        $sentencia->bindParam(':idRol', $idRol, PDO::PARAM_INT);
        $sentencia->execute();
        $resultado = $sentencia->fetch(PDO::FETCH_OBJ);
        return $resultado->total;
    }
    
    // Obtener los datos de usuarios y su rol para un id_rol específico
    function obtenerUsuariosPorRol($idRol) {
        $sentencia = $this->cnn->prepare("
            SELECT 
                u.*, 
                r.nombreRol 
            FROM 
                usuario u
            LEFT JOIN 
                rol r ON u.idRol = r.idRol
            WHERE 
                u.idRol = :idRol
        ");
        $sentencia->execute(array('idRol' => $idRol));
        $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);
        return $resultado;
    }

    // Obtener todos los datos de la tabla usuarios junto con su rol
    function obtenerUsuariosConRoles() {
        $sentencia = $this->cnn->prepare("
            SELECT 
                u.*, 
                r.nombreRol 
            FROM 
                usuario u
            LEFT JOIN 
                rol r ON u.idRol = r.idRol
        ");
        $sentencia->execute();
        $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);
        return $resultado;
    }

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
