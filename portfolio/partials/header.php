<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
$publicPages = ['login.php'];

if (empty($_SESSION['user_id']) && !in_array($currentPage, $publicPages, true)) {
    $next = $_SERVER['REQUEST_URI'] ?? 'index.php';
    header('Location: login.php?next=' . urlencode($next));
    exit;
}

require_once __DIR__ . '/../site-data.php';

$pageTitle = $pageTitle ?? 'Portfolio - Cherif CHIKH';
$activePage = $activePage ?? 'accueil';

if (!empty($_SESSION['user_id'])) {
    $navItems = [
        'accueil' => ['label' => 'Accueil', 'href' => 'index.php'],
        'profil' => ['label' => 'Profil', 'href' => 'profil.php'],
        'competences' => ['label' => 'Competences', 'href' => 'competences.php'],
        'parcours' => ['label' => 'Parcours', 'href' => 'parcours.php'],
        'projets' => ['label' => 'Projets', 'href' => 'projets.php'],
        'contact' => ['label' => 'Contact', 'href' => 'contactez-moi.php'],
        'admin' => ['label' => 'Admin', 'href' => 'admin.php'],
        'logout' => ['label' => 'Deconnexion', 'href' => 'logout.php'],
    ];
} else {
    $navItems = [
        'login' => ['label' => 'Connexion', 'href' => 'login.php'],
    ];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <nav id="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">Cherif<span>CHIKH</span></a>
            <button class="nav-toggle" id="navToggle" aria-label="Ouvrir le menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <ul class="nav-links" id="navLinks">
                <?php foreach ($navItems as $key => $item): ?>
                    <li>
                        <a href="<?= htmlspecialchars($item['href']) ?>" class="<?= $activePage === $key ? 'active' : '' ?>">
                            <?= htmlspecialchars($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </nav>
