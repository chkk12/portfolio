<?php
$pageTitle = 'Accueil - Chérif CHIKH';
$activePage = 'accueil';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/projects-data.php';

$featuredProjects = array_slice($projects, 0, 4);
?>

<main>
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-copy">
                <p class="eyebrow">Portfolio BTS SIO SLAM</p>
                <h1>Développeur en formation, orienté applications web et logicielles.</h1>
                <p class="hero-description">
                    Je suis Chérif CHIKH, étudiant en deuxième année de BTS SIO option SLAM à Reims.
                    Ce portfolio présente mon profil, mes blocs de compétences, mon parcours et mes projets C++ et web.
                </p>
                <div class="hero-buttons">
                    <a href="projets.php" class="btn btn-primary">Voir mes projets</a>
                    <a href="<?= htmlspecialchars($site['cv']) ?>" class="btn btn-outline" target="_blank" rel="noopener">Télécharger mon CV</a>
                </div>
            </div>
            <div class="hero-card">
                <img src="images/chk.jpg" alt="Photo de Chérif CHIKH">
                <div>
                    <p class="hero-card-name">Chérif CHIKH</p>
                    <p>BTS SIO SLAM - 2ème année</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container split">
            <div>
                <p class="eyebrow">Vue d’ensemble</p>
                <h2 class="section-title left">Un portfolio organisé pour présenter mon évolution.</h2>
            </div>
            <div class="text-block">
                <p>
                    Le site est maintenant découpé en pages claires pour faciliter la lecture : profil, compétences,
                    parcours, projets et contact. Chaque page détaille une partie de mon travail et de ma formation.
                </p>
                <div class="info-list">
                    <span><i class="fas fa-location-dot"></i> <?= htmlspecialchars($site['location']) ?></span>
                    <span><i class="fas fa-envelope"></i> <?= htmlspecialchars($site['email']) ?></span>
                    <span><i class="fas fa-graduation-cap"></i> <?= htmlspecialchars($site['formation']) ?></span>
                    <span><i class="fas fa-code"></i> Web, PHP, SQL, C++</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-alt">
        <div class="container">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Compétences</p>
                    <h2 class="section-title left">Bases techniques et blocs BTS SIO</h2>
                </div>
                <p>
                    Une page dédiée rassemble mes outils principaux et les blocs de compétences du référentiel.
                </p>
            </div>
            <div class="skills-grid preview-grid">
                <?php foreach ($technicalSkills as $skill): ?>
                    <article class="skill-card">
                        <i class="<?= htmlspecialchars($skill['icon']) ?>"></i>
                        <h3><?= htmlspecialchars($skill['title']) ?></h3>
                        <p><?= htmlspecialchars($skill['text']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
            <div class="section-action">
                <a href="competences.php" class="btn btn-primary">Explorer mes compétences</a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="project-section-head">
                <div>
                    <p class="eyebrow">Projets</p>
                    <h2 class="section-title left">Quelques réalisations</h2>
                </div>
                <p>Des projets C++ et web pour montrer ma pratique du développement pendant la formation.</p>
            </div>
            <div class="projects-grid">
                <?php foreach ($featuredProjects as $project): ?>
                    <?php include __DIR__ . '/project-card-template.php'; ?>
                <?php endforeach; ?>
            </div>
            <div class="section-action">
                <a href="projets.php" class="btn btn-outline">Voir tous les projets</a>
            </div>
        </div>
    </section>

    <section class="section section-alt">
        <div class="container project-preview">
            <p class="eyebrow center">Contact</p>
            <h2 class="section-title">Échanger autour de mon profil</h2>
            <p class="section-subtitle">
                La page contact regroupe mes coordonnées, mes réseaux et un formulaire pour me laisser un message.
            </p>
            <a href="contactez-moi.php" class="btn btn-primary">Me contacter</a>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
