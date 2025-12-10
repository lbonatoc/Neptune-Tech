<?php

    namespace App\Model;

    class RelatoriosModel {

        private $relatorioId;
        private $denunciaId;  // foreign Key
        private $statusRelatorioId;  // foreign Key
        private $usuarioId;  // foreign Key
        private $resumo;
        private $observacoes;
        private $arquivos;
        private $dataCriacaoRelatorio;

        private $usuarioNome;
        private $tipoStatus;
        private $tipoDenuncia;

        // Atributos vindo da Denuncia DAO, para os relatórios gerais
        private $mes;
        private $statusId; 
        private $total;

        public function __get($indice) {
            return $this->$indice;
        }

        public function __set($indice, $valor) {
            $this->$indice = $valor;
        }   

    }