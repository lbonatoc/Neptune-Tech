<?php

namespace App\DAO;

use App\Model\StatusModel;
use App\DAO;
use FW\DB\Connection;

class StatusDAO extends DAO
{
    public function inserir($obj) {
        header("Location: /error401");
        die();
    }

    public function excluir($obj) {
        header("Location: /error401");
        die();
    }
    public function buscarPorTipo($tipo) {
        try {
            $sql = "SELECT * FROM `Status` WHERE tipo=:tipo";
            $stmt = $this->getConn()->prepare($sql);

            $stmt->bindparam(':tipo', $tipo);

            $stmt->execute();
            $resultado = $stmt->fetch(\PDO::FETCH_ASSOC);
            if ($resultado > 0) {
                $StatusModel = new StatusModel();
                $StatusModel->__set('id', $resultado['id']);
                $StatusModel->__set('tipo', $resultado['tipo']);
                return $StatusModel;
            }

            return false;
        } catch (\PDOException $ex) {
            header("Location: /error500");
            die();
        }
    }

    public function buscarPorId($id)
    {
        try {
            $sql = "SELECT * FROM `Status` WHERE id=:id";
            $stmt = $this->getConn()->prepare($sql);

            $stmt->bindparam(':id', $id);

            $stmt->execute();
            $resultado = $stmt->fetch(\PDO::FETCH_ASSOC);
            if ($resultado > 0) {
                $StatusModel = new StatusModel();
                $StatusModel->__set('id', $resultado['id']);
                $StatusModel->__set('tipo', $resultado['tipo']);
                return $StatusModel;
            }

            return false;
        } catch (\PDOException $ex) {
            header("Location: /error500");
            die();
        }
    }

    public function alterar($obj)
    {
         header("Location: /error401");
        die();
    }

    public function listar()
    {
        try {
            $listaStatus = array();
            $sql = "SELECT * FROM `Status`";
            $stmt = $this->getConn()->prepare($sql);

            $stmt->execute();

            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            foreach ($resultado as $linha) {
                $StatusModel = new StatusModel();

                $StatusModel->__set('id', $linha['id']);
                $StatusModel->__set('tipo', $linha['tipo']);

                array_push($listaStatus, $StatusModel);
            }

            return $listaStatus;
        } catch (\PDOException $ex) {

            header('Location: /error500');
            die();
        }
    }
}
