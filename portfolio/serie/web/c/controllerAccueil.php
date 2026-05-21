<?php

function afficherAccueil(): void {
    if (!isset($_SESSION['user'])) {
        header('Location: index.php');
        exit;
    }

    $user   = $_SESSION['user'];
    $series = getSeriesResume();

    require 'v/accueil.php';
}
