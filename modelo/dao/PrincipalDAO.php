<?php

namespace modelo\dao;

use PDO;

class PrincipalDAO {

    protected $cnn;
    protected $tabla;

    public function __construct(&$cnn, $tabla) {
        $this->cnn = $cnn;
        $this->tabla = 'recursos_principal';
    }
    
}