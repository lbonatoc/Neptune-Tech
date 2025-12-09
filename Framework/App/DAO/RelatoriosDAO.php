<?php

namespace App\DAO;

use App\DAO;
use App\Model\RelatoriosModel;

class RelatoriosDAO extends DAO{
    public function inserir($obj)
    {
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
    }

    public function excluir($obj)
    {
        throw new \Exception('Not implemented');
    }

    public function buscarPorId($obj)
    {
        throw new \Exception('Not implemented');
    }

    public function alterar($obj)
    {
        throw new \Exception('Not implemented');
    }

    public function listar()
    {
        throw new \Exception('Not implemented');
    }
}