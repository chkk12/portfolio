<?php ob_start(); ?>

<p>
    <a href="accueil.php">&larr; Accueil</a> |
    <a href="serie.php?id=<?= htmlspecialchars($serie->getIdSerie()) ?>">&larr; Fiche série</a>
</p>

<h1><?= htmlspecialchars($serie->getTitreFr()) ?> — Saison <?= htmlspecialchars($num_saison) ?></h1>

<!-- Sélecteur de saison -->
<p>
    <?php for ($i = 1; $i <= $serie->getNbSaisons(); $i++): ?>
        <?php if ($i == $num_saison): ?>
            <strong>Saison <?= $i ?></strong>
        <?php else: ?>
            <a href="saisons.php?id=<?= htmlspecialchars($serie->getIdSerie()) ?>&saison=<?= $i ?>">Saison <?= $i ?></a>
        <?php endif; ?>
        <?php if ($i < $serie->getNbSaisons()): ?> | <?php endif; ?>
    <?php endfor; ?>
</p>

<!-- Infos saison -->
<?php if ($saison): ?>
<table border="1" cellpadding="6">
    <tr><th>Nb épisodes</th>        <td><?= htmlspecialchars($saison->getNbEpisodes()) ?></td></tr>
    <tr><th>Début tournage</th>     <td><?= htmlspecialchars($saison->getDateDebutTournage() ?? 'N/A') ?></td></tr>
    <tr><th>Fin tournage</th>       <td><?= htmlspecialchars($saison->getDateFinTournage() ?? 'N/A') ?></td></tr>
    <tr><th>Producteur(s)</th>      <td><?= htmlspecialchars($saison->getProducteurs() ?? 'N/A') ?></td></tr>
</table>
<?php endif; ?>

<!-- Liste des épisodes -->
<h2>Épisodes</h2>

<?php if (empty($episodes)): ?>
    <p>Aucun épisode disponible.</p>
<?php else: ?>
    <?php foreach ($episodes as $ep): ?>
    <div style="border:1px solid #ccc; margin:10px 0; padding:10px;">
        <?php if ($ep->getImage()): ?>
            <?php if ($ep->getUrlVideo()): ?>
                <a href="<?= htmlspecialchars($ep->getUrlVideo()) ?>">
                    <img src="<?= htmlspecialchars($ep->getImage()) ?>" alt="Épisode <?= htmlspecialchars($ep->getNumEpisode()) ?>" width="120">
                </a>
            <?php else: ?>
                <img src="<?= htmlspecialchars($ep->getImage()) ?>" alt="Épisode <?= htmlspecialchars($ep->getNumEpisode()) ?>" width="120">
            <?php endif; ?>
        <?php else: ?>
            <?php if ($ep->getUrlVideo()): ?>
                <a href="<?= htmlspecialchars($ep->getUrlVideo()) ?>"> Voir la vidéo</a>
            <?php endif; ?>
        <?php endif; ?>
        <strong>Épisode <?= htmlspecialchars($ep->getNumEpisode()) ?> :
            <?= htmlspecialchars($ep->getTitre()) ?> / <?= htmlspecialchars($ep->getTitreFr()) ?>
        </strong><br>
        <?php if ($ep->getResume()): ?>
            <p><?= htmlspecialchars($ep->getResume()) ?></p>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php $content = ob_get_clean(); ?>
<?php require 'template/layout.php'; ?>
