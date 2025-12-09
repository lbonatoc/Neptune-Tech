<?php

namespace App\Model;

class StatusModel {

    private $id;
    private $tipo;

    public function __get($indice)
    {
        return $this->$indice;
    }
    public function __set($indice, $valor)
    {
        $this->$indice = $valor;
    }
}