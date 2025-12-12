<?php

namespace App\Controller;

use FW\Controller\Action;
use App\Model\DenunciasModel;
use App\DAO\DenunciasDAO;
use App\DAO\UsuarioDAO;

class DenunciasController extends Action
{
    
    function inserir()
    {

        $this->validaAutenticacao();
        $DenunciaModel = new DenunciasModel();
        $DenunciaDAO = new DenunciasDAO();

        if (!isset($_POST['tipo']) || !isset($_POST['latitude']) || !isset($_POST['longitude']) || !isset($_POST['descricao'])) {
            header("Location: /novas_denuncias?status=203");
            die();
        }

        if(!isset($_POST['anonimato'])) {
            $DenunciaModel->__set('anonimato', 0);
        } else {
            $DenunciaModel->__set('anonimato', 1);
        }

        $DenunciaModel->__set('tipo', $_POST['tipo']);
        $DenunciaModel->__set('descricao', $_POST['descricao']);
        $DenunciaModel->__set('longitude', $_POST['longitude']);
        $DenunciaModel->__set('latitude', $_POST['latitude']);
        $DenunciaModel->__set('imagem', $_POST['imagem']);
        $DenunciaModel->__set('userId', $_SESSION['userId']);

        $DenunciaDAO->inserir($DenunciaModel);
    }

    public function listarPorUsuario() {
        $id = $_SESSION['userId'];
              
        $DenunciaDAO = new DenunciasDAO();
        $Denuncias = $DenunciaDAO->listarPorUsuario($id);
        $this->getView()->listaDenuncias = $Denuncias;
        $this->render('\..\site\denuncias_user', 'site');
    }

    public function listar()
    {
        $DenunciaDAO = new DenunciasDAO();
        $Denuncias = $DenunciaDAO->listar();
        
        
        $this->getView()->listaDenuncias = $Denuncias;
        $this->render('\..\site\denuncias_user', 'site');
    }

    public function editarDenuncia()
    {
        $Denuncia = new DenunciasModel();
        $DenunciaDAO = new DenunciasDAO();

        $id = $_GET['id'];

        if (isset($id)) {
            $Denuncia = $DenunciaDAO->buscarPorId($id);
            $this->getView()->Denuncia = $Denuncia;
        } else {
            $this->getView()->Denuncia = '';
        }

        $title = "Editar Usuario";

        $this->getView()->title = $title;
        $this->render('../site/editar_denuncia', 'site');
    }

    public function detalhesDenuncia()
    {
        $Denuncia = new DenunciasModel();
        $DenunciaDAO = new DenunciasDAO();

        $id = $_GET['id'];

        if (isset($id)) {
            $Denuncia = $DenunciaDAO->buscarPorId($id);
            $this->getView()->Denuncia = $Denuncia;
        } else {
            $this->getView()->Denuncia = '';
        }

        $title = "Detalhes Denuncia";

        $this->getView()->title = $title;
        $this->render('../site/detalhes_denuncias', 'site');
    }

    public function excluir() {
        $DenunciaDAO = new DenunciasDAO();
        $id = $_GET['id'];
        if(isset($id)) {
            $DenunciaDAO->excluir($id);
            header("Location: /denuncias_user");
        }

    }
    public function alterar()
    {
        $Denuncia = new DenunciasModel();
        $DenunciaDAO = new DenunciasDAO();

        $Denuncia->__set('denunciaId', $_POST['denunciaId']);
        $Denuncia->__set('tipo', $_POST['tipo']);
        $Denuncia->__set('latitude', $_POST['latitude']);
        $Denuncia->__set('longitude', $_POST['longitude']);
        $Denuncia->__set('descricao', $_POST['descricao']);
        $Denuncia->__set('imagem', $_POST['imagem']);

        $DenunciaDAO->alterar($Denuncia);

        header("Location: /denuncias_user");
    }

    public function validaAutenticacao()
    {
        if (!isset($_SESSION['userId'])) {
            header('Location: /');
            exit;
        }
    }
}
