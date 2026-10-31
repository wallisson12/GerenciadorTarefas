<?php

use DAO\DAOFactory;
use Model\Card\CardFactory;

require_once 'src/DAO/DAOFactory.php';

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
        $this->validarDadosCadastro($aDados);
        $oCard = CardFactory::create($aDados);
        $oCard->cadastrar();
    }

    /**
     * Responsavel por validar os dados de cadastro do card
     *
     * @param array $aDados
     * @return void
     */
    private function validarDadosCadastro(array $aDados = []) : void{
        if(!isset($aDados['cadastrarCard'])){
            header('Location: /home/index');
            exit();
        }

        $aCamposObrigatorios = [
            'titulo' => 'Titulo obrigatório',
            'usuario_id' => 'ID do usuário obrigatório'
        ];

        foreach($aCamposObrigatorios as $sCampo => $sMensagem){
            if(empty($aDados[$sCampo])){
                throw new InvalidArgumentException($sMensagem);
            }
        }

    }

}