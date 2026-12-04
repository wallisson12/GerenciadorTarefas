<?php

namespace Model\Card;

use Model\Card\Card;
use Model\Card\CardFilters;
use PDOException;
use src\config\DataBase;
use Model\Card\CardDAOInterface;
use BooleanEnum;
use Model\Post\PostFactory;

require_once 'src/Model/Card/Card.php';
require_once 'src/Model/Card/CardFilters.php';
require_once 'src/Model/Card/CardDAOInterface.php';
require_once 'src/Model/Card/CardFactory.php';
require_once 'src/Model/Post/PostFactory.php';
require_once 'src/Utils/Enums/BooleanEnum.php';

class CardDAO implements CardDAOInterface {


	/**
	 * Responsavel por buscar um card pelo seu ID
	 *
	 * @param int $iId
	 * @return Card
	 */
	public function findById(int $iId): Card {
		$sSql = "SELECT *
				 FROM cards c
				 WHERE c.id = ? AND c.deletado = ?
				 LIMIT 1";

		$aParam = [$iId, BooleanEnum::NAO];

		try{
			$aaCards = DataBase::getInstance()->query($sSql, $aParam);	
		}catch(PDOException $oException){
			throw new PDOException("Erro ao buscar o card pelo ID");
		}			


		if(empty($aaCards)){
			throw new \Exception("Card não encontrado");
		}

		return CardFactory::create($aaCards[0]);
	}

	/**
	 * Responsavel por buscar os cards de acordo com os filtros fornecidos
	 * 
	 * @param CardFilters $oCardFilters
	 * @return array
	 */
	public function findByFilters(CardFilters $oCardFilters): array {
		$sSql = "SELECT * FROM cards c WHERE c.deletado = ?";
		$aParam = [BooleanEnum::NAO];

		if(!empty($oCardFilters->getTitulo())){
			$sSql .= " AND c.titulo LIKE ?";
			$aParam[] = "%{$oCardFilters->getTitulo()}%";
		}

		if(!is_null($oCardFilters->getUsuarioId())){
			$sSql .= " AND c.usuario_id = ?";
			$aParam[] = $oCardFilters->getUsuarioId();
		}

		$sSql .= " ORDER BY c.id DESC";

		try{
			$aaCards = DataBase::getInstance()->query($sSql, $aParam);
		}catch(PDOException $oException){
			throw new PDOException("Ocorreu um erro ao buscar os cards: {$oException->getMessage()}");
		}

		$aoCards = [];
		foreach($aaCards as $aCard){
			$aoCards[] = CardFactory::create($aCard);
		}

		return $aoCards;

	}

	/**
	 * Responsavel por buscar todos os cards de um usuário pelo seu ID
	 *
	 * @param int $iIdUsuario
	 * @return array
	 */
	public function listarCardsPorUsuario(int $iIdUsuario) : array{
		$sSql = "SELECT
					c.id,
					c.titulo,
					c.usuario_id,
					p.id AS post_id,
					p.titulo AS post_titulo,
					p.conteudo AS post_conteudo
				 FROM cards c
				 LEFT JOIN posts p ON c.id = p.card_id
					AND p.deletado = ?
				 WHERE c.usuario_id = ? AND c.deletado = ?
				 ORDER BY c.id DESC, p.id DESC";

		$aParam = [BooleanEnum::NAO, $iIdUsuario, BooleanEnum::NAO];

		try{
			$aaLinhas = DataBase::getInstance()->query($sSql, $aParam);
		}catch(PDOException $oException){
			throw new PDOException("Ocorreu um erro ao buscar os cards do usuário: {$oException->getMessage()}");
		}

		$aoCards = [];

		foreach($aaLinhas as $aLinha){
			$iCardId = (int) $aLinha['id'];

			//Card
			if(!isset($aoCards[$iCardId])){
				$aoCards[$iCardId] = CardFactory::create([
					'id' => $aLinha['id'],
					'titulo' => $aLinha['titulo'],
					'usuario_id' => $aLinha['usuario_id']
				]);
			}

			//Post
			if(!is_null($aLinha['post_id'])){
				$oPost = PostFactory::create([
					'id' => $aLinha['post_id'],
					'titulo' => $aLinha['post_titulo'],
					'conteudo' => $aLinha['post_conteudo'],
					'card_id' => $iCardId
				]);

				$aPosts = $aoCards[$iCardId]->getPosts();
				$aPosts[] = $oPost;
				$aoCards[$iCardId]->setListaPosts($aPosts);
			}
		}

		return array_values($aoCards);

	}


	/**
	 * Responsavel por cadastrar um card no banco de dados
	 * 
	 * @param Card $oCard
	 * @return void
	 */
	public function cadastrar(Card $oCard): void {
		$sSql = "INSERT INTO cards (titulo, usuario_id, deletado) 
				VALUES (?, ?, ?)";
		$aParam = [
			$oCard->getTitulo(), 
			$oCard->getUsuarioId(), 
			$oCard->getDeletado()
		];

		try{
			DataBase::getInstance()->execute($sSql,$aParam);
		}catch(PDOException $oExcecao){
			throw new PDOException("Ocorreu um erro ao cadastrar o card: {$oExcecao->getMessage()}");
		}
	}

	/**
	 * Responsavel por atualizar um card
	 * 
	 * @param Card $oCard
	 * @return void
	 */
	public function atualizar(Card $oCard): void {
		$sSql = "UPDATE cards c 
					SET c.titulo = ?, c.usuario_id = ? 
				WHERE c.id = ?";
		$aParam = [
			$oCard->getTitulo(),
			$oCard->getUsuarioId(),
			$oCard->getId()
		];
		
		try{
			DataBase::getInstance()->execute($sSql,$aParam);
		}catch(PDOException $oExcecao){
			throw new PDOException("Ocorreu um erro ao atualizar o card: {$oExcecao->getMessage()}");
		}
	}


	/**
	 * Responsavel por deletar um card
	 * 
	 * @param Card $oCard
	 * @return void
	 */
	public function deletar(Card $oCard): void {
		$sSql = "UPDATE cards c SET c.deletado = ? WHERE c.id = ?";
		$aParam = [
			BooleanEnum::SIM,
			$oCard->getId()
		];

		try{
			DataBase::getInstance()->execute($sSql,$aParam);
		}catch(PDOException $oExcecao){
			throw new PDOException("Ocorreu um erro ao deletar o card: {$oExcecao->getMessage()}");
		}
	}

}