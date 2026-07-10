<?php
require_once __DIR__ . "/controllers/CommandeController.php";

final class Router {
    final static function Run(): void {
        $uri = $_SERVER['REQUEST_URI'];
        $uriAction = explode("?", $uri)[0];
        switch ($uriAction) {
            case '/':
                CommandeController::loadEnAttente();
                break;

            case '/commande-liste':
                CommandeController::loadEnAttente();
                break;

            case '/commande-form':
                CommandeController::form();
                break;

            case '/commande-create':
                CommandeController::create();
                break;

            case '/commande-servie':
                CommandeController::setServie();
                break;

            case '/commande-caisse':
                CommandeController::calc();
                break;

            case '/commande-populaire':
                CommandeController::loadTypePopulaire();
                break;

            default:
                break;
        }
    }
}
Router::Run();