<?php

namespace Model\Card;

/**
 * Classe CardFilters
 */
class CardFilters {
 
    /** @var string $sTitulo */
    private $sTitulo;

    /** @var int $iUsuarioId */
    private $iUsuarioId;

    /**
     * Cria uma instancia de filtros de card
     * @param array $aDados
     * @return CardFilters
     */
    public static function createFromArray(array $aDados): CardFilters{
        $oCardFilters = new CardFilters();

        if(!empty($aDados['titulo'])){
            $oCardFilters->sTitulo = $aDados['titulo'];
        }

        if(!empty($aDados['usuario_id'])){
            $oCardFilters->iUsuarioId = intval($aDados['usuario_id']);
        }

        return $oCardFilters;
    }

    /**
     * Retorna o título do card
     * @return string|null
     */
    public function getTitulo(): ?string {
        return $this->sTitulo;
    }


    /**
     * Retorna o ID do usuário
     * @return int|null
     */
    public function getUsuarioId(): ?int {
        return $this->iUsuarioId;
    }

    /**
     * Define o ID do usuário proprietário dos cards.
     *
     * @param int $iUsuarioId
     * @return void
     */
    public function setUsuarioId(int $iUsuarioId): void {
        $this->iUsuarioId = $iUsuarioId;
    }

}