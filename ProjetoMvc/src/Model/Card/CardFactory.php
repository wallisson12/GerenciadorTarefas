<?php

namespace Model\Card;

/**
 * Classe CardFactory
 */
class CardFactory {

    /**
     * Responsavel por criar uma instância de Card a partir de um array de dados
     * 
     * @author Wallisson
     * @param array $aDados
     * @return Card
     */
    public static function create(array $aDados): Card {
        $oCard = new Card(
                $aDados['titulo'],
                (int)$aDados['usuario_id']
            );

        if(!empty($aDados['id'])){
            $oCard->setId((int)$aDados['id']);
        }

        return $oCard;
    }

}
