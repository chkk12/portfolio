<?php

function afficherConnexion(): void {
    $erreur = '';
    require 'v/connexion.php';
}

function traiterConnexion(): void {
    $identifiant = trim($_POST['identifiant'] ?? '');
    $motdepasse  = $_POST['motdepasse'] ?? '';
    $erreur      = '';

    if ($identifiant === '' || $motdepasse === '') {
        $erreur = 'Veuillez remplir tous les champs.';
        require 'v/connexion.php';
        return;
    }

    $user = verifierUtilisateur($identifiant, $motdepasse);

    if ($user === false) {
        $erreur = 'Identifiant ou mot de passe incorrect.';
        require 'v/connexion.php';
        return;
    }

    $_SESSION['user'] = $user;
    header('Location: accueil.php');
    exit;
}

function deconnecter(): void {
    unset($_SESSION['user']);
    session_destroy();
    header('Location: index.php');
    exit;
}
