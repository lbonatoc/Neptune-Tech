<?php

    namespace App\Controller;
    
    use FW\Controller\Action;
    
    class ErrorController extends Action{

        public function index(){             
            echo "Página não encontrada!";
        }        

        public function inserirUsuario(){
            echo "Não foi possível inserir o usuário";
        }
        
        
        public function error404(){             
            header('/../site/404');
            die();
        }        
        public function error401(){             
            header('/../site/401');
            die();
        }        
        public function error500(){             
            header('/../site/500');
            die();
        }        

        

        public function validaAutenticacao() {
            if(!isset($_SESSION['id']) || $_SESSION['id'] == '' || !isset($_SESSION['nome']) || $_SESSION['nome'] == '') {
                header('Location: /login');
                die();
            }
        }



    }
    
?>