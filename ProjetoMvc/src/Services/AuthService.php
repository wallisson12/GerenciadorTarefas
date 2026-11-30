<?php

use DAO\DAOFactory;

require_once 'src/DAO/DAOFactory.php';
require_once 'src/Services/UsuarioService.php';
require_once 'src/Utils/Managers/SessionManager.php';

/**
 * Responsavel por centralizar a regra de negocio da autenticacao
 */
class AuthService{

    /** @var UsuarioService $oUsuarioService */
    private $oUsuarioService;

    public function __construct() {
        $this->oUsuarioService = new UsuarioService();
    }

    /**
     * Realiza a autenticacao do usuario
     * 
     * @param string $sUsername
     * @param string $sSenha
     */
    public function autenticar(string $sUsername, string $sSenha){
        if(empty($sUsername) || empty($sSenha)){
            throw new InvalidArgumentException("Login ou senha inválido(s)");
        }

        $oUsuario = $this->oUsuarioService->buscarPorUsername($sUsername);

        if(!password_verify($sSenha,$oUsuario->getSenhaCriptografada())){
            throw new InvalidArgumentException("Usuario ou Senha Inválidos!");
        }

        $this->oUsuarioService->registrarAcessoUsuario($oUsuario->getId());

        SessionManager::iniciarSessao();
        session_regenerate_id(true);
        SessionManager::definir("usuario",$oUsuario);
    }
}