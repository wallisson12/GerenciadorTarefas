<?php

namespace Model\Card;

use DAO\DAOFactory;
use Model\Card\CardDAO;
use BooleanEnum;

require_once 'src/DAO/DAOFactory.php';
require_once 'src/Model/Card/CardDAO.php';

/**
 * Classe Card
 */
class Card {

	/* @var int $iId */
	private $iIdCard;

	/* @var string $sTitulo */
	private $sTitulo;

	/* @var array $aPosts */
	private $aPosts;

	/* @var int $iUsuarioId */
	private $iUsuarioId;

	/* @var int $iDeletado */
	private $iDeletado;

	/**
	 * Construtor
	 *
	 * @param string $sTitulo
	 * @param int $iUsuarioId
	 */
	public function __construct(string $sTitulo, int $iUsuarioId) {
		$this->sTitulo = $sTitulo;
		$this->iUsuarioId = $iUsuarioId;
		$this->aPosts = [];
		$this->iDeletado = BooleanEnum::NAO;
	}


	/**
	 * Retorna o ID do card
	 *
	 * @return int|null
	 */
	public function getId(): ?int {
		return $this->iIdCard;
	}

	/**
	 * Define o ID do card
	 *
	 * @param int $iIdCard
	 * @return void
	 */
	public function setId(int $iIdCard): void {
		$this->iIdCard = $iIdCard;
	}


	/**
	 * Retorna o título do card
	 *
	 * @return string
	 */
	public function getTitulo(): string {
		return $this->sTitulo;
	}

	/**
	 * Define o título do card
	 *
	 * @param string $sTitulo
	 * @return void
	 */
	public function setTitulo(string $sTitulo): void {
		$this->sTitulo = $sTitulo;
	}

	/**
	 * Retorna o ID do usuário dono do card
	 *
	 * @return int
	 */
	public function getUsuarioId(): int {
		return $this->iUsuarioId;
	}

	/**
	 * Retorna se o card está marcado como deletado
	 *
	 * @return int
	 */
	public function getDeletado(): int {
		return $this->iDeletado;
	}

	/**
	 * Retorna os posts do card
	 *
	 * @return array
	 */
	public function getPosts(): array {
		return $this->aPosts;
	}

	/**
	 * Define os posts do card
	 *
	 * @param array $aPosts
	 * @return void
	 */
	public function setListaPosts(array $aPosts) : void {
		$this->aPosts = $aPosts;
	}


	/**
	 * Responsavel por cadastrar o card
	 */
	public function cadastrar(): void {
		DAOFactory::getDAOFactory()->getCardDAO()->cadastrar($this);
	}

	/**
	 * Responsavel por atualizar o card
	 */
	public function atualizar(): void{
		DAOFactory::getDAOFactory()->getCardDAO()->atualizar($this);
	}

	/**
	 * Responsavel por deletar o card
	 */
	public function deletar(): void{
		$this->iDeletado = BooleanEnum::SIM;
		DAOFactory::getDAOFactory()->getCardDAO()->deletar($this);
	}

}