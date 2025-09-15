<?php

namespace App\Controller;

use FW\Controller\Action;
use App\DAO\AlunosDAO;
use App\Model\AlunosModel;


class SiteController extends Action
{

    public function index()
    {
        // $title = "Home";
        // $title_header = "Bem-vindo ao Site";

        // $this->getView()->title = $title;
        // $this->getView()->title_header = $title_header;
        $this->getView()->menu = "semMenu";
        $this->getView()->header = "semHeader";
        $this->getView()->footer = "semFooter";


        $this->render('index', 'site');
    }

    public function paginaInicial()
    {
        $this->getView()->menu = "menuPrincipal";
        $this->getView()->header = "logo";
        $this->getView()->footer = "footerPrincipal";
        $this->render('pagina_inicial', 'site');
    }

    public function cadastro()
    {
        $this->getView()->header = "cadastro";
        $this->getView()->menu = "semMenu";
        $this->render('cadastro', 'site');
    }

    public function recuperarSenha()
    {
         $this->getView()->menu = "semMenu";
        $this->getView()->header = "logo";
        $this->render('recuperar_senha', 'site');
    }

    public function denunciasUser()
    {
        $this->getView()->menu = "menuDenuncias";
        $this->getView()->header = "voltar";
        $this->getView()->footer = "footerPrincipal";
        $this->render('denuncias_user', 'site');
    }

    public function novasDenuncias()
    {
        $this->getView()->menu = "semMenu";
        $this->getView()->header = "voltar";
        $this->render('novas_denuncias', 'site');
    }

    public function relatorios()
    {
        $this->getView()->menu = "semMenu";
        $this->getView()->header = "voltar";
        $this->render('relatorios', 'site');
    }

    public function relatoriosTecnicos()
    {
        $this->getView()->menu = "semMenu";
        $this->getView()->header = "voltar";
        $this->render('relatorios_tecnicos', 'site');
    }

    public function listagemRelatorios()
    {
        $this->getView()->menu = "semMenu";
        $this->getView()->header = "voltar";
        $this->render('listagem_relatorios', 'site');
    }

    public function detalhesRelatorios()
    {
        $this->getView()->menu = "semMenu";
        $this->getView()->header = "voltar";
        $this->render('detalhes_relatorios', 'site');
    }

    public function gerenciaDenuncias()
    {
        $this->getView()->menu = "semMenu";
        $this->render('gerencia_denuncias', 'site');
    }

    public function permissoesUser()
    {
        $this->getView()->menu = "semMenu";
        $this->render('permissoes_user', 'site');
    }

    public function editarDenuncia()
    {
        $this->getView()->menu = "semMenu";
        $this->getView()->header = "voltar";
        $this->render('editar_denuncia', 'site');
    }

    public function configuracoes()
    {
        $this->getView()->menu = "semMenu";
        $this->getView()->header = "configuracoes";
        $this->render('configuracoes', 'site');
    }

    public function contato()
    {
        $title = "Contato";
        $title_pagina = "Fale Conosco";

        $this->getView()->$title = $title;
        $this->getView()->$title_pagina = $title_pagina;

        $this->render('contato', 'site');
    }

    public function validaAutenticacao() {}
}
