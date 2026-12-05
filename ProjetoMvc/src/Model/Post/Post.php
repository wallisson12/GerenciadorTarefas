<?php
namespace Model\Post;

use DAO\DAOFactory;
use Model\Usuario\Usuario;
use src\Utils\Enums\BooleanEnum;

/**
 * Classe Post
 */
class Post {

    /** @var int $iPostId */
    private $iPostId;

    /** @var string $sTitulo */
    private $sTitulo;

    /** @var string $sConteudo */
    private $sConteudo;

    /** @var int $iCardId */
    private $iCardId;

    /** @var int $iDeletado */
    private $iDeletado;

    /*
    * Construtor
    *
    * @author Wallisson
    * 
    * @param string $sTitulo
    * @param int $iCardId
    * @return void
    *
    * @throws Exception
    * 
    * @since 1.0.0 - Definição do versionamento da função
    */
    public function __construct(string $sTitulo, int $iCardId) {
        $this->sTitulo = $sTitulo;
        $this->iCardId = $iCardId;
        $this->iDeletado = BooleanEnum::NAO;
    }
    

    /*
    * Retorna o ID do post
    *
    * @author Wallisson
    * 
    * @return int|null
    *
    * @throws Exception
    * 
    * @since 1.0.0 - Definição do versionamento da função
    */
    public function getId(): ?int {
        return $this->iPostId;
    }


    /*
    * Retorna o título do post
    *
    * @author Wallisson
    * 
    * @return string
    *
    * @throws Exception
    * 
    * @since 1.0.0 - Definição do versionamento da função
    */
    public function getTitulo(): string {
        return $this->sTitulo ?? '';
    }

    /*
    * Retorna o conteúdo do post
    *
    * @author Wallisson
    * 
    * @return string
    *
    * @throws Exception
    * 
    * @since 1.0.0 - Definição do versionamento da função
    */
    public function getConteudo(): string {
        return $this->sConteudo ?? '';
    }


    /**
     * Retorna o ID do card associado ao post
     *
     * @return int
     */
    public function getCardId(): int {
        return $this->iCardId;
    }

    /**
     * Define o ID do card associado ao post
     *
     * @param int $iCardId
     * @return void
     */
    public function setCardId(int $iCardId): void {
        $this->iCardId = $iCardId;
    }

    /*
    * Retorna se o post está marcado como deletado
    *
    * @author Wallisson
    * 
    * @return int
    *
    * @throws Exception
    * 
    * @since 1.0.0 - Definição do versionamento da função
    */
    public function getDeletado(): int {
        return $this->iDeletado;
    }

    /*
    * Define o ID do post
    *
    * @author Wallisson
    * 
    * @param int $iId
    * @return void
    *
    * @throws Exception
    * 
    * @since 1.0.0 - Definição do versionamento da função
    */
    public function setId(int $iId): void {
        $this->iPostId = $iId;
    }

    /*
    * Define o título do post
    *
    * @author Wallisson
    * 
    * @param string $sTitulo
    * @return void
    *
    * @throws Exception
    * 
    * @since 1.0.0 - Definição do versionamento da função
    */
    public function setTitulo(string $sTitulo) : void {
        $this->sTitulo = $sTitulo;
    }

    /*
    * Define o conteúdo do post
    *
    * @author Wallisson
    * 
    * @param string $sConteudo
    * @return void
    *
    * @throws Exception
    * 
    * @since 1.0.0 - Definição do versionamento da função
    */
    public function setConteudo(string $sConteudo) : void {
        $this->sConteudo = $sConteudo;
    }

    /**
     * Cadastra o post
     * 
     * @return void
     */
	public function cadastrar(): void {
        DaoFactory::getDAOFactory()->getPostDAO()->cadastrar($this);
	}

    /**
     * Atualiza o post
     * 
     * @return void
     */
	public function atualizar(): void {
        DaoFactory::getDAOFactory()->getPostDAO()->atualizar($this);
	}

    /**
     * Deleta o post
     * 
     * @return void
     */
	public function deletar(): void {
        $this->iDeletado = BooleanEnum::SIM;
        DAOFactory::getDAOFactory()->getPostDAO()->deletar($this);
	}

}