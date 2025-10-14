<?php

namespace App\Controller;

use FW\Controller\Action;
use App\Model\UsuarioModel;
use App\DAO\UsuarioDAO;

class UsuarioController extends Action {

    public function inserir() {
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

    }

    public function validaAutenticacao()
    {
        
    }
}