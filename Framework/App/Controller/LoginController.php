<?php

namespace App\Controller;

use FW\Controller\Action;
use App\DAO\UsuarioDAO;

class LoginController extends Action {
    
    public function autenticar() {
        
        $email = $_POST['email'];
        $senha = $_POST['senha'];
        $UsuarioDAO = new UsuarioDAO();
        $Usuario = $UsuarioDAO->buscarPorEmail($email);

        if($Usuario == false) {
            $this->getView()->erro= "Usuário não cadastrado";
            $this->render('/../site/index', '');
            die();
        }

        $emailCorreto = $email === $Usuario->__get("email");
        $senhaCorreta = $senha === $Usuario->__get("senha");
        
        if($emailCorreto && $senhaCorreta){
            $_SESSION['userId'] = $Usuario->__get('userId');            
            $_SESSION['moderacaoId'] = $Usuario->__get('moderacaoId');            
            $_SESSION['tipoModeracao'] = $Usuario->__get('tipoModeracao');            
            header('Location: /pagina_inicial');
            die();
        }elseif($emailCorreto && !$senhaCorreta){
            $this->getView()->erro= "Senha incorreta";
            $this->render('/../site/index', '');
            die();
        }

    }

    public function recuperarSenha() {
        $email = $_POST['email'];
        $senha = $_POST['novaSenha'];
        $confirmarSenha = $_POST['confirmarNovaSenha'];
        $UsuarioDAO = new UsuarioDAO();
        $Usuario = $UsuarioDAO->buscarPorEmail($email);

        if(!$Usuario) {
            $this->getView()->erro = "Email não cadastrado"; 
            $this->render('/../site/recuperar_senha', '');
            die();
        }elseif ($senha != $confirmarSenha ) {
            $this->getView()->erroSenha = "Senhas não coincidem"; 
            $this->render('/../site/recuperar_senha', '');
            die();
        }

        $Usuario->__set("senha", $senha);

        $UsuarioDAO->alterar($Usuario);

        header("Location: / ");
        
    }

    public function logout() {
        session_destroy();
        header('Location: /');
        die();
    }

    public function validaAutenticacao()
    {
    
    }
}