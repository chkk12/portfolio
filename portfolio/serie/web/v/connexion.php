<?php ob_start(); ?>

<h1>Connexion</h1>

<?php if (!empty($erreur)): ?>
    <p style="color:red"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="post" action="index.php">
    <div>
        <label for="identifiant">Identifiant :</label>
        <input type="text" id="identifiant" name="identifiant"
               value="<?= htmlspecialchars($_POST['identifiant'] ?? '') ?>"
               required>
    </div>
    <div>
        <label for="motdepasse">Mot de passe :</label>
        <input type="password" id="motdepasse" name="motdepasse" required>
    </div>
    <div>
        <button type="submit">Se connecter</button>
    </div>
</form>

<p>Pas encore de compte ? <a href="inscription.php">Créer un compte</a></p>

<?php $content = ob_get_clean(); ?>
<?php require 'template/layout.php'; ?>
