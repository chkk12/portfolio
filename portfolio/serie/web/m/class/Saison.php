<?php
class Saison {
    private string $idSerie;
    private int $numSaison;
    private int $nbEpisodes;
    private ?string $dateDebutTournage;
    private ?string $dateFinTournage;
    private ?string $producteurs;

    public function __construct(
        string $idSerie,
        int $numSaison,
        int $nbEpisodes,
        ?string $dateDebutTournage = null,
        ?string $dateFinTournage = null,
        ?string $producteurs = null
    ) {
        $this->idSerie = $idSerie;
        $this->numSaison = $numSaison;
        $this->nbEpisodes = $nbEpisodes;
        $this->dateDebutTournage = $dateDebutTournage;
        $this->dateFinTournage = $dateFinTournage;
        $this->producteurs = $producteurs;
    }

    public function getIdSerie(): string {
        return $this->idSerie;
    }

    public function getNumSaison(): int {
        return $this->numSaison;
    }

    public function getNbEpisodes(): int {
        return $this->nbEpisodes;
    }

    public function getDateDebutTournage(): ?string {
        return $this->dateDebutTournage;
    }

    public function getDateFinTournage(): ?string {
        return $this->dateFinTournage;
    }

    public function getProducteurs(): ?string {
        return $this->producteurs;
    }
}
?>
