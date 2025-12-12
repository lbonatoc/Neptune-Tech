<?php

namespace App\DAO;

use App\DAO;
use App\Model\DenunciasModel;
use App\Model\RelatoriosModel;

class DenunciasDAO extends DAO
{
    private $denunciaID;
    private $tipo;
    private $descricao;
    private $longitude;
    private $latitude;
    private $anonimato;
    private $imagem;  // não sei se vai funcionar 
    private $dataDenuncia;

    // Foreign Key
    private $userId;


    public function inserir($obj)
    {
        try {

            $sql = "insert into Denuncias ( userId, tipo, descricao, longitude, latitude, anonimato, imagem) values (:userId, :tipo, :descr, :lon , :lat, :anonimo, :img)";
            $stmt = $this->getConn()->prepare($sql);

            $tipo = $obj->__get("tipo");
            $descr = $obj->__get("descricao");
            $lon = $obj->__get("longitude");
            $lat = $obj->__get("latitude");
            $anonimo = $obj->__get("anonimato");
            $img = $obj->__get("imagem");
            $userId = $obj->__get("userId");


            $stmt->bindParam(':userId', $userId);
            $stmt->bindParam(':tipo', $tipo);
            $stmt->bindParam(':descr', $descr);
            $stmt->bindParam(':lat', $lat);
            $stmt->bindParam(':lon', $lon);
            $stmt->bindParam(':anonimo', $anonimo);
            $stmt->bindParam(':img', $img);


            $stmt->execute();

            header('Location: /denuncias_user');
        } catch (\PDOException $ex) {
            header('Location: /error100');
            die();
        }
    }

    public function excluir($id)
    {
        try {
            $sql = "DELETE FROM Denuncias WHERE denunciaId=:id";
            $stmt = $this->getConn()->prepare($sql);

            $stmt->bindparam(':id', $id);
            $stmt->execute();
        } catch (\PDOException $ex) {
            header("Location: /erroExcluir");
        }
    }

    public function alterar($obj)
    {
        try {
            $sql = "UPDATE Denuncias set tipo=:tipo, latitude=:lat, longitude=:lng, descricao=:descr, imagem=:img where denunciaId=:id";
            $stmt = $this->getConn()->prepare($sql);

            $id = $obj->__get('denunciaId');
            $tipo = $obj->__get('tipo');
            $lat = $obj->__get('latitude');
            $lng = $obj->__get('longitude');
            $descr = $obj->__get('descricao');
            $img = $obj->__get('imagem');

            $stmt->bindparam(':id', $id);
            $stmt->bindparam(':tipo', $tipo);
            $stmt->bindparam(':lat', $lat);
            $stmt->bindparam(':lng', $lng);
            $stmt->bindparam(':descr', $descr);
            $stmt->bindparam(':img', $img);

            $stmt->execute();
        } catch (\PDOException $ex) {
            header("Location: /erroAlterar");
            var_dump($ex);
            die();
        }
    }
    public function alterarStatus($obj)
    {
        try {
            $sql = "UPDATE Denuncias set idStatus=:sts where denunciaId=:id";
            $stmt = $this->getConn()->prepare($sql);

            
            $id = $obj->__get('denunciaId');
            $sts = $obj->__get('idStatus');

            $stmt->bindparam(':sts', $sts);
            $stmt->bindparam(':id', $id);

            $stmt->execute();
        } catch (\PDOException $ex) {
            var_dump($ex);
            die();
            header("Location: /erroAlterar");
            
        }
    }

    public function contarDenunciasPorMes()
    {
        try {
            $sql = "SELECT MONTH(d.dataDenuncia) AS mes,
            s.tipo AS tipoStatus,
            COUNT(*) AS total
            FROM Denuncias d
            JOIN `Status` s ON s.id = d.idStatus
            GROUP BY MONTH(d.dataDenuncia), s.tipo
            ORDER BY mes;
            ";

            $stmt = $this->getConn()->prepare($sql);
            $stmt->execute();
            
            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $lista = array();

            foreach ($resultado as $linha) {
                $relatorio = new RelatoriosModel();

                $relatorio->__set('mes', $linha['mes']);
                $relatorio->__set('tipoStatus', $linha['tipoStatus']);
                $relatorio->__set('total', $linha['total']);

                array_push($lista, $relatorio);
            }

            return $lista;
        } catch (\PDOException $ex) {
            header("Location: /erroAoContarDenuncias");
            die();
        }
    }

