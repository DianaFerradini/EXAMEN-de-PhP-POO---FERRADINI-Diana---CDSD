<?php
require_once dirname(__DIR__)."/models/entity/type_plat_enum.php";
require_once dirname(__DIR__)."/models/entity/statut_enum.php";
require_once dirname(__DIR__)."/models/entity/CommandeEntity.php";
require_once dirname(__DIR__)."/models/CommandeModel.php";
final class CommandeController {
    private function __construct() {}

    public static function form(): void {
        require_once dirname(__DIR__)."/views/web/form.php";
    }

    public static function create(): void {
        //Récupérer les données
        $nom_table = trim($_POST['nom_table'] ?? '');
        $nom_plat = trim($_POST['nom_plat'] ?? '');
        $quantite = (int)trim($_POST['quantite'] ?? 0);
        $type_plat = type_plat_enum::tryFrom($_POST['type_plat'] ?? '');
        //Vérifier les données
        $errors = [];
        if ($quantite <= 0) {
            $errors['quantite'] = "La quantité doit être > 0";
        }
        if ($type_plat === null) {
        $errors['type_plat'] = "Le type de plat est obligatoire";
        }
        if ($errors != []) {
            $oldData = $_POST;
            require_once dirname(__DIR__)."/views/web/form.php";
            return;
        } else {
            $commande = new CommandeEntity($nom_table, $nom_plat, $quantite, $type_plat, statut_enum::EN_ATTENTE);
            $resultat = CommandeModel::insert($commande);
            if ($resultat != 0) {
                header("location:http://localhost:8080/commande-liste");
                exit;
            } else {
                $alert = "La sauvegarde a échoué";
                require_once dirname(__DIR__)."/views/web/form.php";
                return;
            }            
        }
    }

    public static function loadEnAttente(): void {
        $commandes = CommandeModel::selectByStatut(statut_enum::EN_ATTENTE);
        require_once dirname(__DIR__)."/views/web/list.php";
    }

    public static function setServie(): void {
        $id = (int)($_POST['id'] ?? 0);
        $commande = CommandeModel::selectById($id);
        if ($commande == null) {
            $alert = "Commande introuvable";
            $commandes = CommandeModel::selectByStatut(statut_enum::EN_ATTENTE);
            require_once dirname(__DIR__)."/views/web/list.php";
        } else {
            $resultat = CommandeModel::updateStatut($id);
            if ($resultat != 0) {
                header("location:http://localhost:8080/commande-liste");
                exit;
            } else {
                $alert = "La mise à jour a échoué";
                $commandes = CommandeModel::selectByStatut(statut_enum::EN_ATTENTE);
                require_once dirname(__DIR__)."/views/web/list.php";
            }
        }
    }

    public static function calc(): void {
        $commandes = CommandeModel::selectByStatut(statut_enum::SERVIE);
        $total = 0;
        foreach ($commandes as $commande) {
            $total += $commande->prixTotal();
        }
        require_once dirname(__DIR__)."/views/web/caisse.php";
    }

    public static function loadTypePopulaire(): void {
        $type_populaire = CommandeModel::selectTypePlatPlusCommande();
        require_once dirname(__DIR__)."/views/web/type_populaire.php";
    }
}