<?php

    namespace App\Model;

    class UsuarioModel {

        private $userId;
        private $userName;
        private $email;
        private $cpf;
        private $senha;
        private $telefone;
        private $dataCriacao;
        private $moderacaoId;  // Foreign Key

        private $tipoModeracao;  // JOIN 

        public function __get($indice) {
            return $this->$indice;
        }

        public function __set($indice, $valor) {
            $this->$indice = $valor;
        }




    }