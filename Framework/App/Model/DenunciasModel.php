<?php 

    namespace App\Model;
    use App\Model\UsuarioModel;

    class DenunciasModel {

        private $DENUNCIAID;
        private $DENUNCIADATA;
        private $DENUNCIATIPO;
        private $DENUNCIALAT;
        private $DENUNCIALON;
        private $DENUNCIADESCRICAO;
        private $DENUNCIAANONIMATO;
        private $DENUNCIASTATUS;

        // Foreign Key
        private $USERID;  // Provavelmente via listar do Usuario ? Ou metodo get() ? ex: UsuarioModel->__get('USERID');

        public function __set($indice, $valor) {
            $this->$indice = $valor;
        }

        public function __get($indice) {
            return $this->$indice;
        }


    }