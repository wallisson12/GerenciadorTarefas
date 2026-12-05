<?php

namespace Model\Usuario;

use DAO\DAOFactory;
use Model\Post\PostDAO;
use Model\Card\CardDAO;
use src\Utils\Enums\BooleanEnum;
use PDOException;
use src\config\DataBase;

/**
 * Classe UsuarioEstatisticaDAO
 */
class UsuarioEstatisticaDAO {

    /**
     * Retorna as estatísticas do usuário
     *
     * @param int $iUsuarioId
     * @return array
     */
    public function getByUsuarioId(int $iUsuarioId): array {
        $iQuantidadeCards = $this->getQuantidadeCards($iUsuarioId);
        $iQuantidadePosts = $this->getQuantidadePosts($iUsuarioId);
        $iQuantidadeAcessos = $this->getQuantidadeAcessos($iUsuarioId);

        return [
            'quantidade_cards' => $iQuantidadeCards,
            'quantidade_posts' => $iQuantidadePosts,
            'quantidade_acessos' => $iQuantidadeAcessos
        ];
    }


    /**
     * Retorna a quantidade de cards do usuário
     *
     * @param int $iUsuarioId
     * @return int
     */
    private function getQuantidadeCards(int $iUsuarioId): int {
        $sSql = "SELECT COUNT(*) AS quantidade_cards FROM cards c
                WHERE c.usuario_id = ?";
        $aParam = [$iUsuarioId];

        try{
            $aaCards = DataBase::getInstance()->query($sSql, $aParam);
        }catch(PDOException $oException){
            throw new PDOException("Erro ao buscar a quantidade de cards do usuário");
        }

        return intval($aaCards[0]['quantidade_cards']) ?? 0;
    }

    /**
     * Retorna a quantidade de posts do usuário
     *
     * @param int $iUsuarioId
     * @return int
     */
    private function getQuantidadePosts(int $iUsuarioId): int {
        $sSql = "SELECT COUNT(*) AS quantidade_posts FROM posts p
                    LEFT JOIN cards c ON p.card_id = c.id
                    WHERE c.usuario_id = ?";
        $aParam = [$iUsuarioId];

        try{
            $aaPosts = DataBase::getInstance()->query($sSql, $aParam);
        }catch(PDOException $oException){
            throw new PDOException("Erro ao buscar a quantidade de posts do usuário");
        }

        return intval($aaPosts[0]['quantidade_posts']) ?? 0;
    }

    /**
     * Retorna a quantidade de acessos do usuário
     *
     * @param int $iUsuarioId
     * @return int
     */
    private function getQuantidadeAcessos(int $iUsuarioId): int {
        $sSql = "SELECT quantidade_acessos FROM users WHERE id = ?";
        $aParam = [$iUsuarioId];

        try{
            $aaAcessos = DataBase::getInstance()->query($sSql, $aParam);
        }catch(PDOException $oException){
            throw new PDOException("Erro ao buscar a quantidade de acessos do usuário");
        }

        return intval($aaAcessos[0]['quantidade_acessos']) ?? 0;
    }
}