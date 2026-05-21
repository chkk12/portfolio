<?php
$pageTitle = 'Profil - Chérif CHIKH';
$activePage = 'profil';
require __DIR__ . '/partials/header.php';
?>

<main>
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow center">Profil</p>
            <h1>Un parcours tourné vers la pratique et la progression.</h1>
            <p>
                Je me forme au développement d’applications, à la conception de bases de données
                et à la création de sites web dans le cadre du BTS SIO option SLAM.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container profile-grid">
            <div class="profile-photo-card">
                <img src="images/chk.jpg" alt="Photo de Chérif CHIKH">
                <div>
                    <h2>Chérif CHIKH</h2>
                    <p><?= htmlspecialchars($site['formation']) ?></p>
                </div>
            </div>
            <div class="text-block">
                <p class="eyebrow">À propos</p>
                <h2 class="section-title left">Construire des solutions claires, utiles et faciles à maintenir.</h2>
                <p>
                    J’aime comprendre un besoin, organiser les informations et produire une solution lisible.
                    Mes projets me permettent de travailler la logique, la structure du code et la qualité de l’interface.
                </p>
                <p>
                    Mon objectif est de progresser sur des réalisations concrètes, depuis l’analyse du besoin
                    jusqu’à une solution fonctionnelle et présentable.
                </p>
            </div>
        </div>
    </section>

    <section class="section section-alt">
        <div class="container">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Repères</p>
                    <h2 class="section-title left">Informations principales</h2>
                </div>
                <p>Ces éléments résument mon contexte de formation et les domaines que je travaille en priorité.</p>
            </div>
            <div class="info-list info-list-large">
                <span><i class="fas fa-location-dot"></i> <?= htmlspecialchars($site['location']) ?></span>
                <span><i class="fas fa-envelope"></i> <?= htmlspecialchars($site['email']) ?></span>
                <span><i class="fas fa-graduation-cap"></i> <?= htmlspecialchars($site['formation']) ?></span>
                <span><i class="fas fa-code"></i> Développement web, PHP, SQL, C++</span>
                <span><i class="fas fa-diagram-project"></i> Gestion de projet et organisation</span>
                <span><i class="fas fa-laptop-code"></i> Interfaces simples et responsive</span>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <p class="eyebrow center">Objectifs</p>
            <h2 class="section-title">Ce que je cherche à renforcer</h2>
            <div class="feature-grid">
                <article class="readable-card">
                    <i class="fas fa-layer-group feature-icon"></i>
                    <h3>Structurer</h3>
                    <p>Organiser les pages, les données et les composants pour rendre un projet plus clair.</p>
                </article>
                <article class="readable-card">
                    <i class="fas fa-code-branch feature-icon"></i>
                    <h3>Développer</h3>
                    <p>Créer des fonctionnalités web ou logicielles en respectant une logique simple à suivre.</p>
                </article>
                <article class="readable-card">
                    <i class="fas fa-check-circle feature-icon"></i>
                    <h3>Présenter</h3>
                    <p>Rendre mes projets compréhensibles avec une interface propre et des explications utiles.</p>
                </article>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
