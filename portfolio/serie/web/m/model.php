<?php

require_once __DIR__ . '/class/Serie.php';
require_once __DIR__ . '/class/Episode.php';
require_once __DIR__ . '/class/Saison.php';
require_once __DIR__ . '/class/Utilisateur.php';
require_once __DIR__ . '/class/Chaine.php';

$conn = @new mysqli(SERIE_DB_HOST, SERIE_DB_USER, SERIE_DB_PASS, SERIE_DB_NAME, SERIE_DB_PORT);

if ($conn->connect_errno) {
    die("Erreur de connexion MySQL du projet Serie. Verifie que les tables du projet Serie sont importees dans phpMyAdmin.");
}

$conn->set_charset('utf8mb4');

function db_escape(string $value): string {
    global $conn;
    return $conn->real_escape_string($value);
}

function db_query(string $sql) {
    global $conn;
    $result = $conn->query($sql);

    if ($result === false) {
        error_log('Erreur SQL projet Serie : ' . $conn->error . ' | ' . $sql);
    }

    return $result;
}

function db_fetch_assoc($result) {
    return $result ? $result->fetch_assoc() : null;
}

function db_fetch_all_assoc($result): array {
    if (!$result) {
        return [];
    }

    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

/**
 * Vérifie les identifiants et retourne un objet Utilisateur ou false.
 */
function verifierUtilisateur(string $identifiant, string $motdepasse) {
    $sql = "SELECT identifiant, prenom, nom, motdepasse FROM utilisateur WHERE identifiant = '".db_escape($identifiant)."'";
    $result = db_query($sql);
    if (!$result) return false;

    $row = db_fetch_assoc($result);
    $result->free();

    if (!$row) return false;

    if (password_verify($motdepasse, $row['motdepasse'])) {
        return new Utilisateur($row['identifiant'], $row['prenom'], $row['nom']);
    }
    return false;
}

/**
 * Vérifie si un identifiant existe déjà.
 */
function identifiantExiste(string $identifiant): bool {
    $sql = "SELECT COUNT(*) AS nb FROM utilisateur WHERE identifiant = '".db_escape($identifiant)."'";
    $result = db_query($sql);
    $row = db_fetch_assoc($result);
    if ($result) {
        $result->free();
    }
    return (int)$row['nb'] > 0;
}

/**
 * Crée un nouvel utilisateur en base.
 */
function creerUtilisateur(string $identifiant, string $motdepasse, string $prenom, string $nom): bool {
    $mdp_hache = password_hash($motdepasse, PASSWORD_BCRYPT);
    $sql = "INSERT INTO utilisateur (identifiant, motdepasse, prenom, nom) VALUES ('".db_escape($identifiant)."', '".db_escape($mdp_hache)."', '".db_escape($prenom)."', '".db_escape($nom)."')";
    $result = db_query($sql);
    return $result !== false;
}

/**
 * Retourne un tableau d'objets Serie (résumé pour l'accueil).
 * @return Serie[]
 */
function getSeriesResume(): array {
    $sql = "SELECT id_serie, titre_fr, titre_vo, annee_creation, nb_saisons, nb_episodes, duree_episode, image, resume
            FROM Serie
            ORDER BY titre_fr";
    $result = db_query($sql);

    if (!$result) {
        return [];
    }

    $rows = db_fetch_all_assoc($result);
    $result->free();

    $series = [];
    if ($rows) {
        foreach ($rows as $row) {
            $series[] = new Serie(
                $row['id_serie'],
                $row['titre_fr'],
                $row['titre_vo'],
                (int)$row['annee_creation'],
                (int)$row['nb_saisons'],
                (int)$row['nb_episodes'],
                (int)($row['duree_episode'] ?? 0),
                '',
                '',
                $row['image'] ?? null,
                $row['resume'] ?? null
            );
        }
    }
    return $series;
}

/**
 * Retourne un objet Serie avec le détail complet, ou false.
 * @return Serie|false
 */
function getSerieDetail(string $id_serie) {
    $sql = "SELECT s.id_serie, s.titre_fr, s.titre_vo, s.annee_creation, s.nb_saisons, s.nb_episodes,
                   s.duree_episode, s.image, s.resume, p2.nom_pays AS pays_origine,
                   CONCAT(p.prenom, ' ', p.nom) AS createur, g.libelle AS genre
            FROM Serie s
            JOIN Pays p2 ON s.num_pays = p2.num_pays
            JOIN createur c ON s.Id_createur = c.Id_createur
            JOIN Personne p ON c.id_pers = p.id_pers
            JOIN Genre g ON s.Id_Genre = g.Id_Genre
            WHERE s.id_serie = '" . db_escape($id_serie) . "'";
    $result = db_query($sql);
    $row = db_fetch_assoc($result);
    if ($result) {
        $result->free();
    }

    if (!$row) return false;

    return new Serie(
        $id_serie,
        $row['titre_fr'],
        $row['titre_vo'],
        (int)$row['annee_creation'],
        (int)$row['nb_saisons'],
        (int)$row['nb_episodes'],
        (int)$row['duree_episode'],
        '',
        '',
        $row['image'] ?? null,
        $row['resume'] ?? null,
        $row['createur'] ?? '',
        $row['genre'] ?? '',
        $row['pays_origine'] ?? ''
    );
}

/**
 * Retourne un tableau d'objets Chaine pour une série.
 * @return Chaine[]
 */
function getChainesDiffusion(string $id_serie): array {
    $sql = "SELECT c.nom AS chaine, py.nom_pays AS pays
            FROM Serie s
            JOIN diffuser d ON s.id_serie = d.id_serie
            JOIN chaine c ON d.Id_chaine = c.Id_chaine
            JOIN Pays py ON c.num_pays = py.num_pays
            WHERE s.id_serie = '" . db_escape($id_serie) . "'";
    $result = db_query($sql);
    $rows = db_fetch_all_assoc($result);
    if ($result) {
        $result->free();
    }

    $chaines = [];
    if ($rows) {
        foreach ($rows as $row) {
            $chaines[] = new Chaine(
                0,
                $row['chaine'],
                null,
                $row['pays']
            );
        }
    }
    return $chaines;
}

/**
 * Retourne un objet Saison ou false.
 * @return Saison|false
 */
function getSaisonInfo(string $id_serie, int $num_saison) {
    $sql = "SELECT s.id_serie, sa.num_saison, sa.nb_episodes,
                   sa.date_debut_tournage, sa.date_fin_tournage,
                   GROUP_CONCAT(CONCAT(p.prenom, ' ', p.nom) SEPARATOR ', ') AS producteurs
            FROM saison sa
            JOIN Serie s ON sa.id_serie = s.id_serie
            LEFT JOIN produire pr ON sa.id_serie = pr.id_serie AND sa.num_saison = pr.num_saison
            LEFT JOIN producteur product ON pr.Id_producteur = product.Id_producteur
            LEFT JOIN Personne p ON product.id_pers = p.id_pers
            WHERE s.id_serie = '".db_escape($id_serie)."' AND sa.num_saison = ".$num_saison."
            GROUP BY s.id_serie, sa.num_saison, sa.nb_episodes, sa.date_debut_tournage, sa.date_fin_tournage";
    $result = db_query($sql);
    $row = db_fetch_assoc($result);
    if ($result) {
        $result->free();
    }

    if (!$row) return false;

    return new Saison(
        $id_serie,
        (int)$row['num_saison'],
        (int)$row['nb_episodes'],
        $row['date_debut_tournage'] ?? null,
        $row['date_fin_tournage'] ?? null,
        $row['producteurs'] ?? null
    );
}

/**
 * Retourne un tableau d'objets Episode pour une saison.
 * @return Episode[]
 */
function getEpisodesSaison(string $id_serie, int $num_saison): array {
    $sql = "SELECT id_serie, num_saison, num_episode, titre, titre_fr, date_diff, date_diff_fr, resume, image, url_video
            FROM episode
            WHERE id_serie = '".db_escape($id_serie)."' AND num_saison = ".$num_saison."
            ORDER BY num_episode";
    $result = db_query($sql);
    $rows = db_fetch_all_assoc($result);
    if ($result) {
        $result->free();
    }

    $episodes = [];
    if ($rows) {
        foreach ($rows as $row) {
            $episodes[] = new Episode(
                $row['id_serie'],
                (int)$row['num_saison'],
                (int)$row['num_episode'],
                $row['titre'] ?? null,
                $row['titre_fr'] ?? null,
                $row['date_diff'] ?? null,
                $row['date_diff_fr'] ?? null,
                $row['resume'] ?? null,
                $row['image'] ?? null,
                $row['url_video'] ?? null
            );
        }
    }
    return $episodes;
}
