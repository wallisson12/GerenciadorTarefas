<?php

namespace Model\Card;

use Model\Card\Card;
use Model\Card\CardFilters;
use PDOException;
use src\config\DataBase;
use Model\Card\CardDAOInterface;
use BooleanEnum;

require_once 'src/Model/Card/Card.php';
require_once 'src/Model/Card/CardFilters.php';
require_once 'src/Model/Card/CardDAOInterface.php';
require_once 'src/Model/Card/CardFactory.php';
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

	public function finAllPostsByCardId(int $id): array {
		// TODO: Implement finAllPostsByCardId() method.
		return [];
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