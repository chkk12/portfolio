<?php
class Chaine {
    private int $idChaine;
    private string $nom;
    private ?int $numChaine;
    private string $pays;

    public function __construct(
        int $idChaine,
        string $nom,
        ?int $numChaine = null,
        string $pays = ''
    ) {
        $this->idChaine = $idChaine;
        $this->nom = $nom;
        $this->numChaine = $numChaine;
        $this->pays = $pays;
    }

    public function getIdChaine(): int {
        return $this->idChaine;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getNumChaine(): ?int {
        return $this->numChaine;
    }

    public function getPays(): string {
        return $this->pays;
    }
}
?>
