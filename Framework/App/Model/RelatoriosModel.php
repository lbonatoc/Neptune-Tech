<?php

    namespace App\Model;

    class RelatoriosModel {

        private $relatorioId;
        private $denunciaId;
        private $statusRelatorioId;
        private $usuarioId;
        private $resumo;
        private $observacoes;
        private $arquivos;
        private $dataCriacaoRelatorio;

        public function __get($indice) {
            return $this->$indice;
        }

        public function __set($indice, $valor) {
            $this->indice = $valor;
        }   

    }