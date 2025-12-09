<?php 

    namespace App\Model;
    use App\Model\UsuarioModel;

    class DenunciasModel {

        private $denunciaId;
        private $dataDenuncia;
        private $tipo;
        private $descricao;
        private $longitude;
        private $latitude;
        private $anonimato;
        private $imagem;  // não sei se vai funcionar 
        
        // Foreign Key
        private $userId;
        private $idStatus;

        // Chaves não pertencentes a tabela: Join
        private $userName;
        private $status;

        public function __set($indice, $valor) {
            $this->$indice = $valor;
        }

        public function __get($indice) {
            return $this->$indice;
        }


    }