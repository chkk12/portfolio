<?php
session_start();
require_once __DIR__ . '/database.php';

$next = $_POST['next'] ?? $_GET['next'] ?? 'admin.php';

if ($next === '' || preg_match('/^https?:\/\//i', $next) || strpos($next, 'login.php') !== false || strpos($next, 'logout.php') !== false) {
    $next = 'admin.php';
}

if (!empty($_SESSION['user_id'])) {
    header('Location: ' . $next);
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['utilisateur'] ?? '');
    $password = $_POST['mot_de_passe'] ?? '';
    $user = $username !== '' ? find_user_by_username($username) : null;

    if ($user && password_verify($password, $user['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['utilisateur'] = $user['utilisateur'];
        header('Location: ' . $next);
        exit;
    }

    $error = 'Utilisateur ou mot de passe incorrect.';
}

$pageTitle = 'Connexion - Cherif CHIKH';
$activePage = 'login';
require __DIR__ . '/partials/header.php';
?>

<main>
    <section class="page-hero auth-hero">
        <div class="container auth-container">
            <p class="eyebrow center">Administration</p>
            <h1>Connexion</h1>
            <p>Connecte-toi pour acceder a l'espace d'administration du portfolio.</p>

            <form action="login.php" method="POST" class="contact-form auth-form">
                <input type="hidden" name="next" value="<?= htmlspecialchars($next) ?>">

                <?php if ($error): ?>
                    <div class="form-message error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <?php if (!db_connection()): ?>
                    <div class="form-message error">
                        <?= htmlspecialchars(db_connection_status_message()) ?>
                    </div>
                <?php endif; ?>

                <label for="utilisateur">Utilisateur</label>
                <input type="text" id="utilisateur" name="utilisateur" required autocomplete="username">

                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required autocomplete="current-password">

                <button type="submit" class="btn btn-primary btn-full">Se connecter</button>
            </form>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
