<?php

namespace App\Controller;

use App\Model\RelatoriosModel;
use App\DAO\RelatoriosDAO;
use App\DAO\StatusDAO;
use FW\Controller\Action;

class RelatoriosController extends Action {

   public function inserir() {
        $tipo = $_POST['tipoStatus'];

        $RelatorioModel = new RelatoriosModel();
        $RelatorioDAO = new RelatoriosDAO();

        $StatusDAO = new StatusDAO();
        $Status = $StatusDAO->buscarPorTipo($tipo);
        
        $id = $Status->__get('id'); // Salvamos o Id do tipo de status e não o nome do tipo

        $RelatorioModel->__set('denunciaId', $_POST['denunciaId']);
        $RelatorioModel->__set('statusRelatorioId', $id);
        $RelatorioModel->__set('usuarioId', $_POST['usuarioId']);
        $RelatorioModel->__set('resumo', $_POST['resumo']);
        $RelatorioModel->__set('observacoes', $_POST['observacoes']);
        $RelatorioModel->__set('arquivos', $_POST['arquivos']);
        
        $RelatorioDAO->inserir($RelatorioModel);

   }


   public function editarRelatorios() {
        $id = $_SESSION['userId'];

        $RelatorioDAO = new RelatoriosDAO();
        $Relatorio = $RelatorioDAO->buscarPorId($id);

        $this->getView()->Relatorio = $Relatorio;
        $this->render('/../site/editar_relatorios', 'site');
   }
 
   public function alterar() {
        $tipo = $_POST['tipoStatus'];
        $StatusDAO = new StatusDAO();
        $Status = $StatusDAO->buscarPorTipo($tipo);
        $id = $Status->__get('id'); // Salvamos o Id do tipo de status e não o nome do tipo
        
        $RelatorioModel = new RelatoriosModel();
        $RelatorioDAO = new RelatoriosDAO();

        $RelatorioModel->__set('relatorioId', $_POST['relatorioId']);
        $RelatorioModel->__set('denunciaId', $_POST['denunciaId']);
        $RelatorioModel->__set('statusRelatorioId', $id);
        $RelatorioModel->__set('usuarioId', $_POST['usuarioId']);
        $RelatorioModel->__set('resumo', $_POST['resumo']);
        $RelatorioModel->__set('observacoes', $_POST['observacoes']);
        $RelatorioModel->__set('arquivos', $_POST['arquivos']);
       
        $RelatorioDAO->alterar($RelatorioModel);
   }

   public function listarPorUsuarioId() {
        $id = $_SESSION['userId'];

        $RelatorioDAO = new RelatoriosDAO();
        $Relatorios = $RelatorioDAO->buscarPorUsuarioId($id);

        $this->getView()->listaRelatorios = $Relatorios;
        $this->render('/../site/relatorios_user', 'site');
   }
   public function detalheRelatorio() {
        $id = $_GET['id'];

        $RelatorioDAO = new RelatoriosDAO();
        $Relatorio = $RelatorioDAO->buscarPorId($id);

        $this->getView()->Relatorio = $Relatorio;
        $this->render('/../site/detalhes_relatorios', 'site');
   }

   public function listar() {
        $RelatorioDAO = new RelatoriosDAO();
        $Relatorios = $RelatorioDAO->listar();

        $this->getView()->listaRelatorios = $Relatorios;
        $this->render('listagem_relatorios', 'site');

   }

   public function listarPorFinalizadas() {
        $RelatorioDAO = new RelatoriosDAO();
        $Relatorios = $RelatorioDAO->listarPorFinalizadas();

        $this->getView()->listaRelatorios = $Relatorios;
        $this->render('\..\site\listagem_relatorios', 'site');

   }

   public function selecionarDenuncia() {
        $denunciaId = $_GET['id'];

        $this->getView()->denunciaId = $denunciaId;
        $this->render('\..\site\relatorios_tecnicos', 'site');
   }
   
    public function validaAutenticacao()
    {
        throw new \Exception('Not implemented');
    }

}