<?php

/*
     Esta classe trabalha com todas as inserções, exclusões e busca no Banco de dados,
     é elas que ira tratar diretamente com o banco de dados, sendo esta exclusiva da tabela usuarios.
    */

namespace App\DAO;

use App\DAO;
use App\Model\UsuarioModel;

class UsuarioDAO extends DAO
{

    public function inserir($obj)
    {
        try {
            $sql = "insert into Usuario (USERNAME, USERMAIL, USERCPF, USERPASSWORD, USERTEL) values (:name, :mail, :cpf, :password, :tel)";
            $stmt = $this->getConn()->prepare($sql);

            $name = $obj->__get('USERNAME');
            $mail = $obj->__get('USERMAIL');
            $cpf = $obj->__get('USERCPF');
            $password = $obj->__get('USERPASSWORD');
            $tel = $obj->__get('USERTEL');

            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':mail', $mail);
            $stmt->bindParam(':cpf', $cpf);
            $stmt->bindParam(':password', $password);
            $stmt->bindParam(':tel', $tel);

            $stmt->execute();

            header('Location: /');  // Aqui ele funciona

        } catch (\PDOException $ex) {
            header('Location: /error100');
            die();
        }
    }

    // Não passamos o objeto em excluir, apenas o ID do objeto referente que queremos excluir
    public function excluir($id) {

        try {
            $sql = "DELETE FROM Usuario WHERE USERID=:id";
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
            $sql = "UPDATE USUARIO 
           SET 
           USERID=:id,
           USERNAME=:name,
           USERMAIL=:mail,
           USERCPF=:cpf,
           USERPASSWORD=:pswr,
           USERTEL=:tel
           WHERE USERID=:id";

            $stmt = $this->getConn()->prepare($sql);

            $stmt->bindParam(':id', $obj->__get("USERID"));
            $stmt->bindParam(':name', $obj->__get("USERNAME"));
            $stmt->bindParam(':mail', $obj->__get("USERMAIL"));
            $stmt->bindParam(':cpf', $obj->__get("USERCPF"));
            $stmt->bindParam(':pswr', $obj->__get("USERPASSWORD"));
            $stmt->bindParam(':tel', $obj->__get("USERTEL"));
            
            $stmt->execute();

        } catch (\PDOException $ex) {
            header('Location: /error101');
            die();
        }
    }

    public function buscarPorId($id)
    {
        try {
            $sql = "SELECT * FROM USUARIO WHERE USERID=:id";
            $stmt = $this->getConn()->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $result = $stmt->fetch(\PDO::FETCH_ASSOC);
            if ($result > 0) {
                $user = new UsuarioModel();
                $user->__set('USERID', $result['USERID']);
                $user->__set('USERNAME', $result['USERNAME']);
                $user->__set('USERMAIL', $result['USERMAIL']);
                $user->__set('USERCPF', $result['USERCPF']);
                $user->__set('USERPASSWORD', $result['USERPASSWORD']);
                $user->__set('USERTEL', $result['USERTEL']);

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
            $sql = "SELECT * FROM USUARIO ORDER BY USERID ASC";

            $stmt = $this->getConn()->prepare($sql);
            $stmt->execute();

            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            foreach ($resultado as $linha) {
                $user = new UsuarioModel();
                $user->__set('USERID', $linha['USERID']);
                $user->__set('USERNAME', $linha['USERNAME']);
                $user->__set('USERMAIL', $linha['USERMAIL']);
                $user->__set('USERCPF', $linha['USERCPF']);
                $user->__set('USERPASSWORD', $linha['USERPASSWORD']);
                $user->__set('USERTEL', $linha['USERTEL']);

                array_push($listaUsuarios, $user);
            }

            return $listaUsuarios;
        } catch (\PDOException $ex) {
            header('Location: /error103');
            die();
        }
    }
}
