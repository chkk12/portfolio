<?php
$pageTitle = 'Parcours - Chérif CHIKH';
$activePage = 'parcours';
require __DIR__ . '/partials/header.php';
?>

<main>
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow center">Parcours</p>
            <h1>Formation, stages et expériences.</h1>
            <p>
                Mon parcours rassemble la formation BTS SIO SLAM, mes stages et les projets qui m’aident
                à progresser dans le développement web et logiciel.
            </p>
        </div>
    </section>

    <section class="section section-alt">
        <div class="container">
            <p class="eyebrow center">Chronologie</p>
            <h2 class="section-title">Formation et expériences</h2>
            <div class="timeline timeline-wide">
                <?php foreach ($journeyItems as $item): ?>
                    <article class="timeline-content">
                        <span><?= htmlspecialchars($item['period']) ?></span>
                        <h3><?= htmlspecialchars($item['title']) ?></h3>
                        <p><?= htmlspecialchars($item['text']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container project-readable">
            <div>
                <p class="eyebrow">Formation</p>
                <h2 class="section-title left">BTS SIO option SLAM</h2>
            </div>
            <div class="readable-card">
                <p>
                    L’option SLAM est orientée vers la conception et le développement de solutions applicatives.
                    Elle me permet de travailler les bases de données, les interfaces web, la logique métier et
                    l’organisation d’un projet informatique.
                </p>
                <ul class="clean-list">
                    <li>Développement web avec HTML, CSS, JavaScript et PHP.</li>
                    <li>Modélisation et exploitation de bases de données SQL.</li>
                    <li>Algorithmique, logique applicative et projets C++.</li>
                    <li>Analyse du besoin, tests et mise à disposition d’un service.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="section section-alt">
        <div class="container project-preview">
            <p class="eyebrow center">Projets</p>
            <h2 class="section-title">Des réalisations pour montrer la progression</h2>
            <p class="section-subtitle">
                Les projets complètent le parcours avec des exemples concrets de logique, d’intégration et de gestion de données.
            </p>
            <a href="projets.php" class="btn btn-primary">Voir mes projets</a>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
