<?php

namespace src\Services;

use DAO\DAOFactory;
use Model\Post\PostDAO;
use Model\Post\Post;
use Model\Post\PostFactory;
use InvalidArgumentException;
use Exception;

/**
 * Classe PostService
 */
class PostService{

    /** @var PostDAO $oPostDAO */
    private $oPostDAO;

    /**
     * Construtor
     */
    public function __construct() {
        $this->oPostDAO = DAOFactory::getDAOFactory()->getPostDAO();
    }

    /**
     * Responsavel por obter um post pelo ID
     * 
     * @param array $aDados
     * @return Post
     */
    public function getPost(string $sIdPost) : Post {
        if(empty($sIdPost)){
            throw new InvalidArgumentException("ID do post não informado");
        }

        $oPost = $this->oPostDAO->findById((int)$sIdPost);
        return $oPost;
    }


    /**
     * Responsavel por cadastrar um novo post
     * 
     * @param array $aDados
     * @return void
     */
    private function validarDados(array $aDados = []) : void{
        $aCamposObrigatorios = [
            'titulo' => 'Titulo obrigatório',
            'card_id' => 'ID do card obrigatório'
        ];

        foreach($aCamposObrigatorios as $sCampos => $sMensagem){
            if(empty($aDados[$sCampos]) || !isset($aDados[$sCampos])){
                throw new InvalidArgumentException($sMensagem);
            }
        }
    }

    /**
     * Responsavel por atualizar um post existente
     * 
     * @param array $aDados
     * @return void
     */
    private function validarDadosEdicao(array $aDados = []) : void{
        $aCamposObrigatorios = [
            'titulo' => 'Titulo obrigatório',
            'card_id' => 'ID do card obrigatório',
            'id' => 'ID do post obrigatório'
        ];

        foreach($aCamposObrigatorios as $sCampos => $sMensagem){
            if(empty($aDados[$sCampos]) || !isset($aDados[$sCampos])){
                throw new InvalidArgumentException($sMensagem);
            }
        }
    }

    /**
     * Responsavel por cadastrar um novo post
     * 
     * @param array $aDados
     * @return void
     */
    public function cadastrarNovoPost(array $aDados = []): void {
        if(!isset($aDados['cadastrarPost'])){
            header('Location: /home/index');
            exit();
        }

        $this->validarDados($aDados);
        $oPost = PostFactory::create($aDados);
        $oPost->cadastrar();
    }


    /**
     * Responsavel por atualizar um post existente
     * 
     * @param array $aDados
     * @return void
     */

    public function atualizarPost(array $aDados = []): void {
        $this->validarDadosEdicao($aDados);
        $oPost = PostFactory::create($aDados);
        $oPost->atualizar();
    }


    /**
     * Responsavel por deletar um post existente
     * 
     * @param array $aDados
     * @return void
     */
    public function deletarPost(array $aDados = []): void {
        if(!isset($aDados['id'])){
            throw new InvalidArgumentException("ID do post não informado");
        }
        $oPost = $this->getPost($aDados['id']);
        $oPost->deletar();
    }

    /**
     * Responsavel por atualizar o card de um post
     * 
     * @param array $aDados
     * @return void
     */
    public function atualizarCardPost(array $aDados = []) : void {
        if(!isset($aDados['id']) || !isset($aDados['card_id'])){
            throw new InvalidArgumentException("ID do post ou ID do card não informado");
        }

        $oPost = $this->getPost($aDados['id']);
        $oPost->setCardId((int)$aDados['card_id']);
        $oPost->atualizar();
    }
}
