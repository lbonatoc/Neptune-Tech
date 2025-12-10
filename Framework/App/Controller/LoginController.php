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
        
        if($email === $Usuario->__get("email") && $senha === $Usuario->__get("senha") && $Usuario){
            $_SESSION['userId'] = $Usuario->__get('userId');            
            $_SESSION['moderacaoId'] = $Usuario->__get('moderacaoId');            
            $_SESSION['tipoModeracao'] = $Usuario->__get('tipoModeracao');            
            header('Location: /pagina_inicial');
            exit;
        }

        header('Location: /login?erro=1');
        exit;
    }

    public function logout() {
        session_destroy();
        header('Location: /');
        exit;
    }

    public function validaAutenticacao()
    {
    
    }
}