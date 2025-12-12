<?php

namespace App\DAO;

use App\DAO;
use App\Model\RelatoriosModel;

class RelatoriosDAO extends DAO
{
    public function inserir($obj)
    {
        try {
            $sql = "INSERT INTO Relatorios (
                denunciaId, 
                statusRelatorioId,
                usuarioId,
                resumo,
                observacoes,
                arquivos
            )
            values (
                :denunciaId,
                :statusRelatorioId,
                :usuarioId,
                :resumo,
                :observacoes,
                :arquivos
            )";

            $stmt = $this->getConn()->prepare($sql);

            $denId = $obj->__get("denunciaId");
            $statusRelId = $obj->__get("statusRelatorioId");
            $usuarioId = $obj->__get("usuarioId");
            $resumo = $obj->__get("resumo");
            $observacoes = $obj->__get("observacoes");
            $arquivos = $obj->__get("arquivos");

            $stmt->bindparam("denunciaId", $denId);
            $stmt->bindparam("statusRelatorioId", $statusRelId);
            $stmt->bindparam("usuarioId", $usuarioId);
            $stmt->bindparam("resumo", $resumo);
            $stmt->bindparam("observacoes", $observacoes);
            $stmt->bindparam("arquivos", $arquivos);

            $stmt->execute();
            header('Location: /listagem_relatorios');
        } catch (\PDOException $ex) {

            header("Location: /error500");
            die();
        }
    }

    public function excluir($id)
    {
        try {
            $sql = "DELETE FROM Relatorios WHERE relatorioId=:id";
            $stmt = $this->getConn()->prepare($sql);

            $stmt->bindparam(':id', $id);

            $stmt->execute();
        } catch (\PDOException $ex) {
            header('Location: /error500');
            die();
        }
    }

    public function buscarPorId($id)
    {
        try {
            $sql = "SELECT r.*,
            u.userName AS usuarioNome,
            s.tipo AS tipoStatus,
            d.tipo AS tipoDenuncia
            FROM Relatorios r 
            JOIN Usuario u ON u.userId = r.usuarioId
            JOIN `Status` s ON s.id = r.statusRelatorioId 
            JOIN Denuncias d ON d.denunciaId = r.denunciaId
            WHERE r.relatorioId=:id";
            $stmt = $this->getConn()->prepare($sql);

            $stmt->bindparam(':id', $id);
            $stmt->execute();

            $resultado = $stmt->fetch(\PDO::FETCH_ASSOC);
            if ($resultado > 0) {
                $RelatorioModel = new RelatoriosModel();
                $RelatorioModel->__set('relatorioId', $resultado['relatorioId']);
                $RelatorioModel->__set('denunciaId', $resultado['denunciaId']);
                $RelatorioModel->__set('statusRelatorioId', $resultado['statusRelatorioId']);
                $RelatorioModel->__set('usuarioId', $resultado['usuarioId']);
                $RelatorioModel->__set('resumo', $resultado['resumo']);
                $RelatorioModel->__set('observacoes', $resultado['observacoes']);
                $RelatorioModel->__set('arquivos', $resultado['arquivos']);
                $RelatorioModel->__set('dataCriacaoRelatorio', $resultado['dataCriacaoRelatorio']);
                $RelatorioModel->__set('usuarioNome', $resultado['usuarioNome']);
                $RelatorioModel->__set('tipoStatus', $resultado['tipoStatus']);
                $RelatorioModel->__set('tipoDenuncia', $resultado['tipoDenuncia']);
                return $RelatorioModel;
            }

            return false;
        } catch (\PDOException $ex) {
            header('Location: /error500');
            die();
        }
    }
    public function buscarPorUsuarioId($id)
    {
        try {
            $listaRelatorios = array();
            $sql = "SELECT r.*,
            u.userName AS usuarioNome,
            s.tipo AS tipoStatus,
            d.tipo AS tipoDenuncia
            FROM Relatorios r 
            JOIN Usuario u ON u.userId = r.usuarioId
            JOIN `Status` s ON s.id = r.statusRelatorioId 
            JOIN Denuncias d ON d.denunciaId = r.denunciaId
            WHERE r.usuarioId=:id";
            $stmt = $this->getConn()->prepare($sql);

            $stmt->bindparam(':id', $id);
            $stmt->execute();

            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            foreach ($resultado as $linha) {
                $RelatorioModel = new RelatoriosModel();
                $RelatorioModel->__set('relatorioId', $linha['relatorioId']);
                $RelatorioModel->__set('denunciaId', $linha['denunciaId']);
                $RelatorioModel->__set('statusRelatorioId', $linha['statusRelatorioId']);
                $RelatorioModel->__set('usuarioId', $linha['usuarioId']);
                $RelatorioModel->__set('resumo', $linha['resumo']);
                $RelatorioModel->__set('observacoes', $linha['observacoes']);
                $RelatorioModel->__set('arquivos', $linha['arquivos']);
                $RelatorioModel->__set('dataCriacaoRelatorio', $linha['dataCriacaoRelatorio']);
                $RelatorioModel->__set('usuarioNome', $linha['usuarioNome']);
                $RelatorioModel->__set('tipoStatus', $linha['tipoStatus']);
                $RelatorioModel->__set('tipoDenuncia', $linha['tipoDenuncia']);
                array_push($listaRelatorios, $RelatorioModel);
            }

            return $listaRelatorios;
        } catch (\PDOException $ex) {
            header('Location: /error500');
            die();
        }
    }
    public function buscarPorDenunciaId($id)
    {
        try {
            $sql = "SELECT r.*,
            u.userName AS usuarioNome,
            s.tipo AS tipoStatus,
            d.tipo AS tipoDenuncia
            FROM Relatorios r 
            JOIN Usuario u ON u.userId = r.usuarioId
            JOIN `Status` s ON s.id = r.statusRelatorioId 
            JOIN Denuncias d ON d.denunciaId = r.denunciaId
            WHERE r.denunciaId=:id";
            $stmt = $this->getConn()->prepare($sql);

            $stmt->bindparam(':id', $id);
            $stmt->execute();

            $resultado = $stmt->fetch(\PDO::FETCH_ASSOC);
            if (!$resultado) {
                return false;
            }
            $RelatorioModel = new RelatoriosModel();
            $RelatorioModel->__set('relatorioId', $resultado['relatorioId']);
            $RelatorioModel->__set('denunciaId', $resultado['denunciaId']);
            $RelatorioModel->__set('statusRelatorioId', $resultado['statusRelatorioId']);
            $RelatorioModel->__set('usuarioId', $resultado['usuarioId']);
            $RelatorioModel->__set('resumo', $resultado['resumo']);
            $RelatorioModel->__set('observacoes', $resultado['observacoes']);
            $RelatorioModel->__set('arquivos', $resultado['arquivos']);
            $RelatorioModel->__set('dataCriacaoRelatorio', $resultado['dataCriacaoRelatorio']);
            $RelatorioModel->__set('usuarioNome', $resultado['usuarioNome']);
            $RelatorioModel->__set('tipoStatus', $resultado['tipoStatus']);
            $RelatorioModel->__set('tipoDenuncia', $resultado['tipoDenuncia']);

            return $RelatorioModel;
            
        } catch (\PDOException $ex) {
            header('Location: /error500');
            die();
        }
    }

    public function alterar($obj)
    {
        try {
            $sql = "UPDATE Relatorios SET denunciaId=:denunciaId,
                statusRelatorioId=:statusRelatorioId,
                usuarioId=:usuarioId,
                resumo=:resumo,
                observacoes=:observacoes,
                arquivos=:arquivos
            WHERE relatorioId=:id";

            $stmt = $this->getConn()->prepare($sql);

            $relatorioId =  $obj->__get('relatorioId');
            $denunciaId = $obj->__get('denunciaId');
            $statusRelId =  $obj->__get('statusRelatorioId');
            $usuarioId = $obj->__get('usuarioId');
            $resumo =   $obj->__get('resumo');
            $observacoes =   $obj->__get('observacoes');
            $arquivos = $obj->__get('arquivos');

            $stmt->bindparam(':id', $relatorioId);
            $stmt->bindparam(':denunciaId', $denunciaId);
            $stmt->bindparam(':statusRelatorioId', $statusRelId);
            $stmt->bindparam(':usuarioId', $usuarioId);
            $stmt->bindparam(':resumo', $resumo);
            $stmt->bindparam(':observacoes', $observacoes);
            $stmt->bindparam(':arquivos', $arquivos);

            $stmt->execute();
            header("Location: /relatorios_user");
        } catch (\PDOException $ex) {
            var_dump($ex);
            die();
            header("Location: /error500");
            die();
        }
    }

    public function listar()
    {
        try {
            $listaRelatorios = array();
            $sql = "SELECT r.*, 
            u.userName AS usuarioNome, 
            s.tipo AS tipoStatus 
            d.tipo AS tipoDenuncia
            FROM Relatorios r 
            JOIN Usuario u ON u.userId = r.usuarioId
            JOIN `Status` s ON s.id = r.statusRelatorioId
            JOIN Denuncias d ON d.denunciaId = r.dencunciaId
            ";
            $stmt = $this->getConn()->prepare($sql);


            $stmt->execute();

            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            foreach ($resultado as $linha) {
                $RelatorioModel = new RelatoriosModel();
                $RelatorioModel->__set('relatorioId', $linha['relatorioId']);
                $RelatorioModel->__set('denunciaId', $linha['denunciaId']);
                $RelatorioModel->__set('statusRelatorioId', $linha['statusRelatorioId']);
                $RelatorioModel->__set('usuarioId', $linha['usuarioId']);
                $RelatorioModel->__set('resumo', $linha['resumo']);
                $RelatorioModel->__set('observacoes', $linha['observacoes']);
                $RelatorioModel->__set('arquivos', $linha['arquivos']);
                $RelatorioModel->__set('dataCriacaoRelatorio', $linha['dataCriacaoRelatorio']);
                $RelatorioModel->__set('usuarioNome', $linha['usuarioNome']);
                $RelatorioModel->__set('tipoStatus', $linha['tipoStatus']);
                $RelatorioModel->__set('tipoDenuncia', $linha['tipoDenuncia']);
                array_push($listaRelatorios, $RelatorioModel);
            }

            return $listaRelatorios;
        } catch (\PDOException $ex) {
            header('Location: /error500');
            die();
        }
    }
    public function listarPorFinalizadas()
    {
        try {
            $listaRelatorios = array();
            $sql = "SELECT r.*,
            d.tipo AS tipoDenuncia ,
            u.userName AS usuarioNome,
            s.tipo AS tipoStatus
            FROM Relatorios r 
            JOIN Usuario u ON u.userId = r.usuarioId
            JOIN `Status` s ON s.id = r.statusRelatorioId 
            JOIN Denuncias d ON d.denunciaId = r.denunciaId
            WHERE s.tipo=:finalizada";
            $stmt = $this->getConn()->prepare($sql);

            $finalizada = 'Finalizada';
            $stmt->bindparam(':finalizada', $finalizada);
            $stmt->execute();

            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            foreach ($resultado as $linha) {
                $RelatorioModel = new RelatoriosModel();
                $RelatorioModel->__set('relatorioId', $linha['relatorioId']);
                $RelatorioModel->__set('denunciaId', $linha['denunciaId']);
                $RelatorioModel->__set('statusRelatorioId', $linha['statusRelatorioId']);
                $RelatorioModel->__set('usuarioId', $linha['usuarioId']);
                $RelatorioModel->__set('resumo', $linha['resumo']);
                $RelatorioModel->__set('observacoes', $linha['observacoes']);
                $RelatorioModel->__set('arquivos', $linha['arquivos']);
                $RelatorioModel->__set('dataCriacaoRelatorio', $linha['dataCriacaoRelatorio']);
                $RelatorioModel->__set('usuarioNome', $linha['usuarioNome']);
                $RelatorioModel->__set('tipoStatus', $linha['tipoStatus']);
                $RelatorioModel->__set('tipoDenuncia', $linha['tipoDenuncia']);
                array_push($listaRelatorios, $RelatorioModel);
            }

            return $listaRelatorios;
        } catch (\PDOException $ex) {
            header('Location: /error500');
            die();
        }
    }
}
