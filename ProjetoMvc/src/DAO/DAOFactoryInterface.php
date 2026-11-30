<?php
namespace DAO;

use Model\Usuario\UsuarioDAO;
use Model\Post\PostDAO;
use Model\Card\CardDAO;
use Model\Usuario\UsuarioEstatisticaDAO;

interface DAOFactoryInterface{

    /**
     * Retorna a instancia de UsuarioDAO
     */
    public function getUsuarioDAO(): UsuarioDAO;

    /**
     * Retorna a instancia de PostDAO
     */
    public function getPostDAO() : PostDAO;

    /**
     * Retorna a instancia de CardDAO
     */
    public function getCardDAO() : CardDAO;

    /**
     * Retorna a instancia de UsuarioEstatisticaDAO
     */
    public function getUsuarioEstatisticaDAO() : UsuarioEstatisticaDAO;
}