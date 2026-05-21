<?php
require __DIR__ . '/projects-data.php';
$pageTitle = 'Projets - Chérif CHIKH';
$activePage = 'projets';
require __DIR__ . '/partials/header.php';
?>

<main>
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow center">Mes réalisations</p>
            <h1>Projets C++ et web</h1>
            <p>
                Retrouve ici les projets réalisés pendant ma formation. Chaque fiche présente le contexte,
                les technologies utilisées et les liens utiles.
            </p>
        </div>
    </section>

    <section class="section section-alt">
        <div class="container">
            <div class="project-section-head">
                <div>
                    <p class="eyebrow">C++</p>
                    <h2 class="section-title left">Projets logiciels</h2>
                </div>
                <p>Des projets pour travailler la logique, les conditions, les boucles et l’organisation du code.</p>
            </div>

            <div class="projects-grid projects-grid-large">
                <?php foreach ($projects as $project): ?>
                    <?php if ($project['type'] !== 'C++') { continue; } ?>
                    <?php include __DIR__ . '/project-card-template.php'; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="project-section-head">
                <div>
                    <p class="eyebrow">Web</p>
                    <h2 class="section-title left">Projets web</h2>
                </div>
                <p>Des projets orientés interface, données, formulaires et pages dynamiques.</p>
            </div>

            <div class="projects-grid projects-grid-large">
                <?php foreach ($projects as $project): ?>
                    <?php if ($project['type'] !== 'Web') { continue; } ?>
                    <?php include __DIR__ . '/project-card-template.php'; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section section-alt">
        <div class="container project-preview">
            <p class="eyebrow center">Contact</p>
            <h2 class="section-title">Intéressé par mes projets ?</h2>
            <p class="section-subtitle">
                Je peux expliquer ma démarche, montrer le code ou présenter le fonctionnement d’un projet plus en détail.
            </p>
            <a href="contactez-moi.php" class="btn btn-primary">Me contacter</a>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
