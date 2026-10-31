<?php

namespace Model\Card;

use Model\Card\Card;
use Model\Card\CardFilters;
use PDOException;
use src\config\DataBase;
use Model\Card\CardDAOInterface;

require_once 'src/Model/Card/Card.php';
require_once 'src/Model/Card/CardFilters.php';
require_once 'src/Model/Card/CardDAOInterface.php';

class CardDAO implements CardDAOInterface {

	public function findById(int $id): Card {
		// TODO: Implement findById() method.
		return new Card("Título do Card", 1);
	}

	public function findByFilters(CardFilters $oCardFilters): array {
		// TODO: Implement findByFilters() method.
		return [];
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
		}catch(\PDOException $oExcecao){
			throw new \PDOException("Ocorreu um erro ao cadastrar o card: {$oExcecao->getMessage()}");
		}
	}

	public function atualizar(Card $oCard): void {
		// TODO: Implement atualizar() method.
	}

	public function deletar(Card $oCard): void {
		// TODO: Implement deletar() method.
	}
}