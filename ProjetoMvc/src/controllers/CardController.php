<?php

namespace src\controllers;

use Exception;
use Mensagens;
use CardService;
use SessionManager;
use View;
use Model\Card\CardFilters;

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
	 * @return void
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

	/**
	 * Responsavel por carregar a modal de edicao do card
	 * 
	 * @param array $aDados
	 * @return void
	 */
	public function abrirModalEditarCard(array $aDados = []) : void {
		try{
			$oCard = $this->oCardService->getCard($aDados);
			$oView = new View("src/public/view/card/include/modal_editar_card.php");
			$oView->adicionarDado("oCard", $oCard);
			$oView->render();
		}catch (Exception $oExcecao){
			Mensagens::error($oExcecao->getMessage());
		}
	}


	/**
	 * Responsavel por listar os cards por requisicao ajax
	 * 
	 * @param array $aDados
	 * @return void
	 */
	public function listarAjax(array $aDados = []) : void {
		try{
			$oUsuario = SessionManager::obter("usuario");
			if(!$oUsuario instanceof \Model\Usuario\Usuario){
				throw new Exception("Usuário autenticado não encontrado na sessão");
			}
			$aDados['usuario_id'] = $oUsuario->getId();
			$oCardFilters = CardFilters::createFromArray($aDados);
			$aoCards = $this->oCardService->listarCards($oCardFilters);
			$oView = new View("src/public/view/card/listarCards.php");
			$oView->adicionarDado("aoCards", $aoCards);
			$oView->render();
		}catch(Exception $oExcecao){
			http_response_code(500);
			echo "Não foi possível carregar os cards.";
		}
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

	/**
	 * Responsavel por atualizar um card
	 * 
	 * @param array $aDados
	 * @return void
	 */
	public function atualizar(array $aDados = []) : void {
		try {
			$this->oCardService->atualizarCard($aDados);
			Mensagens::success("Card atualizado com sucesso!");
			header('Location: /home/index');
		}catch (Exception $oExcecao){
			Mensagens::error($oExcecao->getMessage());
			header('Location: /home/index');
		}
	}

	/**
	 * Responsavel por deletar um card
	 * 
	 * @param array $aDados
	 * @return void
	 */
	public function deletar(array $aDados = []) : void {
		try {
			$this->oCardService->deletarCard($aDados);
			Mensagens::success("Card deletado com sucesso!");
			header('Location: /home/index');
		}catch (Exception $oExcecao){
			Mensagens::error($oExcecao->getMessage());
			header('Location: /home/index');
		}
	}
}