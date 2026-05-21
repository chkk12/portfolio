<?php

function afficherInscription(): void {
    $erreur = '';
    $succes = '';
    require 'v/inscription.php';
}

function traiterInscription(): void {
    $identifiant  = trim($_POST['identifiant'] ?? '');
    $motdepasse   = $_POST['motdepasse'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';
    $prenom       = trim($_POST['prenom'] ?? '');
    $nom          = trim($_POST['nom'] ?? '');
    $erreur       = '';
    $succes       = '';

    if ($identifiant === '' || $motdepasse === '' || $prenom === '' || $nom === '') {
        $erreur = 'Veuillez remplir tous les champs.';
        require 'v/inscription.php';
        return;
    }

    if ($motdepasse !== $confirmation) {
        $erreur = 'Les mots de passe ne correspondent pas.';
        require 'v/inscription.php';
        return;
    }

    if (identifiantExiste($identifiant)) {
        $erreur = 'Cet identifiant est déjà utilisé.';
        require 'v/inscription.php';
        return;
    }

    $ok = creerUtilisateur($identifiant, $motdepasse, $prenom, $nom);

    if ($ok) {
        $succes = 'Compte créé avec succès !';
    } else {
        $erreur = 'Une erreur est survenue, veuillez réessayer.';
    }

    require 'v/inscription.php';
}
