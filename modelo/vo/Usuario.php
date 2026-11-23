<?php

namespace modelo\vo;

class Usuario {
    private $idUsuario;
    private $nombre;
    private $apellido;
    private $correo;
    private $contrasena;
    private $telefono;
    private $direccion;
    private $estadoUsuario;
    private $idRol;

    // Getters y Setters
    public function getIdUsuario() {
        return $this->idUsuario;
    }

    public function setIdUsuario($idUsuario) {
        $this->idUsuario = $idUsuario;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    public function getApellido() {
        return $this->apellido;
    }

    public function setApellido($apellido) {
        $this->apellido = $apellido;
    }

    public function getCorreo() {
        return $this->correo;
    }

    public function setCorreo($correo) {
        $this->correo = $correo;
    }

    public function getContrasena() {
        return $this->contrasena;
    }

    public function setContrasena($contrasena) {
        $this->contrasena = $contrasena;
    }

    public function getTelefono() {
        return $this->telefono;
    }

    public function setTelefono($telefono) {
        $this->telefono = $telefono;
    }

    public function getDireccion() {
        return $this->direccion;
    }

    public function setDireccion($direccion) {
        $this->direccion = $direccion;
    }

    public function getEstadoUsuario() {
        return $this->estadoUsuario;
    }

    public function setEstadoUsuario($estadoUsuario) {
        $this->estadoUsuario = $estadoUsuario;
    }

    public function getIdRol() {
        return $this->idRol;
    }

    public function setIdRol($idRol) {
        $this->idRol = $idRol;
    }

    public function getCampos() {
        $lista = get_object_vars($this);
    // unset($lista['listaEstilos'], $lista['listaEstilos']);
        return $lista;
    }

    public function convertir(array $info) {
        $atributos = get_object_vars($this);
        $lista = array_keys($atributos);
        foreach ($lista as $campo) {
            if (isset($info[$campo])) {
                $this->$campo = $info[$campo];
            }
        }
    }
}

