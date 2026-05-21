<?php
mysqli_report(MYSQLI_REPORT_OFF);

if (file_exists(__DIR__ . '/config.php')) {
    require_once __DIR__ . '/config.php';
}

$dbLastError = '';

function db_connection(): ?mysqli
{
    global $dbLastError;

    static $connection = null;
    static $checked = false;

    if ($checked) {
        return $connection;
    }

    $checked = true;

    $host = defined('DB_HOST') ? DB_HOST : 'localhost';
    $name = defined('DB_NAME') ? DB_NAME : 'portfolio';
    $user = defined('DB_USER') ? DB_USER : 'root';
    $pass = defined('DB_PASS') ? DB_PASS : '';
    $port = defined('DB_PORT') ? (int) DB_PORT : 3306;

    $connection = @new mysqli($host, $user, $pass, $name, $port);

    if ($connection->connect_errno) {
        $dbLastError = $connection->connect_error;
        $connection = null;
        return null;
    }

    $connection->set_charset('utf8mb4');
    return $connection;
}

function db_connection_status_message(): string
{
    global $dbLastError;

    if (defined('DB_NAME') && strpos(DB_NAME, 'XXX') !== false) {
        return "Le nom de la base MySQL n'est pas complet : remplace if0_41337977_XXX dans config.php par le nom exact donne par InfinityFree.";
    }

    if ($dbLastError) {
        return "La base MySQL n'est pas connectee : " . $dbLastError;
    }

    return "La base MySQL n'est pas connectee. Verifie les informations dans config.php.";
}

function split_list(?string $value): array
{
    if (!$value) {
        return [];
    }

    return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n|,/', $value))));
}

function db_fetch_projects(): ?array
{
    $db = db_connection();

    if (!$db) {
        return null;
    }

    $sql = "SELECT slug, type, nom, icon, intro, description, details, tags, github_url, demo_url, image_principale, image_secondaire
            FROM projets
            WHERE actif = 1
            ORDER BY ordre_affichage ASC, id ASC";

    $result = @$db->query($sql);

    if (!$result) {
        return null;
    }

    $projects = [];

    while ($row = $result->fetch_assoc()) {
        $projects[] = [
            'slug' => $row['slug'],
            'type' => $row['type'],
            'title' => $row['nom'],
            'icon' => $row['icon'] ?: 'fa-folder',
            'intro' => $row['intro'],
            'description' => $row['description'],
            'details' => split_list($row['details']),
            'tags' => split_list($row['tags']),
            'github' => $row['github_url'],
            'demo' => $row['demo_url'],
            'image' => $row['image_principale'],
            'image2' => $row['image_secondaire'],
        ];
    }

    return $projects;
}

function find_user_by_username(string $username): ?array
{
    $db = db_connection();

    if (!$db) {
        return null;
    }

    $statement = $db->prepare('SELECT id, utilisateur, mot_de_passe FROM users WHERE utilisateur = ? LIMIT 1');

    if (!$statement) {
        return null;
    }

    $statement->bind_param('s', $username);
    $statement->execute();

    $id = null;
    $foundUsername = null;
    $passwordHash = null;
    $statement->bind_result($id, $foundUsername, $passwordHash);
    $found = $statement->fetch();
    $statement->close();

    if (!$found) {
        return null;
    }

    return [
        'id' => $id,
        'utilisateur' => $foundUsername,
        'mot_de_passe' => $passwordHash,
    ];
}
