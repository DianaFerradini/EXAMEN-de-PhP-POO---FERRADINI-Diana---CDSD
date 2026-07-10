<?php 
require_once __DIR__."/type_plat_enum.php";
require_once __DIR__."/statut_enum.php";
class CommandeEntity {
    private int|null $id;
    private string $nom_table;
    private string $nom_plat;
    private int $quantite;
    private type_plat_enum $type_plat;
    private statut_enum $statut;

    public function __construct(string $nom_table, string $nom_plat, int $quantite, type_plat_enum $type_plat, statut_enum $statut = statut_enum::EN_ATTENTE, int|null $id = null) {
        $this->id = $id;
        $this->nom_table = $nom_table;
        $this->nom_plat = $nom_plat;
        $this->quantite = $quantite;
        $this->type_plat = $type_plat;
        $this->statut = $statut;
    }

    public function getId(): int|null {
        return $this->id;
    }

    public function getNomTable(): string {
        return $this->nom_table;
    }

    public function getNomPlat(): string {
        return $this->nom_plat;
    }

    public function getQuantite(): int {
        return $this->quantite;
    }

    public function getTypePlat(): type_plat_enum {
        return $this->type_plat;
    }

    public function getStatut(): statut_enum {
        return $this->statut;
    }

    public function setStatut(statut_enum $statut): void {
        $this->statut = $statut;
    }

    public function prixTotal() {
        switch ($this->type_plat) {
            case type_plat_enum::ENTREE: 
                $prixUnitaire = 2500;
                break;
            case type_plat_enum::PLAT_PRINCIPAL: 
                $prixUnitaire = 6000;
                break;
            case type_plat_enum::DESSERT: 
                $prixUnitaire = 3000;
                break;
        }
        return $this->quantite * $prixUnitaire;
    }
}