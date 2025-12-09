<?php

namespace App\Controller;

use FW\Controller\Action;
use App\Model\UsuarioModel;
use App\DAO\UsuarioDAO;
use App\Controller\LoginController;

class UsuarioController extends Action {
    
    public function inserirUsuario() {
        $USUARIO = new UsuarioModel();
        $USUARIODAO = new UsuarioDAO();

        if(!isset($_POST['userName']) || !isset($_POST['email']) 
            || !isset($_POST['cpf']) || !isset($_POST['senha']) || !isset($_POST['telefone']) )
        {
            header('Location: \cadastro?status=203');
            die();
        }

        $USUARIO->__set('userName', $_POST['userName']);
        $USUARIO->__set('email', $_POST['email']);
        $USUARIO->__set('cpf', $_POST['cpf']);
        $USUARIO->__set('senha', $_POST['senha']);
        $USUARIO->__set('telefone', $_POST['telefone']);
     

        $USUARIODAO->inserir($USUARIO);
    
    }

    public function listarUsuarios() {

        $title = "Listagem de Usuários";
        $this->getView()->title = $title;

        
        $UsuarioDAO = new UsuarioDAO();
        $usuarios = $UsuarioDAO->listar();

        $this->getView()->listar_usuarios = $usuarios;
        $this->render('../site/listar_usuarios', 'site');

    }

    // Carrega o usuário na página de editar, não atualiza no banco
    public function editarUsuario() {
        $usuario = new UsuarioModel();
        $usuarioDAO = new UsuarioDAO();

        if(isset($_GET['id'])){
            $usuario = $usuarioDAO->buscarPorId($_GET['id']);
            $this->getView()->usuario = $usuario;
        } else {
            $this->getView()->usuario = '';
        }

        $title = "Editar Usuario";

        $this->getView()->title = $title;
        $this->render('../site/editar_usuario', 'site');
    }

    // Atualiza de fato os usuários para o banco 
    public function atualizarUsuario() {
        $user = new UsuarioModel();
        $userDAO = new UsuarioDAO();

        $user->__set("userId", $_POST['userId']);
        $user->__set("userName", $_POST['userName']);
        $user->__set("email", $_POST['email']);
        $user->__set("cpf", $_POST['cpf']);
        $user->__set("senha", $_POST['senha']);
        $user->__set("telefone", $_POST['telefone']);

        $userDAO->alterar($user);

        header('Location:  /listar_usuarios');

    }

    public function excluirUsuario() {

        $UsuarioDAO = new UsuarioDAO();

        if(isset($_GET['id'])) {
            $UsuarioDAO->excluir($_GET['id']);
            header('Location: /listar_usuarios');
        }
    }

    public function validaAutenticacao()
    {
        if(!isset($_SESSION['userId'])) {
            header('Location: /');
            exit;
        }
    }
}