<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/auth.php';

if (isset($_GET['deconnecte']) && $_GET['deconnecte'] === '1') {
    definir_flash('info', 'Vous avez été déconnecté en toute sécurité.');
}

$titrePage = 'Accueil';
require_once __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="hero-badge">Plateforme EdTech &amp; Gaming Académique</span>
            <h1>Relève le défi avec <span><?= e(SITE_NOM) ?></span></h1>
            <p class="hero-lead">
                <strong><?= e(SITE_SLOGAN) ?>.</strong> Teste tes connaissances en culture générale, vie étudiante,
                logique et informatique. Cumule des points, franchis les paliers et débloque tous les badges du campus !
            </p>
            <div class="hero-actions">
                <?php if (est_connecte()): ?>
                    <a href="defis.php" class="btn btn-primary btn-lg">Continuer les défis</a>
                    <a href="dashboard.php" class="btn btn-outline btn-lg">Mon tableau de bord</a>
                <?php else: ?>
                    <a href="inscription.php" class="btn btn-primary btn-lg">Commencer l'aventure</a>
                    <a href="connexion.php" class="btn btn-outline btn-lg">Se connecter</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="hero-card">
            <h2 style="margin-top:0; font-size:1.25rem;">Aperçu de l'arène</h2>
            <p style="color:#CBD5F1; margin-bottom:0;">
                Une expérience interactive conçue pour les étudiants, 100 % en français et prête pour l'apprentissage actif.
            </p>
            <div class="hero-stats">
                <div class="stat-mini">
                    <strong>4</strong>
                    <span>Catégories de défis</span>
                </div>
                <div class="stat-mini">
                    <strong>+<?= POINTS_PAR_BONNE_REPONSE ?> pts</strong>
                    <span>Par bonne réponse</span>
                </div>
                <div class="stat-mini">
                    <strong>4</strong>
                    <span>Niveaux à gravir</span>
                </div>
                <div class="stat-mini">
                    <strong>4</strong>
                    <span>Badges à débloquer</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>4 catégories de défis adaptées aux étudiants</h2>
            <p>Explore des questions variées alliant savoirs universitaires, culture sénégalaise, logique et numérique.</p>
        </div>

        <div class="grid-4">
            <?php foreach (CATEGORIES_DEFIS as $categorie): ?>
                <article class="card">
                    <div class="card-icon"><?= e($categorie['icone']) ?></div>
                    <h3><?= e($categorie['nom']) ?></h3>
                    <p><?= e($categorie['description']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <h2>Système de points, niveaux et récompenses</h2>
            <p>Chaque bonne réponse rapporte <strong><?= POINTS_PAR_BONNE_REPONSE ?> points</strong> (0 point en cas d'erreur, sans pénalité). Une question réussie ne peut être validée qu'une seule fois.</p>
        </div>

        <div class="grid-4" style="margin-bottom: 2.5rem;">
            <?php foreach (NIVEAUX_CONFIG as $niveau): ?>
                <article class="card">
                    <span class="level-pill">
                        <?= $niveau['max'] !== null ? e($niveau['min'] . ' à ' . $niveau['max'] . ' pts') : e($niveau['min'] . '+ pts') ?>
                    </span>
                    <h3><?= e($niveau['nom']) ?></h3>
                    <p><?= e($niveau['description']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="grid-4">
            <?php foreach (BADGES_CONFIG as $badge): ?>
                <article class="card badge-card">
                    <div class="badge-emoji"><?= e($badge['icone']) ?></div>
                    <h3>Badge <?= e($badge['nom']) ?></h3>
                    <p><?= e($badge['condition']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Comment jouer ?</h2>
            <p>Trois étapes simples pour démarrer ton parcours sur CAMPUS QUEST.</p>
        </div>

        <div class="grid-3">
            <article class="card">
                <div class="step-number">1</div>
                <h3>Crée ton profil</h3>
                <p>Inscris-toi en quelques secondes avec ton pseudo étudiant ou connecte-toi avec le compte de démonstration.</p>
            </article>
            <article class="card">
                <div class="step-number">2</div>
                <h3>Relève les défis</h3>
                <p>Réponds aux QCM des 4 catégories. Découvre immédiatement l'explication pédagogique après chaque validation.</p>
            </article>
            <article class="card">
                <div class="step-number">3</div>
                <h3>Progresse &amp; Personnalise</h3>
                <p>Suis ton score, ton niveau et tes badges sur ton tableau de bord, et choisis ton thème clair ou sombre.</p>
            </article>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
