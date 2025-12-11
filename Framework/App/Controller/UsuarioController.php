<?php

namespace App\Controller;

use FW\Controller\Action;
use App\Model\UsuarioModel;
use App\DAO\UsuarioDAO;
use App\Controller\LoginController;
use App\DAO\ModeracaoDAO;

class UsuarioController extends Action {
    
    public function inserirUsuario() {
        $Usuario = new UsuarioModel();
        $UsuarioDAO = new UsuarioDAO();

        $userName = $_POST['userName'];
        $email = $_POST['email'];
        $cpf = $_POST['cpf'];
        $senha = $_POST['senha'];
        $telefone = $_POST['telefone'];

        $usuarios = $UsuarioDAO->listar();

        foreach($usuarios as $user) {
            if($cpf === $user->__get('cpf')) {
                $this->getView()->erro = 'Já há um cadastro neste CPF';
                $this->render('/../site/cadastro', '');
                die();
            }elseif ($telefone === $user->__get('telefone') ) {
                $this->getView()->erro = 'Já há um cadastro com este Telefone';
                $this->render('/../site/cadastro', '');
                die();
            } elseif($email === $user->__get('email') ) {
                $this->getView()->erro = 'Já há um cadastro neste email';
                $this->render('/../site/cadastro', '');
                die();
            }
        }
 
        if(!isset($userName) || !isset($email) 
            || !isset($cpf) || !isset($senha) || !isset($telefone) )
        {
            header('Location: \cadastro?status=203');
            die();
        }

        
        $Usuario->__set('userName', $userName);
        $Usuario->__set('email', $email);
        $Usuario->__set('cpf', $cpf);
        $Usuario->__set('senha', $senha);
        $Usuario->__set('telefone', $telefone);
     

        $UsuarioDAO->inserir($Usuario);
    
    }

    public function abrirConfiguracoes() {
        $idUsuario = $_SESSION['userId'];

        $UsuarioDAO = new UsuarioDAO();
        $Usuario = $UsuarioDAO->buscarPorId($idUsuario);

        $this->getView()->usuario = $Usuario;
        $this->render('/../site/configuracoes', '');
    }

    public function listarUsuarios() {

        $title = "Listagem de Usuários";
        $this->getView()->title = $title;

        
        $UsuarioDAO = new UsuarioDAO();
        $usuarios = $UsuarioDAO->listar();

        $this->getView()->listar_usuarios = $usuarios;
        $this->render('../site/permissoes_user', 'site');

    }

    public function editarModeracao() {
        $idUsuario = $_GET['id'];

        $UsuarioDAO = new UsuarioDAO();

        $Usuario = $UsuarioDAO->buscarPorId($idUsuario);
        $ModeracaoDAO = new ModeracaoDAO();
        $listaModeracao = $ModeracaoDAO->listar();

        $this->getView()->usuario = $Usuario;
        $this->getView()->listaModeracao = $listaModeracao;
        $this->render('\..\site\editar_permissao_user', 'site');
    }

     public function atualizarModeracaoUsuario() {
        $user = new UsuarioModel();
        $userDAO = new UsuarioDAO();

        $user->__set("userId", $_POST['userId']);
        $user->__set("moderacaoId", $_POST['idNovaModeracao']);

        $userDAO->alterarModeracao($user);

        header('Location:  /permissoes_user');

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

        header('Location:  /pagina_inicial');

    }

    public function excluirUsuario() {

        $UsuarioDAO = new UsuarioDAO();

        if(isset($_GET['id'])) {
            $UsuarioDAO->excluir($_GET['id']);
            header('Location: /logout');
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