<?php

function afficherSerie(): void {
    if (!isset($_SESSION['user'])) {
        header('Location: index.php');
        exit;
    }

    $id_serie = $_GET['id'] ?? '';
    if ($id_serie === '') {
        header('Location: accueil.php');
        exit;
    }

    $serie   = getSerieDetail($id_serie);
    $chaines = getChainesDiffusion($id_serie);

    if (!$serie) {
        header('Location: accueil.php');
        exit;
    }

    require 'v/serie.php';
}
