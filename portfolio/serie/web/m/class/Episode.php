<?php
class Episode {
    private string $idSerie;
    private int $numSaison;
    private int $numEpisode;
    private ?string $titre;
    private ?string $titreFr;
    private ?string $dateDiff;
    private ?string $dateDiffFr;
    private ?string $resume;
    private ?string $image;
    private ?string $urlVideo;

    public function __construct(
        string $idSerie,
        int $numSaison,
        int $numEpisode,
        ?string $titre = null,
        ?string $titreFr = null,
        ?string $dateDiff = null,
        ?string $dateDiffFr = null,
        ?string $resume = null,
        ?string $image = null,
        ?string $urlVideo = null
    ) {
        $this->idSerie = $idSerie;
        $this->numSaison = $numSaison;
        $this->numEpisode = $numEpisode;
        $this->titre = $titre;
        $this->titreFr = $titreFr;
        $this->dateDiff = $dateDiff;
        $this->dateDiffFr = $dateDiffFr;
        $this->resume = $resume;
        $this->image = $image;
        $this->urlVideo = $urlVideo;
    }

    public function getIdSerie(): string {
        return $this->idSerie;
    }

    public function getNumSaison(): int {
        return $this->numSaison;
    }

    public function getNumEpisode(): int {
        return $this->numEpisode;
    }

    public function getTitre(): ?string {
        return $this->titre;
    }

    public function getTitreFr(): ?string {
        return $this->titreFr;
    }

    public function getDateDiff(): ?string {
        return $this->dateDiff;
    }

    public function getDateDiffFr(): ?string {
        return $this->dateDiffFr;
    }

    public function getResume(): ?string {
        return $this->resume;
    }

    public function getImage(): ?string {
        return $this->image;
    }

    public function getUrlVideo(): ?string {
        return $this->urlVideo;
    }
}
?>
