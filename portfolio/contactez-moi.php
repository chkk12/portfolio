<?php
$pageTitle = 'Contact - Chérif CHIKH';
$activePage = 'contact';
require __DIR__ . '/partials/header.php';
?>

<main>
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow center">Contact</p>
            <h1>Me contacter.</h1>
            <p>
                Pour une question, une opportunité ou un échange autour de mes projets,
                vous pouvez utiliser le formulaire ou les liens directs ci-dessous.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container contact-grid">
            <div>
                <p class="eyebrow">Coordonnées</p>
                <h2 class="section-title left">Restons en contact</h2>
                <p class="section-subtitle left">
                    Je suis disponible pour présenter mes projets, expliquer mon parcours ou échanger autour d’une opportunité.
                </p>
                <div class="contact-details">
                    <a href="mailto:<?= htmlspecialchars($site['email']) ?>"><i class="fas fa-envelope"></i> <?= htmlspecialchars($site['email']) ?></a>
                    <a href="tel:<?= htmlspecialchars($site['phoneHref']) ?>"><i class="fas fa-phone"></i> <?= htmlspecialchars($site['phone']) ?></a>
                    <a href="<?= htmlspecialchars($site['github']) ?>" target="_blank" rel="noopener"><i class="fab fa-github"></i> GitHub</a>
                    <a href="<?= htmlspecialchars($site['linkedin']) ?>" target="_blank" rel="noopener"><i class="fab fa-linkedin"></i> LinkedIn</a>
                </div>
            </div>

            <form action="contact.php" method="POST" id="contactForm" class="contact-form">
                <label for="name">Nom complet</label>
                <input type="text" id="name" name="name" required placeholder="Votre nom">

                <label for="email">Email</label>
                <input type="email" id="email" name="email" required placeholder="Votre email">

                <label for="subject">Sujet</label>
                <input type="text" id="subject" name="subject" required placeholder="Sujet du message">

                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" required placeholder="Votre message..."></textarea>

                <button type="submit" class="btn btn-primary btn-full">Envoyer</button>
                <div id="formMessage" class="form-message"></div>
            </form>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
