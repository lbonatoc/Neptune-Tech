<?php

namespace App\Controller;

use FW\Controller\Action;
use App\Model\UsuarioModel;
use App\DAO\UsuarioDAO;

class UsuarioController extends Action {

    public function inserirUsuario() {
        $USUARIO = new UsuarioModel();
        $USUARIODAO = new UsuarioDAO();

        if(!isset($_POST['USERNAME']) || !isset($_POST['USERMAIL']) 
            || !isset($_POST['USERCPF']) || !isset($_POST['USERPASSWORD']) || !isset($_POST['USERTEL']) )
        {
            header('Location: \cadastro?status=203');
            die();
        }

        $USUARIO->__set('USERNAME', $_POST['USERNAME']);
        $USUARIO->__set('USERMAIL', $_POST['USERMAIL']);
        $USUARIO->__set('USERCPF', $_POST['USERCPF']);
        $USUARIO->__set('USERPASSWORD', $_POST['USERPASSWORD']);
        $USUARIO->__set('USERTEL', $_POST['USERTEL']);

        $USUARIODAO->inserir($USUARIO);
        // header('Location: /');  // <- Por que aqui ele não redireciona ?? 
    }

    public function listarUsuarios() {
        
        $title = "Listagem de Usuários";
        $this->getView()->title = $title;

        // $usuarios;  // Diz que é uma variavel indefinida
        $UsuarioDAO = new UsuarioDAO();
        $usuarios = $UsuarioDAO->listar();
        // Porque ele não carrega na View ? Qual é a view que eu tenho que carregar ? 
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

        $user->__set("USERID", $_POST['USERID']);
        $user->__set("USERNAME", $_POST['USERNAME']);
        $user->__set("USERMAIL", $_POST['USERMAIL']);
        $user->__set("USERCPF", $_POST['USERCPF']);
        $user->__set("USERPASSWORD", $_POST['USERPASSWORD']);
        $user->__set("USERTEL", $_POST['USERTEL']);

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
        
    }
}