<?php
require __DIR__ . '/projects-data.php';

$slug = $_GET['projet'] ?? '';
$project = null;

foreach ($projects as $item) {
    if ($item['slug'] === $slug) {
        $project = $item;
        break;
    }
}

if (!$project) {
    http_response_code(404);
}

$hasDemo = $project && !empty($project['demo']) && $project['demo'] !== '#';
$demoLabel = ($hasDemo && str_contains($project['demo'], 'github.com')) ? 'Voir les fichiers' : 'Voir le projet';
$pageTitle = ($project ? $project['title'] : 'Projet introuvable') . ' - ChÃ©rif CHIKH';
$activePage = 'projets';
require __DIR__ . '/partials/header.php';
?>

<main>
    <?php if (!$project): ?>
        <section class="page-hero">
            <div class="container">
                <p class="eyebrow center">Erreur</p>
                <h1>Projet introuvable</h1>
                <p>Le projet demandÃ© nâ€™existe pas ou le lien nâ€™est plus valide.</p>
                <div class="hero-buttons center-buttons">
                    <a href="projets.php" class="btn btn-primary">Retour aux projets</a>
                </div>
            </div>
        </section>
    <?php else: ?>
        <section class="project-detail-hero">
            <div class="container">
                <a href="projets.php" class="back-link"><i class="fas fa-arrow-left"></i> Retour aux projets</a>
                <div class="project-detail-grid">
                    <div class="project-detail-copy">
                        <p class="eyebrow"><?= htmlspecialchars($project['type']) ?></p>
                        <h1><?= htmlspecialchars($project['title']) ?></h1>
                        <p class="project-lead"><?= htmlspecialchars($project['description']) ?></p>

                        <div class="tags">
                            <?php foreach ($project['tags'] as $tag): ?>
                                <span class="tag"><?= htmlspecialchars($tag) ?></span>
                            <?php endforeach; ?>
                        </div>

                        <div class="project-actions detail-actions">
                            <a href="<?= htmlspecialchars($project['github']) ?>" class="btn btn-dark" target="_blank" rel="noopener">
                                <i class="fab fa-github"></i> Voir le GitHub
                            </a>
                            <a href="<?= htmlspecialchars($hasDemo ? $project['demo'] : '#') ?>"
                               class="btn <?= $hasDemo ? 'btn-primary' : 'btn-disabled' ?>"
                               <?= $hasDemo ? 'target="_blank" rel="noopener"' : 'aria-disabled="true"' ?>>
                                <i class="fas fa-arrow-up-right-from-square"></i>
                                <?= $hasDemo ? htmlspecialchars($demoLabel) : 'Fichiers a ajouter' ?>
                            </a>
                            <a href="<?= htmlspecialchars($project['cdg'] ?? '#') ?>" class="btn btn-outline" download>
                                <i class="fas fa-file-pdf"></i> Telecharger le CDG
                            </a>
                        </div>
                    </div>

                    <div class="detail-visuals">
                        <?php if (!empty($project['image'])): ?>
                            <img class="detail-image detail-placeholder-main" src="<?= htmlspecialchars($project['image']) ?>" alt="<?= htmlspecialchars($project['title']) ?>">
                        <?php else: ?>
                            <div class="detail-placeholder detail-placeholder-main">
                                <i class="fas fa-image"></i>
                                <span>Image principale du projet</span>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($project['image2'])): ?>
                            <img class="detail-image detail-placeholder-small" src="<?= htmlspecialchars($project['image2']) ?>" alt="<?= htmlspecialchars($project['title']) ?>">
                        <?php else: ?>
                            <div class="detail-placeholder detail-placeholder-small">
                                <i class="fas fa-image"></i>
                                <span>DeuxiÃ¨me image</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <section class="section section-alt">
            <div class="container project-readable">
                <div>
                    <p class="eyebrow">PrÃ©sentation</p>
                    <h2 class="section-title left">Ce que montre ce projet</h2>
                </div>

                <div class="readable-card">
                    <p><?= htmlspecialchars($project['description']) ?></p>
                    <ul class="clean-list">
                        <?php foreach ($project['details'] as $detail): ?>
                            <li><?= htmlspecialchars($detail) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>

