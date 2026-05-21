<?php
$pageTitle = 'Compétences - Chérif CHIKH';
$activePage = 'competences';
require __DIR__ . '/partials/header.php';
?>

<main>
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow center">Compétences</p>
            <h1>Mes bases techniques et blocs de compétences BTS SIO.</h1>
            <p>
                Cette page regroupe les technologies que je pratique et les blocs de compétences du BTS SIO,
                pour montrer ce que je sais mobiliser dans un projet informatique.
            </p>
        </div>
    </section>

    <section class="section section-alt">
        <div class="container">
            <p class="eyebrow center">Bases techniques</p>
            <h2 class="section-title">Mes outils principaux</h2>
            <div class="skills-grid">
                <?php foreach ($technicalSkills as $skill): ?>
                    <article class="skill-card">
                        <i class="<?= htmlspecialchars($skill['icon']) ?>"></i>
                        <h3><?= htmlspecialchars($skill['title']) ?></h3>
                        <p><?= htmlspecialchars($skill['text']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Référentiel BTS SIO</p>
                    <h2 class="section-title left">Blocs de compétences</h2>
                </div>
                <p>
                    Ces blocs détaillent les activités attendues autour du patrimoine informatique,
                    de l’assistance, du projet, du déploiement et du développement professionnel.
                </p>
            </div>

            <div class="competency-grid">
                <?php foreach ($competencyBlocks as $block): ?>
                    <article class="competency-card">
                        <div class="competency-card-top">
                            <span><?= htmlspecialchars($block['code']) ?> • <?= htmlspecialchars($block['number']) ?></span>
                            <i class="fas fa-circle-check"></i>
                        </div>
                        <h3><?= htmlspecialchars($block['code']) ?> - <?= htmlspecialchars($block['title']) ?></h3>
                        <p><?= htmlspecialchars($block['summary']) ?></p>
                        <ul>
                            <?php foreach ($block['items'] as $item): ?>
                                <li><?= htmlspecialchars($item) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
