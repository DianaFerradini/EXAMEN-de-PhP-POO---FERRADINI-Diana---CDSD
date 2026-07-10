<?php
require_once __DIR__."/entity/CommandeEntity.php";
require_once __DIR__."/Database.php";
final class CommandeModel {
    private function __construct() {}

    public static function insert(CommandeEntity $commande): int{
        $nom_table = $commande->getNomTable();
        $nom_plat = $commande->getNomPlat();
        $quantite = $commande->getQuantite();
        $type_plat = $commande->getTypePlat();
        $statut = $commande->getStatut();
        $sql="INSERT INTO commandes (nom_table, nom_plat, quantite, type_plat, statut) 
                VALUES ('$nom_table', '$nom_plat', $quantite, '$type_plat->value', '$statut->value')";
        $pdo = Database::getConnexion();
        $resultat = $pdo->exec($sql);
        if ($resultat === false) {
            return 0;
        } else {
            return $resultat;
        }
    }

    public static function selectByStatut(statut_enum $statut): array {
        $sql = "SELECT * FROM commandes WHERE statut = '$statut->value'";
        $pdo = Database::getConnexion();
        $stmt = $pdo->query($sql);
        $commandes = [];
        while ($row = $stmt->fetch(PDO::FETCH_OBJ)) {
            $commande = new CommandeEntity(
                $row->nom_table,
                $row->nom_plat,
                $row->quantite,
                type_plat_enum::from($row->type_plat),
                statut_enum::from($row->statut),
                $row->id
            );
            $commandes[] = $commande;
        }
        return $commandes;
    }

    public static function selectById(int $id): CommandeEntity|null {
        $sql = "SELECT * FROM commandes WHERE id = $id";
        $pdo = Database::getConnexion();
        $stmt = $pdo->query($sql);
        if ($row = $stmt->fetch(PDO::FETCH_OBJ)) {
            $commande = new CommandeEntity(
                $row->nom_table,
                $row->nom_plat,
                $row->quantite,
                type_plat_enum::from($row->type_plat),
                statut_enum::from($row->statut),
                $row->id
            );
            return $commande;
        } else {
            return null;
        }
    }

    public static function updateStatut(int $id):int {
        $sql = "UPDATE commandes SET statut = 'SERVIE' WHERE id = $id";
        $pdo = Database::getConnexion();
        $resultat = $pdo->exec($sql);
        if ($resultat === false) {
            return 0;
        } else {
            return $resultat;
        }
    }

    public static function selectTypePlatPlusCommande(): array {
        $sql = "SELECT type_plat, SUM(quantite) AS total FROM commandes GROUP BY type_plat ORDER BY total DESC LIMIT 1";
        $pdo = Database::getConnexion();
        $stmt = $pdo->query($sql);
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $type_populaire['type'] = $row['type_plat'];
            $type_populaire['quantite'] = $row['total'];
            return $type_populaire;
        } else {
            return [];
        }
    }
}