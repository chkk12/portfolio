<?php
session_start();

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/projects-data.php';

$pageTitle = 'Administration - Cherif CHIKH';
$activePage = 'admin';
require __DIR__ . '/partials/header.php';
?>

<main>
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow center">Administration</p>
            <h1>Bienvenue <?= htmlspecialchars($_SESSION['utilisateur']) ?></h1>
            <p>Ta connexion fonctionne. Les projets ci-dessous viennent de MySQL si la base est configuree, sinon du fichier local de secours.</p>
            <div class="hero-buttons center-buttons">
                <a href="logout.php" class="btn btn-dark"><i class="fas fa-right-from-bracket"></i> Deconnexion</a>
            </div>
        </div>
    </section>

    <section class="section section-alt">
        <div class="container">
            <div class="project-section-head">
                <div>
                    <p class="eyebrow">Projets</p>
                    <h2 class="section-title left">Contenu actuel</h2>
                </div>
                <p>Ajoute ou modifie tes projets depuis phpMyAdmin avec la table <strong>projets</strong>.</p>
            </div>

            <div class="projects-grid projects-grid-large">
                <?php foreach ($projects as $project): ?>
                    <?php include __DIR__ . '/project-card-template.php'; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
