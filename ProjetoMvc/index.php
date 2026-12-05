<?php
use src\config\Router;
use src\Utils\Managers\SessionManager;

require_once __DIR__ . '/vendor/autoload.php';

SessionManager::iniciarSessao();
$aDados = array_merge($_POST,$_GET);
Router::rotear($aDados);
?>