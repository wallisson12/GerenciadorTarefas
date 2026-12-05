<?php

namespace src\controllers;

use Exception;
use Mensagens;
use Model\Usuario\UsuarioFilters;
use Model\Usuario\TipoUsuarioEnum;
use UsuarioService;
use View;
use SessionManager;

require_once 'src/config/DataBase.php';
require_once 'src/Model/Usuario/Usuario.php';
require_once 'src/Model/Usuario/UsuarioFilters.php';
require_once 'src/Model/Usuario/TipoUsuarioEnum.php';
require_once 'src/Services/UsuarioService.php';
require_once 'src/Utils/CarregarViews/View.php';
require_once 'src/Utils/Managers/SessionManager.php';
require_once 'src/helpers/Mensagens.php';

/**
 * Classe UsuariosController
 */
class UsuarioController {

    /** @var UsuarioServie $oUsuarioService */
    private $oUsuarioService;

    /**
     * Construtor
     */
    public function __construct() {
        $this->oUsuarioService = new UsuarioService();
    }

    /**
     * Carrega a view de cadastro usuario
     * 
     * @param array $aDados
     */
    public function indexCadastrar(array $aDados = []) : void {
        $oUsuarioAtual = SessionManager::obter("usuario");
        $bPodeEscolherTipo = $oUsuarioAtual->getTipoUsuario() === TipoUsuarioEnum::Administrador;

        $oView = new View(__DIR__ .'/../public/view/usuario/CadastroUsuarios.php');
        $oView->adicionarDado("bPodeEscolherTipo", $bPodeEscolherTipo);
        $oView->render();
    }

    /**
     * Carrega a view de listagem usuarios
     * 
     * @param array $aDados
     */
    public function indexListar(array $aDados = []) : void {
        $oView = new View(__DIR__ .'/../public/view/usuario/ListaUsuarios.php');
        $oView->render();
    }

    /**
     * Carrega a view de meu perfil do usuario
     * 
     * @param array $aDados
     */
    public function indexMeuPerfil(array $aDados = []) : void {
        try{
            $oUsuario = SessionManager::obter("usuario");
            if(!$oUsuario instanceof \Model\Usuario\Usuario){
                throw new Exception("Usuário autenticado não encontrado na sessão");
            }

            $aEstatisticasUsuario = $this->oUsuarioService->obterEstatisticasPerfil(['id' => $oUsuario->getId()]);
            $oView = new View(__DIR__ . "/../public/view/usuario/MeuPerfilUsuario.php");
            $oView->adicionarDado("oUsuario", $oUsuario);
            $oView->adicionarDado("aEstatisticasUsuario", $aEstatisticasUsuario);
            $oView->render();
        }catch(Exception $oException){
            Mensagens::error($oException->getMessage());
            header('Location: /home/indexListar');
            exit();
        }
    }

    /**
     * Carrega a view de editar usuario ja com os dados do usuario
     */
    public function editar(array $aDados = []){
        try{
            $oUsuario = $this->oUsuarioService->getUsuario($aDados);
            $oView = new View("src/public/view/usuario/EditarUsuario.php");
            $oView->adicionarDado("oUsuario",$oUsuario);
            $oView->render();
        }catch(Exception $oException){
            Mensagens::error($oException->getMessage());
            header('Location: /home/indexListar');
            exit();
        }
    }

    /**
     * Metodo responsavel por cadastrar um usuario
     * 
     * @param array $aDados
     */
    public function cadastrar(array $aDados = []): void {
        try{
            $this->oUsuarioService->cadastrarNovoUsuario($aDados);
            Mensagens::success("Cadastro Realizado com sucesso!");
            header('Location: /usuario/indexCadastrar');
        }catch(Exception $oException){
            Mensagens::error($oException->getMessage());
            header('Location: /usuario/indexCadastrar');
            exit();
        }
    }

    /**
     * Responsavel por listar os usuarios por requisicao ajax
     * 
     * @param array $aDados
     */
    public function listarAjax(array $aDados = []){
        try {
            $oUsuarioFilters = UsuarioFilters::creatFromArray($aDados);
            $aoUsuarios = $this->oUsuarioService->listarUsuarios($oUsuarioFilters);
            
            $oView = new View("src/public/view/usuario/include/TabelaUsuariosFiltro.php");
            $oView->adicionarDado("aoUsuarios", $aoUsuarios);
            $oView->render();
         } catch (Exception $oException) {
            Mensagens::error($oException->getMessage());
            header('Location: /home/indexListar');
            exit();
        }
    }

    /**
     * Responsavel por atualizar um cadastro
     * 
     * @param array $aDados
     */
    public function atualizar(array $aDados = []): void {
        try{
            $this->oUsuarioService->atualizarUsuario($aDados);
            Mensagens::success("Usuário atualizado com sucesso!");
            header('Location: /usuario/indexListar');
        }catch(Exception $oException){
            Mensagens::error($oException->getMessage());
            header('Location: /home/indexListar');
            exit();
        }
    }

    /**
     * Responsavel por apagar um usuario
     * 
     * @param array $aDados
     * @return void
     */
    public function deletar(array $aDados = []) : void {
        try{
            $this->oUsuarioService->deletarUsuario($aDados);
            Mensagens::success("Usuário apagado com sucesso!");
            header('Location: /usuario/indexListar');
        }catch(Exception $oException){
            Mensagens::error($oException->getMessage());
            header('Location: /home/indexListar');
            exit();
        }

    }
}