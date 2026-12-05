<?php

namespace src\controllers;

use Exception;
use src\helpers\Mensagens;
use src\Services\CardService;
use src\Services\PostService;
use src\Utils\CarregarViews\View;

/**
 * Classe PostController
 */
class PostController{

    /** @var PostService $oPostService */
    private $oPostService;

    /**
     * Construtor
     */
    public function __construct(){
        $this->oPostService = new PostService();
    }

	/**
	 * Responsavel por carregar a modal de cadastro de post
	 * 
	 * @param array $aDados
	 * @return void
	 */
	public function abrirModalCadastrarPost(array $aDados = []) : void {
		try{
			$oView = new View("src/public/view/post/include/modal_cadastrar_post.php");
			$oView->adicionarDado("iCardId", $aDados['card_id'] ?? null);
			$oView->render();
		}catch(Exception $oExcecao){
			Mensagens::error($oExcecao->getMessage());
		}
	}


	/**
	 * Responsavel por carregar a modal de edicao do post
	 * 
	 * @param array $aDados
	 * @return void
	 */
	public function abrirModalEditarPost(array $aDados = []) : void {
		try{
			$oPost = $this->oPostService->getPost($aDados['post_id']);
			$oView = new View("src/public/view/post/include/modal_editar_post.php");
			$oView->adicionarDado("oPost", $oPost);
			$oView->render();
		}catch(Exception $oExcecao){
			Mensagens::error($oExcecao->getMessage());
		}
	}



	/**
	 * Responsavel por cadastrar um novo post
	 * 
	 * @param array $aDados
	 * @return void
	 */
	public function cadastrar(array $aDados = []) : void {
		try{
			$this->oPostService->cadastrarNovoPost($aDados);
			Mensagens::success("Post cadastrado com sucesso!");
			header('Location: /home/index');
		}catch(Exception $oExcecao){
			Mensagens::error($oExcecao->getMessage());
			header('Location: /home/index');
		}
	}

	/**
	 * Responsavel por atualizar um post
	 * 
	 * @param array $aDados
	 * @return void
	 */
	public function atualizar(array $aDados = []) : void {
		try{
			$this->oPostService->atualizarPost($aDados);
			Mensagens::success("Post atualizado com sucesso!");
			header('Location: /home/index');
		}catch(Exception $oExcecao){
			Mensagens::error($oExcecao->getMessage());
			header('Location: /home/index');
		}
	}

	/**
	 * Responsavel por deletar um post existente
	 * 
	 * @param array $aDados
	 * @return void
	 */
	public function deletar(array $aDados = []) : void {
		try{
			$this->oPostService->deletarPost($aDados);
			Mensagens::success("Post deletado com sucesso!");
			header('Location: /home/index');
		}catch(Exception $oExcecao){
			Mensagens::error($oExcecao->getMessage());
			header('Location: /home/index');
		}
	}


	/**
	 * Responsavel por atualizar o card de um post
	 * 
	 * @param array $aDados
	 * @return void
	 */
	public function atualizarCardPost(array $aDados = []) : void {
		try{
			$this->oPostService->atualizarCardPost($aDados);
		}catch(Exception $oExcecao){
			Mensagens::error($oExcecao->getMessage());
			http_response_code(500);
			echo "Não foi possível atualizar o card do post.";
		}
	}
}