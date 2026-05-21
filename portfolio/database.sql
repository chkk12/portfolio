CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    utilisateur VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS projets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(120) NOT NULL UNIQUE,
    type VARCHAR(50) NOT NULL DEFAULT 'Web',
    nom VARCHAR(150) NOT NULL,
    icon VARCHAR(80) DEFAULT 'fa-folder',
    intro VARCHAR(255) DEFAULT NULL,
    description TEXT NOT NULL,
    details TEXT DEFAULT NULL,
    tags VARCHAR(255) DEFAULT NULL,
    github_url VARCHAR(255) DEFAULT NULL,
    demo_url VARCHAR(255) DEFAULT NULL,
    image_principale VARCHAR(255) DEFAULT NULL,
    image_secondaire VARCHAR(255) DEFAULT NULL,
    ordre_affichage INT UNSIGNED NOT NULL DEFAULT 0,
    actif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS projet_images (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    projet_id INT UNSIGNED NOT NULL,
    chemin_image VARCHAR(255) NOT NULL,
    texte_alt VARCHAR(150) DEFAULT NULL,
    ordre_affichage INT UNSIGNED NOT NULL DEFAULT 0,
    CONSTRAINT fk_projet_images_projet
        FOREIGN KEY (projet_id) REFERENCES projets(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (utilisateur, mot_de_passe)
VALUES ('cchikh', '$2y$10$WQ4TjDulUUM0dqsu3JTtG.Mg1iKB5Os7tmg7hVdmMULhWWJqVJREi')
ON DUPLICATE KEY UPDATE utilisateur = utilisateur;

INSERT INTO projets (slug, type, nom, icon, intro, description, details, tags, github_url, demo_url, image_principale, image_secondaire, ordre_affichage) VALUES
('lycee', 'C++', 'Projet Lycee', 'fa-school', 'Application C++ autour de la gestion d''un lycee.', 'Ce projet regroupe les bases d''une application de gestion scolaire : eleves, enseignants et informations principales.', 'Gestion des informations principales d''un etablissement.\nTravail sur l''organisation du code et la logique metier.\nProjet realise pour consolider les bases en C++.', 'C++,Gestion,Application', 'https://github.com/chkk12/lycee', 'https://github.com/chkk12/lycee', NULL, NULL, 1),
('meteo', 'C++', 'Projet Meteo', 'fa-cloud-sun', 'Projet C++ base sur l''affichage de donnees meteo.', 'Le projet meteo permet de travailler l''affichage d''informations, la manipulation de valeurs et la presentation de resultats lisibles.', 'Affichage d''informations meteo sous une forme lisible.\nManipulation de donnees et conditions en C++.\nInterface simple pensee pour aller a l''essentiel.', 'C++,Donnees,Console', 'https://github.com/chkk12/meteo', 'https://github.com/chkk12/meteo', NULL, NULL, 2),
('pendu', 'C++', 'Projet Pendu', 'fa-gamepad', 'Un jeu du pendu developpe en C++.', 'Ce projet reprend le principe du pendu : deviner un mot lettre par lettre avec un nombre d''essais limite.', 'Gestion des essais et des lettres proposees.\nBoucle de jeu complete avec victoire ou defaite.\nProjet utile pour pratiquer l''algorithmique de base.', 'C++,Jeu,Algorithmique', 'https://github.com/chkk12/pendu', 'https://github.com/chkk12/pendu', NULL, NULL, 3),
('calculatrice', 'C++', 'Projet Calculatrice', 'fa-calculator', 'Calculatrice simple realisee en C++.', 'Cette calculatrice permet d''effectuer les operations principales dans un projet court, propre et facile a tester.', 'Operations classiques : addition, soustraction, multiplication et division.\nGestion des choix utilisateur.\nCode simple pour travailler la logique et les conditions.', 'C++,Calcul,Logique', 'https://github.com/chkk12/calculatrice', 'https://github.com/chkk12/calculatrice', NULL, NULL, 4),
('serie', 'Web', 'Projet Serie', 'fa-tv', 'Site web de consultation et de gestion de series.', 'Ce site presente des series avec leurs informations principales. Le projet rassemble une interface web, du PHP et une base de donnees.', 'Pages de consultation pour les series et leurs informations.\nUtilisation de PHP et SQL pour gerer les donnees.\nInterface claire pour retrouver rapidement les contenus.', 'PHP,SQL,HTML/CSS', 'https://github.com/chkk12/serie', 'serie/web/index.php', 'images/mcdSerie.png', 'images/modelioSerie.png', 5),
('facture', 'Web', 'Projet Facture', 'fa-file-invoice', 'Application web pour gerer des factures.', 'Ce projet est oriente gestion : il sert a organiser des factures et a presenter les informations importantes.', 'Organisation des donnees liees aux factures.\nPages pensees pour consulter et gerer les informations.\nProjet web axe sur une utilisation simple et directe.', 'PHP,Formulaires,Gestion', 'https://github.com/chkk12/2c', 'https://github.com/chkk12/2c', NULL, NULL, 6),
('etudiant', 'Web', 'Projet Etudiant', 'fa-user-graduate', 'Projet web autour de la gestion d''etudiants.', 'Le projet etudiant permet de presenter et organiser des informations liees a des etudiants.', 'Affichage d''informations etudiantes.\nStructure de pages web claire.\nBase utile pour travailler les donnees et les formulaires.', 'Web,PHP,Donnees', 'https://github.com/chkk12/etudiant', 'https://github.com/chkk12/etudiant', NULL, NULL, 7),
('portfolio', 'Web', 'Projet Portfolio', 'fa-id-card', 'Mon portfolio personnel pour presenter mon profil.', 'Ce portfolio rassemble mon parcours, mes competences et mes projets. Il a ete pense pour etre simple a parcourir et facile a mettre a jour.', 'Presentation du profil, du parcours et des competences.\nPage projets avec fiches dediees.\nDesign responsive pour mobile et ordinateur.', 'HTML/CSS,PHP,Responsive', 'https://github.com/chkk12/portfolio', 'https://github.com/chkk12/portfolio', NULL, NULL, 8)
ON DUPLICATE KEY UPDATE
    type = VALUES(type),
    nom = VALUES(nom),
    icon = VALUES(icon),
    intro = VALUES(intro),
    description = VALUES(description),
    details = VALUES(details),
    tags = VALUES(tags),
    github_url = VALUES(github_url),
    demo_url = VALUES(demo_url),
    image_principale = VALUES(image_principale),
    image_secondaire = VALUES(image_secondaire),
    ordre_affichage = VALUES(ordre_affichage);
