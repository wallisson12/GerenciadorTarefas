<?php
namespace Model\Post;

use PDOException;
use src\config\DataBase;
use Exception;
use BooleanEnum;
use Model\Post\PostDAOInterface;

require_once 'src/Model/Post/PostFactory.php';
require_once 'src/Model/Post/PostDAOInterface.php';

/**
 * Classe PostDAO
 */
class PostDAO implements PostDAOInterface {


	/**
	 * Responsavel por buscar um post pelo id
	 *
	 * @param int $iPostId
	 * @return Post
	 * @throws Exception
	 */
	public function findById(int $iPostId): Post {
		$sSql = "SELECT * FROM posts pts WHERE pts.id = ?";
		$aParam = [$iPostId];

		try{
			$aPost = DataBase::getInstance()->query($sSql,$aParam);
		}catch(PDOException $oException){
			throw new PDOException("Ocorreu um erro ao buscar o post com id: {$iPostId}");
		}

		if(empty($aPost)){
			throw new Exception("Não existe nemhum post com esse id : {$iPostId}");
		}

		return PostFactory::create($aPost[0]);
	}

	/**
	 * Responsavel por buscar posts com filtros
	 *
	 * @param PostFilters $oPostFilters
	 * @return array
	 */
	public function findByFilters(PostFilters $oPostFilters): array{
		$sSql = "SELECT * FROM posts pts
				WHERE pts.deletado = ?";

		$aParam = [BooleanEnum::NAO];

		if(!empty($oPostFilters->getTitulo())){
			$sSql .= " AND pts.titulo LIKE ?";
			$aParam[] = "%{$oPostFilters->getTitulo()}%";
		}

		if(!empty($oPostFilters->getConteudo())){
			$sSql .= " AND pts.conteudo LIKE ?";
			$aParam[] = "%{$oPostFilters->getConteudo()}%";
		}

		if(!empty($oPostFilters->getIdCard())){
			$sSql .= " AND pts.card_id = ?";
			$aParam[] = $oPostFilters->getIdCard();
		}

		$sSql .= " ORDER BY pts.id DESC";

		try{
			$aaPosts = DataBase::getInstance()->query($sSql,$aParam);
		}catch(PDOException $oException){
			throw new PDOException("Ocorreu um erro ao buscar os posts: {$oException->getMessage()}");
		}

		$aoPosts = [];

		foreach($aaPosts as $aPost){
			$aoPosts[] = PostFactory::create($aPost);
		}

		return $aoPosts;
	}

	/**
	 * Responsavel por cadastrar um post
	 *
	 * @param Post $oPost
	 * @throws Exception
	 */
	public function cadastrar(Post $oPost): void {
		$sSql = "INSERT INTO 
		posts (
			titulo, 
			conteudo, 
			card_id
		) 
		VALUES (?, ?, ?)";

		$aParam = [
			$oPost->getTitulo(), 
			$oPost->getConteudo(), 
			$oPost->getCardId()
		];
		
		try{
			DataBase::getInstance()->execute($sSql,$aParam);
		}catch(PDOException $oExcecao){
			throw new PDOException("Ocorreu um erro ao cadastrar o post: {$oExcecao->getMessage()}");
		}
	}

	/**
	 * Responsavel por atualizar um post
	 *
	 * @param Post $oPost
	 * @throws Exception
	 */
	public function atualizar(Post $oPost): void {
		$sSql = "UPDATE posts pts
				SET pts.titulo = ?,
					pts.conteudo = ?,
					pts.card_id = ?
				WHERE pts.id = ?";

		$aParam = [
			$oPost->getTitulo(),
			$oPost->getConteudo(),
			$oPost->getCardId(),
			$oPost->getId()
		];

		try{
			DataBase::getInstance()->execute($sSql,$aParam);
		}catch(PDOException $oExcecao){
			throw new PDOException("Ocorreu um erro ao atualizar o post: {$oExcecao->getMessage()}");
		}
	}

	/**
	 * Responsavel por deletar logicamente um post
	 *
	 * @param Post $oPost
	 * @throws Exception
	 */
	public function deletar(Post $oPost): void {
		$sSql = "UPDATE posts pts
					SET pts.deletado = ?
				WHERE pts.id = ?";

		$aParam = [
			$oPost->getDeletado(), 
			$oPost->getId()
		];
		
		try{
			DataBase::getInstance()->execute($sSql,$aParam);
		}catch(PDOException $oExcecao){
			throw new PDOException("Ocorreu um erro ao deletar o post: {$oExcecao->getMessage()}");
		}
	}

}