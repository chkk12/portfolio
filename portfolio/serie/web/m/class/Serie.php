<?php
class Serie {
    private string $idSerie;
    private string $titreFr;
    private string $titreVo;
    private int $anneeCreation;
    private int $nbSaisons;
    private int $nbEpisodes;
    private int $dureeEpisode;
    private string $dateDebutTournage;
    private string $dateFinTournage;
    private ?string $image;
    private ?string $resume;
    private string $createur;
    private string $genre;
    private string $paysOrigine;

    public function __construct(
        string $idSerie,
        string $titreFr,
        string $titreVo,
        int $anneeCreation,
        int $nbSaisons,
        int $nbEpisodes,
        int $dureeEpisode,
        string $dateDebutTournage = '',
        string $dateFinTournage = '',
        ?string $image = null,
        ?string $resume = null,
        string $createur = '',
        string $genre = '',
        string $paysOrigine = ''
    ) {
        $this->idSerie = $idSerie;
        $this->titreFr = $titreFr;
        $this->titreVo = $titreVo;
        $this->anneeCreation = $anneeCreation;
        $this->nbSaisons = $nbSaisons;
        $this->nbEpisodes = $nbEpisodes;
        $this->dureeEpisode = $dureeEpisode;
        $this->dateDebutTournage = $dateDebutTournage;
        $this->dateFinTournage = $dateFinTournage;
        $this->image = $image;
        $this->resume = $resume;
        $this->createur = $createur;
        $this->genre = $genre;
        $this->paysOrigine = $paysOrigine;
    }

    public function getIdSerie(): string {
        return $this->idSerie;
    }

    public function getTitreFr(): string {
        return $this->titreFr;
    }

    public function getTitreVo(): string {
        return $this->titreVo;
    }

    public function getAnneeCreation(): int {
        return $this->anneeCreation;
    }

    public function getNbSaisons(): int {
        return $this->nbSaisons;
    }

    public function getNbEpisodes(): int {
        return $this->nbEpisodes;
    }

    public function getDureeEpisode(): int {
        return $this->dureeEpisode;
    }

    public function getDateDebutTournage(): string {
        return $this->dateDebutTournage;
    }

    public function getDateFinTournage(): string {
        return $this->dateFinTournage;
    }

    public function getImage(): ?string {
        return $this->image;
    }

    public function getResume(): ?string {
        return $this->resume;
    }

    public function getCreateur(): string {
        return $this->createur;
    }

    public function getGenre(): string {
        return $this->genre;
    }

    public function getPaysOrigine(): string {
        return $this->paysOrigine;
    }
}
?>
