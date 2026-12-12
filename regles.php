<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/auth.php';

$titrePage = 'Règles du jeu';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>Règles du jeu</h1>
        <p>Tout ce qu'il faut savoir pour marquer un maximum de points et débloquer tous les badges.</p>
    </div>
</section>

<section class="section" style="padding-top: 1rem;">
    <div class="container grid-2">
        <article class="card">
            <h3>Attribution des points</h3>
            <p>
                Chaque bonne réponse rapporte immédiatement <strong><?= POINTS_PAR_BONNE_REPONSE ?> points</strong>.
                En cas de mauvaise réponse, vous obtenez <strong>0 point</strong> (aucun point retiré) et une explication pédagogique s'affiche pour apprendre de l'erreur.
            </p>
        </article>

        <article class="card">
            <h3>Équité et anti-triche</h3>
            <p>
                La réponse correcte n'est jamais visible dans le code de la page avant validation.
                Chaque défi validé est enregistré dans votre historique de session : il est impossible de gagner deux fois les points d'une même question.
            </p>
        </article>

        <article class="card">
            <h3>Progression par niveaux</h3>
            <p>
                <strong>Débutant :</strong> 0 à 40 points<br>
                <strong>Explorateur :</strong> 50 à 90 points<br>
                <strong>Expert :</strong> 100 à 190 points<br>
                <strong>Champion :</strong> 200 points et plus.
            </p>
        </article>

        <article class="card">
            <h3>Déblocage des badges</h3>
            <p>
                Les badges (<em>Premier pas</em>, <em>Explorateur</em>, <em>Expert</em>, <em>Champion</em>) sont attribués automatiquement dès que les conditions de bonnes réponses ou de score sont atteintes.
            </p>
        </article>
    </div>

    <div class="container" style="margin-top: 2rem; text-align: center;">
        <?php if (est_connecte()): ?>
            <a href="defis.php" class="btn btn-primary">Accéder aux défis</a>
        <?php else: ?>
            <a href="inscription.php" class="btn btn-primary">Créer un compte et jouer</a>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
