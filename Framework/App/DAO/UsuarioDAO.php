<?php

/*
     Esta classe trabalha com todas as inserções, exclusões e busca no Banco de dados,
     é elas que ira tratar diretamente com o banco de dados, sendo esta exclusiva da tabela usuarios.
    */

namespace App\DAO;

use App\DAO;
use App\Model\UsuarioModel;
use LDAP\Result;

class UsuarioDAO extends DAO
{

    public function inserir($obj)
    {
        try {
            $sql = "insert into Usuario (userName, email, cpf, senha, telefone) values (:name, :mail, :cpf, :password, :tel)";
            $stmt = $this->getConn()->prepare($sql);

            $name = $obj->__get('userName');
            $mail = $obj->__get('email');
            $cpf = $obj->__get('cpf');
            $password = $obj->__get('senha');
            $tel = $obj->__get('telefone');

            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':mail', $mail);
            $stmt->bindParam(':cpf', $cpf);
            $stmt->bindParam(':password', $password);
            $stmt->bindParam(':tel', $tel);

            $stmt->execute();

            header('Location: /');  // Aqui ele funciona

        } catch (\PDOException $ex) {
            header('Location: /errorInserção');
            die();
        }
    }

    // Não passamos o objeto em excluir, apenas o ID do objeto referente que queremos excluir
    public function excluir($id)
    {

        try {
            $sql = "DELETE FROM Usuario WHERE userId=:id";
            $stmt = $this->getConn()->prepare($sql);

            $stmt->bindParam(':id', $id);
            $stmt->execute();
        } catch (\PDOException $ex) {
            header('Location: /error502');
            die();
        }
    }

    public function alterar($obj)
    {
        try {
            $sql = "UPDATE Usuario
           SET 
           userId=:id,
           userName=:nome,
           email=:mail,
           cpf=:cpf,
           senha=:senha,
           telefone=:tel
           WHERE userId=:id";

            $stmt = $this->getConn()->prepare($sql);

            $userId = $obj->__get("userId");
            $userName = $obj->__get("userName");
            $email = $obj->__get("email");
            $cpf = $obj->__get("cpf");
            $senha = $obj->__get("senha");
            $tel = $obj->__get("telefone");

            $stmt->bindParam(':id', $userId);
            $stmt->bindParam(':nome', $userName);
            $stmt->bindParam(':mail', $email);
            $stmt->bindParam(':cpf', $cpf);
            $stmt->bindParam(':senha', $senha);
            $stmt->bindParam(':tel', $tel);

            $stmt->execute();
        } catch (\PDOException $ex) {
            header('Location: /error101');
            die();
        }
    }

    public function alterarModeracao($obj)
    {
        try {
            $sql = "UPDATE Usuario 
            SET 
            moderacaoId=:moderacaoId
            WHERE userId=:id";

            $stmt = $this->getConn()->prepare($sql);

            $stmt->bindParam(':id', $obj->__get("userId"));
            $stmt->bindParam(':moderacaoId', $obj->__get("moderacaoId"));
            

            $stmt->execute();
        } catch (\PDOException $ex) {
            header('Location: /error101');
            die();
        }
    }

    public function buscarPorId($id)
    {
        try {
            $sql = "SELECT u.*, m.tipo AS tipoModeracao FROM Usuario u
            JOIN Moderacao m ON m.id = u.moderacaoId
            WHERE userId=:id";
            $stmt = $this->getConn()->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $result = $stmt->fetch(\PDO::FETCH_ASSOC);
            if ($result > 0) {
                $user = new UsuarioModel();
                $user->__set('userId', $result['userId']);
                $user->__set('userName', $result['userName']);
                $user->__set('email', $result['email']);
                $user->__set('cpf', $result['cpf']);
                $user->__set('senha', $result['senha']);
                $user->__set('telefone', $result['telefone']);
                $user->__set('tipoModeracao', $result['tipoModeracao']);

                return $user;
            } else {
                return null;
            }
        } catch (\PDOException $ex) {
            header('Location: /error101');
            die();
        }
    }

    public function listar()
    {
        try {
            $listaUsuarios = array();
            $sql = "SELECT u.*,
            m.tipo AS tipoModeracao
            FROM Usuario u
            JOIN Moderacao m ON m.id = u.moderacaoId
            ORDER BY u.userId ASC";

            $stmt = $this->getConn()->prepare($sql);
            $stmt->execute();

            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            foreach ($resultado as $linha) {
                $user = new UsuarioModel();
                $user->__set('userId', $linha['userId']);
                $user->__set('userName', $linha['userName']);
                $user->__set('email', $linha['email']);
                $user->__set('cpf', $linha['cpf']);
                $user->__set('senha', $linha['senha']);
                $user->__set('telefone', $linha['telefone']);
                $user->__set('dataCriacao', $linha['dataCriacao']);
                $user->__set('moderacaoId', $linha['moderacaoId']);
                $user->__set('tipoModeracao', $linha['tipoModeracao']);

                array_push($listaUsuarios, $user);
            }

            return $listaUsuarios;
        } catch (\PDOException $ex) {
            header('Location: /error103');
            die();
        }
    }

    public function buscarPorEmail($email)
    {
        try {
            $sql = "SELECT u.*, 
            m.tipo AS tipoModeracao
            FROM usuario u
            JOIN Moderacao m ON m.id = u.moderacaoId
            where email = :email limit 1";
            $stmt = $this->getConn()->prepare($sql);

            $stmt->bindparam(':email', $email);

            $stmt->execute();
            $linha = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$linha) {
                return false;
            }

            $user = new UsuarioModel();
            $user->__set('userId', $linha['userId']);
            $user->__set('userName', $linha['userName']);
            $user->__set('email', $linha['email']);
            $user->__set('cpf', $linha['cpf']);
            $user->__set('senha', $linha['senha']);
            $user->__set('telefone', $linha['telefone']);
            $user->__set('dataCriacao', $linha['dataCriacao']);
            $user->__set('moderacaoId', $linha['moderacaoId']);
            $user->__set('tipoModeracao', $linha['tipoModeracao']);


            return $user;
        } catch (\PDOException $ex) {
            header('Location: /erroEmail');
            die();
        }
    }
}
