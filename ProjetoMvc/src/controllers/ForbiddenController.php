<?php
namespace src\controllers;

use View;

require_once 'src/Utils/CarregarViews/View.php';

class ForbiddenController {

    /**
     * Exibe a página de acesso negado.
     *
     * @return void
     */
    public function index(): void {
        $oView = new View(__DIR__ . '/../public/view/forbidden/access_denied.php');
        $oView->render();
    }
}
