<?php 

    namespace App\Model;
    use App\Model\UsuarioModel;

    class DenunciasModel {

        private $denunciaID;
        private $dataDenuncia;
        private $tipo;
        private $descricao;
        private $longitude;
        private $latitude;
        private $anonimato;
        private $imagem;  // não sei se vai funcionar 
        
        // Foreign Key
        private $userId;


        public function __set($indice, $valor) {
            $this->$indice = $valor;
        }

        public function __get($indice) {
            return $this->$indice;
        }


    }