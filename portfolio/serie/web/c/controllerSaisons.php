<?php

function afficherSaisons(): void {
    if (!isset($_SESSION['user'])) {
        header('Location: index.php');
        exit;
    }

    $id_serie   = $_GET['id']     ?? '';
    $num_saison = $_GET['saison'] ?? 1;

    if ($id_serie === '') {
        header('Location: accueil.php');
        exit;
    }

    $serie    = getSerieDetail($id_serie);
    $saison   = getSaisonInfo($id_serie, (int)$num_saison);
    $episodes = getEpisodesSaison($id_serie, (int)$num_saison);

    require 'v/saisons.php';
}
