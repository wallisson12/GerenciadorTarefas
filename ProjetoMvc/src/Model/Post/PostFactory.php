<?php
namespace Model\Post;

use DAO\DAOFactory;
use Model\Post\Post;
use Model\Usuario\Usuario;
use src\config\DataBase;

/**
 * Classe PostFactory
 */
class PostFactory {


    /*
    * Cria uma nova instância de Post
    *
    * @author Wallisson
    * 
    * @param string $sTitulo
    * @return Post
    *
    * @throws Exception
    * 
    * @since 1.0.0 - Definição do versionamento da função
    */
    public static function create(array $aDados): Post {
		$oCard = DAOFactory::getDAOFactory()->getCardDAO()->findById($aDados['card_id']);

        $oPost = new Post(
            $aDados['titulo'],
	        $oCard
        );

        if(!empty($aDados['id'])){
            $oPost->setId($aDados['id']);
        }

        if(!empty($aDados['conteudo'])){
            $oPost->setConteudo($aDados['conteudo']);
        }

        return $oPost;
    }
}