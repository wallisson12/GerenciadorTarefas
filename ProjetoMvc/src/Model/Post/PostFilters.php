<?php
namespace Model\Post;

/**
 * Classe PostFilters
 */
class PostFilters{

	/** @var int $iIdCard */
	private $iIdCard;

	/** @var string $sTitulo */
	private $sTitulo;

	/** @var string $sConteudo */
	private $sConteudo;



	/*
    * Cria uma instância de filtros do posts a partir de um array de dados
    *
    * @param array $aDados
	*
	* @author Wallisson
	*
    * @return PostFilters
    */
	public static function createFromArray(array $aDados) : PostFilters {
		$oPostFilters = new PostFilters();

		if(!empty($aDados['titulo'])){
			$oPostFilters->sTitulo = $aDados['titulo'];
		}
		if(!empty($aDados['id_card'])){
			$oPostFilters->iIdCard = intval($aDados['id_card']);
		}
		if(!empty($aDados['conteudo'])){
			$oPostFilters->sConteudo = $aDados['conteudo'];
		}

		return $oPostFilters;
	}

	/**
	 * Retorna o Id do card
	 *
	 * @author Wallisson
	 *
	 * @return int|null
	 */
	public function getIdCard(): ?int {
		return $this->iIdCard ?? null;
	}

	/**
	 * Retorna o título do post
	 *
	 * @author Wallisson
	 *
	 * @return string
	 */
	public function getTitulo(): string {
		return $this->sTitulo ?? '';
	}

	/**
	 * Retorna o conteúdo do post
	 *
	 * @author Wallisson
	 *
	 * @return string
	 */
	public function getConteudo(): string {
		return $this->sConteudo ?? '';
	}


}