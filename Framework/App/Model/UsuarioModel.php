<?php

    namespace App\Model;

    class UsuarioModel {

        private $USERID;
        private $USERNAME;
        private $USERMAIL;
        private $USERCPF;
        private $USERPASSWORD;
        private $USERTEL;

        public function __get($indice) {
            return $this->$indice;
        }

        public function __set($indice, $valor) {
            $this->$indice = $valor;
        }




    }