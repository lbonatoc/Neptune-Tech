<?php

namespace App\Controller;

use App\DAO\DenunciasDAO;
use App\Model\RelatoriosModel;
use App\DAO\RelatoriosDAO;
use App\DAO\StatusDAO;
use App\DAO\UsuarioDAO;
use FW\Controller\Action;

class RelatoriosController extends Action
{

     public function inserir()
     {
          $tipo = $_POST['tipoStatus'];

          $RelatorioModel = new RelatoriosModel();
          $RelatorioDAO = new RelatoriosDAO();

          $StatusDAO = new StatusDAO();
          $Status = $StatusDAO->buscarPorTipo($tipo);

          $id = $Status->__get('id'); // Salvamos o Id do tipo de status e não o nome do tipo

          $DenunciaDAO = new DenunciasDAO();
          $Denuncia = $DenunciaDAO->buscarPorId($_POST['denunciaId']);


          $relatorio = $RelatorioDAO->buscarPorDenunciaId($_POST['denunciaId']);

          if ($relatorio) {
               $this->getView()->erro = "Já existe um relatório para esta denuncia";
               $this->render('/../site/relatorios_tecnicos', 'site');
               die();
          }

          if ($_POST['tipoStatus'] == 'Rascunho') {

               $Status = $StatusDAO->buscarPorTipo("Em analise");
               $Denuncia->__set('idStatus', $Status->__get('id'));

               $DenunciaDAO->alterarStatus($Denuncia);
          } elseif ($_POST['tipoStatus'] == 'Finalizada') {

               $Status = $StatusDAO->buscarPorTipo("Concluida");
               $Denuncia->__set('idStatus', $Status->__get('id'));

               $DenunciaDAO->alterarStatus($Denuncia);
          }

          $RelatorioModel->__set('denunciaId', $_POST['denunciaId']);
          $RelatorioModel->__set('statusRelatorioId', $id);
          $RelatorioModel->__set('usuarioId', $_POST['usuarioId']);
          $RelatorioModel->__set('resumo', $_POST['resumo']);
          $RelatorioModel->__set('observacoes', $_POST['observacoes']);
          $RelatorioModel->__set('arquivos', $_POST['arquivos']);
          $RelatorioDAO->inserir($RelatorioModel);
     }

     public function excluir()
     {
          $idRelatorio = $_GET['id'];

          $RelatorioDAO = new RelatoriosDAO();
          $RelatorioModel = $RelatorioDAO->buscarPorId($idRelatorio);

          $DenunciaDAO = new DenunciasDAO();
          $Denuncia = $DenunciaDAO->buscarPorId($RelatorioModel->__get('denunciaId'));

          $StatusDAO = new StatusDAO();
          $Status = $StatusDAO->buscarPorTipo("Pendente");

          $Denuncia->__set('idStatus', $Status->__get('id'));

          $DenunciaDAO->alterarStatus($Denuncia);

          $RelatorioDAO->excluir($idRelatorio);

          header('Location: /relatorios_user');
     }

     public function editarRelatorios()
     {
          $id = $_SESSION['userId'];

          $RelatorioDAO = new RelatoriosDAO();
          $Relatorio = $RelatorioDAO->buscarPorId($id);

          $this->getView()->Relatorio = $Relatorio;
          $this->render('/../site/editar_relatorios', 'site');
     }

     public function alterar()
     {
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

     public function relatoriosGraficos()
     {
          $DAO = new DenunciasDAO();
          $dados = $DAO->contarDenunciasPorMes();

          $mesPortugues = [
               1 => 'Janeiro',
               2 => 'Fevereiro',
               3 => 'Marco',
               4 => 'Abril',
               5 => 'Maio',
               6 => 'Junho',
               7 => 'Julho',
               8 => 'Agosto',
               9 => 'Setembro',
               10 => 'Outubro',
               11 => 'Novembro',
               12 => 'Dezembro'
          ];

          // Altera o mês para português
          foreach ($dados as $dado) {
               $dado->__set('mes', $mesPortugues[$dado->__get('mes')]);
          }

          $meses = array();
          $tipoStatus = array();
          $totais = array();
          foreach ($dados as $dado) {
               array_push($meses, $dado->__get('mes'));
               array_push($tipoStatus, $dado->__get('tipoStatus'));
               array_push($totais, $dado->__get('total'));
          }
          $this->getView()->listaMeses = $meses;
          $this->getView()->listaTipoStatus = $tipoStatus;
          $this->getView()->listaTotais = $totais;
          $this->getView()->dados = $dados;
          $this->render("/../site/relatorios", "site");
     }

     public function listarPorUsuarioId()
     {
          $id = $_SESSION['userId'];

          $RelatorioDAO = new RelatoriosDAO();
          $Relatorios = $RelatorioDAO->buscarPorUsuarioId($id);

          $this->getView()->listaRelatorios = $Relatorios;
          $this->render('/../site/relatorios_user', 'site');
     }
     public function detalheRelatorio()
     {
          $id = $_GET['id'];

          $RelatorioDAO = new RelatoriosDAO();
          $Relatorio = $RelatorioDAO->buscarPorId($id);

          $this->getView()->Relatorio = $Relatorio;
          $this->render('/../site/detalhes_relatorios', 'site');
     }

     public function relatorioDenuncia()
     {
          $id = $_GET['id'];
          
          $RelatorioDAO = new RelatoriosDAO();
          $Relatorio = $RelatorioDAO->buscarPorDenunciaId($id);

          $this->getView()->Relatorio = $Relatorio;
          $this->render('/../site/detalhes_relatorios', 'site');
     }
     public function listar()
     {
          $RelatorioDAO = new RelatoriosDAO();
          $Relatorios = $RelatorioDAO->listar();

          $this->getView()->listaRelatorios = $Relatorios;
          $this->render('listagem_relatorios', 'site');
     }

     public function listarPorFinalizadas()
     {
          $RelatorioDAO = new RelatoriosDAO();
          $Relatorios = $RelatorioDAO->listarPorFinalizadas();

          $this->getView()->listaRelatorios = $Relatorios;
          $this->render('\..\site\listagem_relatorios', 'site');
     }

     public function selecionarDenuncia()
     {
          $denunciaId = $_GET['id'];

          $this->getView()->denunciaId = $denunciaId;
          $this->render('\..\site\relatorios_tecnicos', 'site');
     }

     public function validaAutenticacao()
     {
          throw new \Exception('Not implemented');
     }
}
