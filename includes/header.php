<?php
/**
 * En-tête commun HTML5 et barre de navigation responsive.
 * Lit automatiquement la préférence de thème depuis le cookie.
 */
$themeActuel = obtenir_theme_actuel();
$utilisateur = obtenir_utilisateur_connecte();
$pageCourante = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$titrePage = isset($titrePage) ? $titrePage . ' — ' . SITE_NOM : SITE_NOM . ' — ' . SITE_SLOGAN;
$messagesFlash = recuperer_flash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titrePage) ?></title>
    <link rel="icon" type="image/svg+xml" href="images/logo.svg">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="theme-<?= e($themeActuel) ?>">
    <a class="skip-link" href="#contenu-principal">Aller au contenu principal</a>

    <header class="site-header">
        <div class="container nav-container">
            <a href="index.php" class="brand" aria-label="Accueil CAMPUS QUEST">
                <img src="images/logo.svg" alt="Logo CAMPUS QUEST" class="brand-logo" width="40" height="40">
                <div class="brand-text">
                    <span class="brand-name"><?= e(SITE_NOM) ?></span>
                    <span class="brand-slogan"><?= e(SITE_SLOGAN) ?></span>
                </div>
            </a>

            <button class="nav-toggle" id="nav-toggle" type="button" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="nav-menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="nav-menu" id="nav-menu" aria-label="Navigation principale">
                <ul class="nav-links">
                    <li><a href="index.php" class="<?= $pageCourante === 'index.php' ? 'active' : '' ?>">Accueil</a></li>
                    <li><a href="regles.php" class="<?= $pageCourante === 'regles.php' ? 'active' : '' ?>">Règles</a></li>
                    <li><a href="apropos.php" class="<?= $pageCourante === 'apropos.php' ? 'active' : '' ?>">À propos</a></li>
                    <?php if ($utilisateur !== null): ?>
                        <li><a href="defis.php" class="<?= $pageCourante === 'defis.php' ? 'active' : '' ?>">Défis</a></li>
                        <li><a href="dashboard.php" class="<?= $pageCourante === 'dashboard.php' ? 'active' : '' ?>">Tableau de bord</a></li>
                    <?php endif; ?>
                </ul>

                <div class="nav-actions">
                    <form action="preferences.php" method="post" class="theme-switch-form">
                        <input type="hidden" name="csrf_token" value="<?= e(obtenir_csrf_token()) ?>">
                        <input type="hidden" name="theme" value="<?= $themeActuel === 'clair' ? 'sombre' : 'clair' ?>">
                        <input type="hidden" name="redirect" value="<?= e($pageCourante) ?>">
                        <button type="submit" class="btn btn-icon" title="Changer de thème (<?= $themeActuel === 'clair' ? 'Passer en mode sombre' : 'Passer en mode clair' ?>)" aria-label="Changer de thème">
                            <?= $themeActuel === 'clair' ? 'Sombre' : 'Clair' ?>
                        </button>
                    </form>

                    <?php if ($utilisateur !== null): ?>
                        <span class="user-pill" title="Score actuel">
                            <strong><?= e($utilisateur['pseudo']) ?></strong> · <?= (int) $utilisateur['score'] ?> pts
                        </span>
                        <a href="deconnexion.php" class="btn btn-outline btn-sm">Déconnexion</a>
                    <?php else: ?>
                        <a href="connexion.php" class="btn btn-outline btn-sm">Se connecter</a>
                        <a href="inscription.php" class="btn btn-primary btn-sm">Inscription</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>

    <main id="contenu-principal" class="main-content">
        <?php if (!empty($messagesFlash)): ?>
            <div class="container flash-stack" aria-live="polite">
                <?php foreach ($messagesFlash as $flash): ?>
                    <div class="alert alert-<?= e($flash['type']) ?>" role="alert">
                        <span class="alert-text"><?= e($flash['message']) ?></span>
                        <button type="button" class="alert-close" aria-label="Fermer le message">&times;</button>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
