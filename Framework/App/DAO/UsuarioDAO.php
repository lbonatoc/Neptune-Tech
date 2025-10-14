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
