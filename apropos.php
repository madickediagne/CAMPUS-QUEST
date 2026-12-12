<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/auth.php';

$titrePage = 'À propos';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>À propos de <?= e(SITE_NOM) ?></h1>
        <p><?= e(SITE_SLOGAN) ?> — Une plateforme éducative ludique conçue en PHP 8.x.</p>
    </div>
</section>

<section class="section" style="padding-top: 1rem;">
    <div class="container grid-2">
        <article class="card">
            <h3>Notre mission</h3>
            <p>
                CAMPUS QUEST transforme la révision et la découverte de connaissances en un parcours motivant pour les étudiants,
                avec des questions ancrées dans le contexte universitaire et numérique sénégalais.
            </p>
        </article>

        <article class="card">
            <h3>Architecture pédagogique</h3>
            <p>
                Développée en <strong>PHP 8.x procédural</strong>, <strong>HTML5</strong>, <strong>CSS3</strong> et <strong>JavaScript</strong> léger,
                l'application fonctionne intégralement en local sous XAMPP sans base de données externe, en s'appuyant sur les sessions PHP sécurisées et les cookies.
            </p>
        </article>
    </div>

    <div class="container" style="margin-top: 1.5rem;">
        <article class="card">
            <h3>Engagements de sécurité</h3>
            <p>
                Même dans un cadre pédagogique sans base de données, les mots de passe sont chiffrés avec <code>password_hash()</code>,
                les formulaires sensibles sont protégés par des jetons CSRF, les affichages sont filtrés par <code>htmlspecialchars()</code>
                et les cookies ne stockent que des préférences non sensibles (thème clair ou sombre).
            </p>
        </article>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
