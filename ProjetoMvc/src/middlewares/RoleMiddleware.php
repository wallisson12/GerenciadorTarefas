<?php

namespace src\middlewares;

use Model\Usuario\TipoUsuarioEnum;
use src\controllers\ForbiddenController;
use src\Utils\Managers\SessionManager;

class RoleMiddleware{


    /**
     * Responsavel por proteger a rota do usuario de acordo com o tipo de usuario
     *  
     * @param int $iTipoUsuario
     * @return void
     */
    public static function handle(int $iTipoUsuario): void {
        $oUsuario = SessionManager::obter("usuario");
        if($oUsuario->getTipoUsuario() !== $iTipoUsuario){
            http_response_code(403);
            $oController = new ForbiddenController();
            $oController->index();
            exit();
        }
    }
}