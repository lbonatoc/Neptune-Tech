<?php

namespace App\Controller;

use FW\Controller\Action;
use App\DAO\AlunosDAO;
use App\Model\AlunosModel;


class SiteController extends Action
{

    public function index()
    {
        
        $this->render('index', '');
    }

    public function paginaInicial()
    {
     
        $this->render('pagina_inicial', 'site');
    }

    public function cadastro()
    {
       
        $this->render('cadastro', '');
    }

    public function recuperarSenha()
    {
        
        $this->render('recuperar_senha', '');
    }
    
    public function denunciasUser()
    {
        
        $this->render('denuncias_user', 'site');
    }

    public function novasDenuncias()
    {
    
        $this->render('novas_denuncias', 'site');
    }

    public function relatorios()
    {
 
        $this->render('relatorios', 'site');
    }

    public function relatoriosTecnicos()
    {
     
        $this->render('relatorios_tecnicos', 'site');
    }

    public function listagemRelatorios()
    {
     
        $this->render('listagem_relatorios', 'site');
    }

    public function detalhesRelatorios()
    {
       
        $this->render('detalhes_relatorios', 'site');
    }

    public function gerenciaDenuncias()
    {
      
        $this->render('gerencia_denuncias', 'site');
    }

    public function permissoesUser()
    {
        
        $this->render('permissoes_user', 'site');
    }

    public function editarDenuncia()
    {
       
        $this->render('editar_denuncia', 'site');
    }

    public function configuracoes()
    {
        
        $this->render('configuracoes', 'site');
    }
    public function erro404() 
    {
        $this->render('404', '');
    }
    
    public function erro401() 
    {
        
        $this->render('401', '');
    }
    
    public function erro500() 
    {
        
        $this->render('500', '');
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
