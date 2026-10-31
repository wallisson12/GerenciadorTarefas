<?php

namespace src\controllers;

use Exception;
use Mensagens;
use CardService;
use SessionManager;
use View;

require_once 'src/Model/Card/Card.php';
require_once 'src/Model/Card/CardDAOInterface.php';
require_once 'src/Model/Card/CardFilters.php';
require_once 'src/Model/Card/CardDAO.php';
require_once 'src/Model/Card/CardFactory.php';
require_once 'src/DAO/DAOFactory.php';
require_once 'src/Services/CardService.php';
require_once 'src/helpers/Mensagens.php';
require_once 'src/Utils/CarregarViews/View.php';
require_once 'src/Utils/Managers/SessionManager.php';

/**
 * Classe CardController
 */
class CardController {

	/** @var CardService $oCardService */
	private $oCardService;

	/**
	 * Construtor da classe
	 */
	public function __construct() {
		$this->oCardService = new CardService();
	}
	

	/**
	 * Responsavel por carregar a modal de cadastro de card
	 * 
	 * @param array $aDados
	 */
	public function abrirModalCadastrarCard(array $aDados = []) : void {
		try{
			$oView = new View("src/public/view/card/include/modal_cadastrar_card.php");
			$oUsuario = SessionManager::obter("usuario");
			if(!$oUsuario instanceof \Model\Usuario\Usuario){
				throw new Exception("Usuário autenticado não encontrado na sessão");
			}
			$oView->adicionarDado("oUsuario", $oUsuario);
			$oView->render();
		}catch (Exception $oExcecao){
			Mensagens::error($oExcecao->getMessage());
		}
	}

	public function indexEditar(array $aDados = []) : void {
		//Vai abrir a modal para editar um card existente
	}


	public function listarAjax(array $aDados = []) : void {
		//Vai listar os cards existentes
	}

	public function cadastrar(array $aDados = []) : void {
		try{
			$this->oCardService->cadastrarNovoCard($aDados);
			Mensagens::success("Card cadastrado com sucesso!");
			header('Location: /home/index');
		}catch (Exception $oExcecao){
			Mensagens::error($oExcecao->getMessage());
			header('Location: /home/index');
		}
	}

	public function atualizar(array $aDados = []) : void {
		//Atualizar um card existente
		try {

		}catch (Exception $oExcecao){
			//Tratar exceção
		}
	}

	public function deletar(array $aDados = []) : void {
		//Deletar um card existente e todos os posts relacionados a ele
		try {

		}catch (Exception $oExcecao){
			//Tratar exceção
		}
	}
}