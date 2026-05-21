<?php
require_once __DIR__ . '/database.php';

$fallbackProjects = [
    [
        'slug' => 'lycee',
        'type' => 'C++',
        'title' => 'Projet Lycée',
        'icon' => 'fa-school',
        'intro' => "Application C++ autour de la gestion d'un lycée.",
        'description' => "Ce projet regroupe les bases d'une application de gestion scolaire : élèves, enseignants et informations principales. L'objectif était de structurer les données proprement et de construire une logique simple à utiliser.",
        'details' => [
            "Gestion des informations principales d'un établissement.",
            "Travail sur l'organisation du code et la logique métier.",
            "Projet réalisé pour consolider les bases en C++.",
        ],
        'tags' => ['C++', 'Gestion', 'Application'],
        'github' => 'https://github.com/chkk12/lycee',
        'demo' => 'https://github.com/chkk12/lycee',
    ],
    [
        'slug' => 'meteo',
        'type' => 'C++',
        'title' => 'Projet Météo',
        'icon' => 'fa-cloud-sun',
        'intro' => "Projet C++ basé sur l'affichage de données météo.",
        'description' => "Le projet météo m'a permis de travailler l'affichage d'informations, la manipulation de valeurs et la présentation de résultats compréhensibles pour l'utilisateur.",
        'details' => [
            "Affichage d'informations météo sous une forme lisible.",
            "Manipulation de données et conditions en C++.",
            "Interface simple pensée pour aller à l'essentiel.",
        ],
        'tags' => ['C++', 'Données', 'Console'],
        'github' => 'https://github.com/chkk12/meteo',
        'demo' => 'https://github.com/chkk12/meteo',
    ],
    [
        'slug' => 'pendu',
        'type' => 'C++',
        'title' => 'Projet Pendu',
        'icon' => 'fa-gamepad',
        'intro' => "Un jeu du pendu développé en C++.",
        'description' => "Ce projet reprend le principe du pendu : deviner un mot lettre par lettre avec un nombre d'essais limité. Il m'a aidé à pratiquer les boucles, les conditions et la gestion des entrées utilisateur.",
        'details' => [
            "Gestion des essais et des lettres proposées.",
            "Boucle de jeu complète avec victoire ou défaite.",
            "Projet utile pour pratiquer l'algorithmique de base.",
        ],
        'tags' => ['C++', 'Jeu', 'Algorithmique'],
        'github' => 'https://github.com/chkk12/pendu',
        'demo' => 'https://github.com/chkk12/pendu',
    ],
    [
        'slug' => 'calculatrice',
        'type' => 'C++',
        'title' => 'Projet Calculatrice',
        'icon' => 'fa-calculator',
        'intro' => "Calculatrice simple réalisée en C++.",
        'description' => "Cette calculatrice permet d'effectuer les opérations principales. Le but était de créer un projet court, propre et facile à tester pour renforcer les bases du langage.",
        'details' => [
            "Opérations classiques : addition, soustraction, multiplication et division.",
            "Gestion des choix utilisateur.",
            "Code simple pour travailler la logique et les conditions.",
        ],
        'tags' => ['C++', 'Calcul', 'Logique'],
        'github' => 'https://github.com/chkk12/calculatrice',
        'demo' => 'https://github.com/chkk12/calculatrice',
    ],
    [
        'slug' => 'serie',
        'type' => 'Web',
        'title' => 'Projet Série',
        'icon' => 'fa-tv',
        'intro' => "Site web de consultation et de gestion de séries.",
        'description' => "Ce site présente des séries avec leurs informations principales. Le projet rassemble une interface web, du PHP et une base de données pour organiser les contenus.",
        'details' => [
            "Pages de consultation pour les séries et leurs informations.",
            "Utilisation de PHP et SQL pour gérer les données.",
            "Travail sur une interface claire pour retrouver rapidement les contenus.",
        ],
        'tags' => ['PHP', 'SQL', 'HTML/CSS'],
        'github' => 'https://github.com/chkk12/serie',
        'demo' => 'serie/web/index.php',
        'image' => 'images/mcdSerie.png',
        'image2' => 'images/modelioSerie.png',
    ],
    [
        'slug' => 'facture',
        'type' => 'Web',
        'title' => 'Projet Facture',
        'icon' => 'fa-file-invoice',
        'intro' => "Application web pour gérer des factures.",
        'description' => "Ce projet est orienté gestion : il sert à organiser des factures et à présenter les informations importantes de manière propre.",
        'details' => [
            "Organisation des données liées aux factures.",
            "Pages pensées pour consulter et gérer les informations.",
            "Projet web axé sur une utilisation simple et directe.",
        ],
        'tags' => ['PHP', 'Formulaires', 'Gestion'],
        'github' => 'https://github.com/chkk12/2c',
        'demo' => 'https://github.com/chkk12/2c',
    ],
    [
        'slug' => 'etudiant',
        'type' => 'Web',
        'title' => 'Projet Étudiant',
        'icon' => 'fa-user-graduate',
        'intro' => "Projet web autour de la gestion d'étudiants.",
        'description' => "Le projet étudiant permet de présenter et organiser des informations liées à des étudiants. Il met l'accent sur la structure des pages et l'affichage des données.",
        'details' => [
            "Affichage d'informations étudiantes.",
            "Structure de pages web claire.",
            "Base utile pour travailler les données et les formulaires.",
        ],
        'tags' => ['Web', 'PHP', 'Données'],
        'github' => 'https://github.com/chkk12/etudiant',
        'demo' => 'https://github.com/chkk12/etudiant',
    ],
    [
        'slug' => 'portfolio',
        'type' => 'Web',
        'title' => 'Projet Portfolio',
        'icon' => 'fa-id-card',
        'intro' => "Mon portfolio personnel pour présenter mon profil.",
        'description' => "Ce portfolio rassemble mon parcours, mes compétences et mes projets. Il a été pensé pour être simple à parcourir et facile à mettre à jour.",
        'details' => [
            "Présentation du profil, du parcours et des compétences.",
            "Page projets avec fiches dédiées.",
            "Design responsive pour une lecture confortable sur mobile et ordinateur.",
        ],
        'tags' => ['HTML/CSS', 'PHP', 'Responsive'],
        'github' => 'https://github.com/chkk12/portfolio',
        'demo' => 'https://github.com/chkk12/portfolio',
    ],
];

function attach_cdg_links(array $projects): array
{
    foreach ($projects as &$project) {
        $slug = $project['slug'] ?? '';
        $project['cdg'] = $slug !== '' ? 'cdg/' . $slug . '.pdf' : '#';
    }
    unset($project);

    return $projects;
}

$projects = attach_cdg_links(db_fetch_projects() ?: $fallbackProjects);
