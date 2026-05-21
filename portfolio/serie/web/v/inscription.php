<?php ob_start(); ?>

<h1>Créer un compte</h1>

<?php if (!empty($erreur)): ?>
    <p style="color:red"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<?php if (!empty($succes)): ?>
    <p style="color:green"><?= htmlspecialchars($succes) ?></p>
    <p><a href="index.php">Se connecter</a></p>
<?php else: ?>

<form method="post" action="inscription.php">
    <div>
        <label for="identifiant">Identifiant * :</label>
        <input type="text" id="identifiant" name="identifiant"
               value="<?= htmlspecialchars($_POST['identifiant'] ?? '') ?>"
               required minlength="3">
    </div>
    <div>
        <label for="prenom">Prénom * :</label>
        <input type="text" id="prenom" name="prenom"
               value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>"
               required>
    </div>
    <div>
        <label for="nom">Nom * :</label>
        <input type="text" id="nom" name="nom"
               value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>"
               required>
    </div>
    <div>
        <label for="motdepasse">Mot de passe * (min. 6 caractères) :</label>
        <input type="password" id="motdepasse" name="motdepasse" required minlength="6">
    </div>
    <div>
        <label for="confirmation">Confirmer le mot de passe * :</label>
        <input type="password" id="confirmation" name="confirmation" required minlength="6">
    </div>
    <div>
        <button type="submit">Créer le compte</button>
    </div>
</form>

<p>Déjà un compte ? <a href="index.php">Se connecter</a></p>

<?php endif; ?>

<?php $content = ob_get_clean(); ?>
<?php require 'template/layout.php'; ?>
