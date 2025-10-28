<?php

namespace App\DAO;

use App\DAO;
use App\Model\DenunciasModel;

class DenunciasDAO extends DAO
{
     private $DENUNCIAID;
        private $DENUNCIADATA;
        private $DENUNCIATIPO;
        private $DENUNCIALAT;
        private $DENUNCIALON;
        private $DENUNCIADESCRICAO;
        private $DENUNCIAANONIMATO;
        private $DENUNCIASTATUS;

    public function inserir($obj)
    {
        try {
            $sql = "insert into Usuario ( DENUNCIADATA, DENUNCIATIPO, DENUNCIALAT, DENUNCIALON, DENUNCIADESCRICAO, DENUNCIAANONIMATO, DENUNCIASTATUS) values (:data, :tipo, :lat, :lon, :descr, :anonimo, :status)";
            $stmt = $this->getConn()->prepare($sql);


            $data = $obj->__get('DENUNCIADATA');
            $tipo = $obj->__get('DENUNCIATIPO');
            $lat = $obj->__get('DENUNCIALAT');
            $lon = $obj->__get('DENUNCIALON');
            $descr = $obj->__get('DENUNCIADESCRICAO');
            $anonimo = $obj->__get('DENUNCIAANONIMATO');
            $status = $obj->__get('DENUNCIASTATUS');

            

            $stmt->bindParam(':data', $data);
            $stmt->bindParam(':tipo', $tipo);
            $stmt->bindParam(':lat', $lat);
            $stmt->bindParam(':lon', $lon);
            $stmt->bindParam(':descr', $descr);
            $stmt->bindParam(':anonimo', $anonimo);
            $stmt->bindParam(':status', $status);

            $stmt->execute();

            header('Location: /denuncias_user');  // Aqui ele funciona

        } catch (\PDOException $ex) {
            header('Location: /error100');
            die();
        }
    }

    public function excluir($obj) {}

    public function alterar($obj) {}

    public function buscarPorId($obj) {}

    public function listar() {}
}
