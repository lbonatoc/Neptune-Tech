<?php

namespace App\DAO;

use App\Model\ModeracaoModel;
use App\DAO;
use FW\DB\Connection;

class ModeracaoDAO extends DAO
{
    public function inserir($obj)
    {
        header('Location: /error401');
        die();
    }

    public function excluir($obj) {}

    public function buscarPorTipo($tipo)
    {
        try {
            $sql = "SELECT * FROM Moderacao WHERE tipo=:tipo";
            $stmt = $this->getConn()->prepare($sql);

            $stmt->bindparam(':tipo', $tipo);

            $stmt->execute();
            $resultado = $stmt->fetch(\PDO::FETCH_ASSOC);
            if ($resultado > 0) {
                $ModeracaoModel = new ModeracaoModel();
                $ModeracaoModel->__set('id', $resultado['id']);
                $ModeracaoModel->__set('tipo', $resultado['tipo']);
                return $ModeracaoModel;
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
            $sql = "SELECT * FROM Moderacao WHERE id=:id";
            $stmt = $this->getConn()->prepare($sql);

            $stmt->bindparam(':id', $id);

            $stmt->execute();
            $resultado = $stmt->fetch(\PDO::FETCH_ASSOC);
            if ($resultado > 0) {
                $ModeracaoModel = new ModeracaoModel();
                $ModeracaoModel->__set('id', $resultado['id']);
                $ModeracaoModel->__set('tipo', $resultado['tipo']);
                return $ModeracaoModel;
            }

            return false;
        } catch (\PDOException $ex) {
            header("Location: /error500");
            die();
        }
    }

    public function alterar($obj)
    {
        header('Location: /error401');
        die();
    }

    public function listar()
    {
        try {
            $listaModeracao = array();
            $sql = "SELECT * FROM Moderacao";
            $stmt = $this->getConn()->prepare($sql);

            $stmt->execute();

            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            foreach ($resultado as $linha) {
                $ModeracaoModel = new ModeracaoModel();

                $ModeracaoModel->__set('id', $linha['id']);
                $ModeracaoModel->__set('tipo', $linha['tipo']);

                array_push($listaModeracao, $ModeracaoModel);
            }

            return $listaModeracao;
        } catch (\PDOException $ex) {

            header('Location: /error500');
            die();
        }
    }
}
