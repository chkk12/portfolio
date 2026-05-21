<article class="project-card">
    <div class="project-card-top">
        <span class="project-icon"><i class="fas <?= htmlspecialchars($project['icon']) ?>"></i></span>
        <span class="project-type"><?= htmlspecialchars($project['type']) ?></span>
    </div>

    <strong><?= htmlspecialchars($project['title']) ?></strong>
    <p><?= htmlspecialchars($project['intro']) ?></p>

    <div class="tags">
        <?php foreach ($project['tags'] as $tag): ?>
            <span class="tag"><?= htmlspecialchars($tag) ?></span>
        <?php endforeach; ?>
    </div>

    <div class="project-card-actions">
        <a class="project-open" href="projet.php?projet=<?= urlencode($project['slug']) ?>">
            Voir le projet <i class="fas fa-arrow-right"></i>
        </a>
        <a class="btn btn-outline btn-small" href="<?= htmlspecialchars($project['cdg'] ?? '#') ?>" download>
            <i class="fas fa-file-pdf"></i> CDG
        </a>
    </div>
</article>
