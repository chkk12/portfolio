<?php ob_start(); ?>

<p><a href="accueil.php">&larr; Retour à l'accueil</a></p>

<h1><?= htmlspecialchars($serie->getTitreFr()) ?></h1>

<?php if ($serie->getImage()): ?>
    <img src="<?= htmlspecialchars($serie->getImage()) ?>" alt="<?= htmlspecialchars($serie->getTitreFr()) ?>" width="200">
<?php endif; ?>

<table border="1" cellpadding="6">
    <tr><th>Créateur</th>        <td><?= htmlspecialchars($serie->getCreateur()) ?></td></tr>
    <tr><th>Titre FR</th>        <td><?= htmlspecialchars($serie->getTitreFr()) ?></td></tr>
    <tr><th>Titre VO</th>        <td><?= htmlspecialchars($serie->getTitreVo()) ?></td></tr>
    <tr><th>Année de création</th><td><?= htmlspecialchars($serie->getAnneeCreation()) ?></td></tr>
    <tr><th>Nb saisons</th>      <td><?= htmlspecialchars($serie->getNbSaisons()) ?></td></tr>
    <tr><th>Nb épisodes</th>     <td><?= htmlspecialchars($serie->getNbEpisodes()) ?></td></tr>
    <tr><th>Durée épisode</th>   <td><?= htmlspecialchars($serie->getDureeEpisode()) ?> min</td></tr>
    <tr><th>Genre</th>           <td><?= htmlspecialchars($serie->getGenre()) ?></td></tr>
    <tr><th>Pays d'origine</th>  <td><?= htmlspecialchars($serie->getPaysOrigine()) ?></td></tr>
    <tr>
        <th>Diffusion</th>
        <td>
            <?php foreach ($chaines as $c): ?>
                <?= htmlspecialchars($c->getNom()) ?> (<?= htmlspecialchars($c->getPays()) ?>)<br>
            <?php endforeach; ?>
        </td>
    </tr>
    <?php if ($serie->getResume()): ?>
    <tr><th>Résumé</th>          <td><?= htmlspecialchars($serie->getResume()) ?></td></tr>
    <?php endif; ?>
</table>

<p><a href="saisons.php?id=<?= htmlspecialchars($serie->getIdSerie()) ?>&saison=1">Voir les saisons / épisodes</a></p>

<?php $content = ob_get_clean(); ?>
<?php require 'template/layout.php'; ?>
