<?php
class Utilisateur {
    private string $identifiant;
    private string $prenom;
    private string $nom;

    public function __construct(
        string $identifiant,
        string $prenom = '',
        string $nom = ''
    ) {
        $this->identifiant = $identifiant;
        $this->prenom = $prenom;
        $this->nom = $nom;
    }

    public function getIdentifiant(): string {
        return $this->identifiant;
    }

    public function getPrenom(): string {
        return $this->prenom;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getNomComplet(): string {
        return $this->prenom . ' ' . $this->nom;
    }
}
?>