    public function buscarPorId($id)
    {
        try {

            $sql = "SELECT 
            d.denunciaId,
            d.userId,
            d.tipo AS tipoCrime,
            d.descricao,
            d.longitude,
            d.latitude,
            d.anonimato,
            d.imagem,
            d.idStatus,
            d.dataDenuncia,
            u.userName,
            s.tipo AS tipoStatus
            FROM Denuncias d 
            JOIN Usuario u ON u.userId = d.userId 
            JOIN `Status` s ON s.id = d.idStatus WHERE denunciaId=:id";

            $stmt = $this->getConn()->prepare($sql);

            $stmt->bindparam(':id', $id);

            $stmt->execute();

            $resultado = $stmt->fetch(\PDO::FETCH_ASSOC);

            if ($resultado > 0) {
                $Denuncia = new DenunciasModel();
                $Denuncia->__set("denunciaId", $resultado['denunciaId']);
                $Denuncia->__set("userId", $resultado['userId']);
                $Denuncia->__set("tipo", $resultado['tipoCrime']);
                $Denuncia->__set("descricao", $resultado['descricao']);
                $Denuncia->__set("longitude", $resultado['longitude']);
                $Denuncia->__set("latitude", $resultado['latitude']);
                $Denuncia->__set("anonimato", $resultado['anonimato']);
                $Denuncia->__set("imagem", $resultado['imagem']);
                $Denuncia->__set("idStatus", $resultado['idStatus']);
                $Denuncia->__set("dataDenuncia", $resultado['dataDenuncia']);
                $Denuncia->__set("userId", $resultado['userId']);
                $Denuncia->__set("status", $resultado['tipoStatus']);

                return $Denuncia;
            }

            return null;
        } catch (\PDOException $ex) {
            header('Location: /erroBuscarId');
            die();
        }
    }

    public function listar()
    {
        try {
            $sql = "SELECT 
            d.denunciaId,
            d.userId,
            d.tipo AS tipoCrime,
            d.descricao,
            d.longitude,
            d.latitude,
            d.anonimato,
            d.imagem,
            d.idStatus,
            d.dataDenuncia,
            u.userName,
            s.tipo AS tipoStatus
            FROM Denuncias d 
            JOIN Usuario u on u.userId = d.userId 
            JOIN `Status` s ON s.id = d.idStatus";
            $stmt = $this->getConn()->prepare($sql);

            $listaDenuncias = array();

            $stmt->execute();

            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            foreach ($resultado as $linha) {
                $denuncia = new DenunciasModel();
                $denuncia->__set("denunciaId", $linha['denunciaId']);
                $denuncia->__set("userId", $linha['userId']);
                $denuncia->__set("tipo", $linha['tipoCrime']);
                $denuncia->__set("descricao", $linha['descricao']);
                $denuncia->__set("longitude", $linha['longitude']);
                $denuncia->__set("latitude", $linha['latitude']);
                $denuncia->__set("anonimato", $linha['anonimato']);
                $denuncia->__set("imagem", $linha['imagem']);
                $denuncia->__set("idStatus", $linha['idStatus']);
                $denuncia->__set("dataDenuncia", $linha['dataDenuncia']);
                $denuncia->__set("userName", $linha['userName']);
                $denuncia->__set("status", $linha['tipoStatus']);
                array_push($listaDenuncias, $denuncia);
            }

            return $listaDenuncias;
        } catch (\PDOException $ex) {
            header('Location: /erroListarDenuncias');
            die();
        }
    }

    public function listarPorUsuario($id)
    {
        try {
            $sql = "SELECT 
            d.denunciaId,
            d.userId,
            d.tipo AS tipoCrime,
            d.descricao,
            d.longitude,
            d.latitude,
            d.anonimato,
            d.imagem,
            d.idStatus,
            d.dataDenuncia,
            u.userName,
            s.tipo AS tipoStatus
            FROM Denuncias d 
            JOIN Usuario u on u.userId = d.userId 
            JOIN `Status` s ON s.id = d.idStatus
            WHERE d.userId=:id";

            $stmt = $this->getConn()->prepare($sql);

            $listaDenuncias = array();

            $stmt->bindparam(':id', $id);
            $stmt->execute();

            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            foreach ($resultado as $linha) {
                $denuncia = new DenunciasModel();
                $denuncia->__set("denunciaId", $linha['denunciaId']);
                $denuncia->__set("userId", $linha['userId']);
                $denuncia->__set("tipo", $linha['tipoCrime']);
                $denuncia->__set("descricao", $linha['descricao']);
                $denuncia->__set("longitude", $linha['longitude']);
                $denuncia->__set("latitude", $linha['latitude']);
                $denuncia->__set("anonimato", $linha['anonimato']);
                $denuncia->__set("imagem", $linha['imagem']);
                $denuncia->__set("idStatus", $linha['idStatus']);
                $denuncia->__set("dataDenuncia", $linha['dataDenuncia']);
                $denuncia->__set("userName", $linha['userName']);
                $denuncia->__set("status", $linha['tipoStatus']);
                array_push($listaDenuncias, $denuncia);
            }

            return $listaDenuncias;
        } catch (\PDOException $ex) {
            header('Location: /erroListarDenuncias');
            die();
        }
    }
}
