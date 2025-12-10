<?php

namespace App\Controller;

use App\DAO\DenunciasDAO;
use App\Model\RelatoriosModel;
use App\DAO\RelatoriosDAO;
use App\DAO\StatusDAO;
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

          $RelatorioModel->__set('denunciaId', $_POST['denunciaId']);
          $RelatorioModel->__set('statusRelatorioId', $id);
          $RelatorioModel->__set('usuarioId', $_POST['usuarioId']);
          $RelatorioModel->__set('resumo', $_POST['resumo']);
          $RelatorioModel->__set('observacoes', $_POST['observacoes']);
          $RelatorioModel->__set('arquivos', $_POST['arquivos']);

          $RelatorioDAO->inserir($RelatorioModel);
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

          $nomesMeses = [
               1 => 'janeiro',
               2 => 'fevereiro',
               3 => 'marco',
               4 => 'abril',
               5 => 'maio',
               6 => 'junho',
               7 => 'julho',
               8 => 'agosto',
               9 => 'setembro',
               10 => 'outubro',
               11 => 'novembro',
               12 => 'dezembro'
          ];

          $dadosFinais = [];

          foreach ($dados as $relatorio) {

               $mesNumero = $relatorio->__get("mes");
               $statusId = $relatorio->__get("statusId");
               $total = $relatorio->__get("total");

               $nomeMes = $nomesMeses[$mesNumero];

               // Se o mês ainda não existir no array, inicializa com zeros
               if (!isset($dadosFinais[$nomeMes])) {
                    $dadosFinais[$nomeMes] = [
                         1 => 0, // pendente
                         2 => 0, // em análise
                         3 => 0  // finalizada
                    ];
               }

               // Agora sim: preenche SOMENTE o status correto
               $dadosFinais[$nomeMes][$statusId] = $total;
          }

          // Enviar JSON limpo para o JS
          $this->getView()->dadosMes = json_encode($dadosFinais);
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
