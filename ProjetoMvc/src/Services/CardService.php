<?php

use DAO\DAOFactory;
use Model\Card\CardFactory;
use Model\Card\CardFilters;
use Model\Card\Card;

require_once 'src/DAO/DAOFactory.php';
require_once 'src/Model/Card/Card.php';

/*
 * Classe CardService
 */
class CardService {

    /** @var CardDAO $oCardDAO */
    private $oCardDAO;

    public function __construct(){
        $this->oCardDAO = DAOFactory::getDAOFactory()->getCardDAO();
    }


    /**
     * Responsavel por cadastrar um novo card
     *
     * @param array $aDados
     * @return void
     */
    public function cadastrarNovoCard(array $aDados = []) : void{
        if(!isset($aDados['cadastrarCard'])){
            header('Location: /home/index');
            exit();
        }
        $this->validarDados($aDados);
        $oCard = CardFactory::create($aDados);
        $oCard->cadastrar();
    }

    /**
     * Responsavel por validar os dados de cadastro do card
     *
     * @param array $aDados
     * @return void
     */
    private function validarDados(array $aDados = []) : void{
        $aCamposObrigatorios = [
            'titulo' => 'Titulo obrigatório',
            'usuario_id' => 'ID do usuário obrigatório'
        ];

        foreach($aCamposObrigatorios as $sCampo => $sMensagem){
            if(empty($aDados[$sCampo]) || !isset($aDados[$sCampo])){
                throw new InvalidArgumentException($sMensagem);
            }
        }

    }

    /**
     * Responsavel por validar os dados de edicao do card
     *
     * @param array $aDados
     * @return void
     */
    private function validarDadosEdicao(array $aDados = []) : void{
        $aCamposObrigatorios = [
            'id' => 'ID do card obrigatório',
            'titulo' => 'Titulo obrigatório',
            'usuario_id' => 'ID do usuário obrigatório'
        ];

        foreach($aCamposObrigatorios as $sCampo => $sMensagem){
            if(empty($aDados[$sCampo])){
                throw new InvalidArgumentException($sMensagem);
            }
        }

    }

    /**
     * Responsavel por buscar um card
     * 
     * @param array $aDados
     * @return Card
     */
    public function getCard($aDados) : Card {
        if(empty($aDados['id'])){
            throw new InvalidArgumentException("ID do card não fornecido");
        }
        $oCard = $this->oCardDAO->findById((int)$aDados['id']);
        return $oCard;
    }

    /**
     * Responsavel por retornar a lista de cards com posts
     * 
     * @param int $iUsuarioId
     * @return array
     */
    public function listarCards(int $iUsuarioId) : array {
        $aoCards =  $this->oCardDAO->listarCardsPorUsuario($iUsuarioId);
        return $aoCards;
    }


    /**
     * Responsavel por atualizar um card
     * 
     * @param array $aDados
     * @return void
     */
    public function atualizarCard(array $aDados = []) : void {
        $this->validarDadosEdicao($aDados);
        $oCard = CardFactory::create($aDados);
        $oCard->atualizar();
    }


    /**
     * Responsavel por deletar um card
     * 
     * @param array $aDados
     * @return void
     */
    public function deletarCard(array $aDados) : void {
       $iId = $aDados['id'] ?? '';
        if(empty($iId)){
            throw new InvalidArgumentException("ID do card inválido: {$iId}");
        }
        $oCard = $this->oCardDAO->findById((int)$iId);
        $oCard->deletar();
    }

}