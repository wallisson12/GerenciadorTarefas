<?php
namespace Model\Post;

require_once 'src/Model/Post/Post.php';

/**
 * Classe PostFactory
 */
class PostFactory {


    /*
    * Cria uma nova instância de Post
    *
    * @author Wallisson
    * 
    * @param array $aDados
    * @return Post
    *
    * @throws Exception
    * 
    * @since 1.0.0 - Definição do versionamento da função
    */
    public static function create(array $aDados): Post {
        $oPost = new Post(
            $aDados['titulo'],
            (int) $aDados['card_id']
        );

        if(isset($aDados['id'])){
            $oPost->setId((int) $aDados['id']);
        }

        if(array_key_exists('conteudo', $aDados)){
            $oPost->setConteudo($aDados['conteudo']);
        }

        return $oPost;
    }
}