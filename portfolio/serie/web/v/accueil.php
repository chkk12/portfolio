<?php ob_start(); ?>
<?php $nomUtilisateur = trim($user->getNomComplet()) ?: $user->getIdentifiant(); ?>

<h1>Bienvenue, <?= htmlspecialchars($nomUtilisateur) ?></h1>

<p><a href="deconnexion.php">Se deconnecter</a></p>

<h2>Liste des series</h2>

<?php if (empty($series)): ?>
    <p>Aucune serie disponible.</p>
    <p>Si tu es sur InfinityFree, importe le fichier <strong>serie/bd/serie-mysql.sql</strong> dans phpMyAdmin, puis recharge cette page.</p>
<?php else: ?>
    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>Image</th>
                <th>Titre (FR)</th>
                <th>Titre (VO)</th>
                <th>Annee</th>
                <th>Saisons</th>
                <th>Episodes</th>
                <th>Detail</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($series as $s): ?>
            <tr>
                <td>
                    <?php if ($s->getImage()): ?>
                        <img src="<?= htmlspecialchars($s->getImage()) ?>" alt="<?= htmlspecialchars($s->getTitreFr()) ?>" width="80">
                    <?php else: ?>
                        <span><?= htmlspecialchars($s->getTitreFr()) ?></span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($s->getTitreFr()) ?></td>
                <td><?= htmlspecialchars($s->getTitreVo()) ?></td>
                <td><?= htmlspecialchars($s->getAnneeCreation()) ?></td>
                <td><?= htmlspecialchars($s->getNbSaisons()) ?></td>
                <td><?= htmlspecialchars($s->getNbEpisodes()) ?></td>
                <td><a href="serie.php?id=<?= htmlspecialchars($s->getIdSerie()) ?>">Voir</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php $content = ob_get_clean(); ?>
<?php require 'template/layout.php'; ?>
