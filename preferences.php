<?php
/**
 * Traitement des préférences du participant.
 * Lecture et écriture du cookie de thème (clair / sombre).
 * Accepte les soumissions POST depuis n'importe quelle page via le header.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/auth.php';

// --- Traitement du formulaire POST (depuis le header ou cette page) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifier_csrf_token($_POST['csrf_token'] ?? null)) {
        definir_flash('erreur', 'Jeton de sécurité invalide.');
    } else {
        $themeChoisi = trim($_POST['theme'] ?? '');
        if ($themeChoisi === 'clair' || $themeChoisi === 'sombre') {
            // Enregistrement du cookie : 7 jours minimum, non accessible en JS, SameSite=Lax
            setcookie(
                COOKIE_THEME_NOM,
                $themeChoisi,
                [
                    'expires'  => time() + COOKIE_THEME_DUREE,
                    'path'     => '/',
                    'secure'   => false,
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]
            );
            // On met à jour $_COOKIE immédiatement pour la page suivante
            $_COOKIE[COOKIE_THEME_NOM] = $themeChoisi;
            definir_flash('succes', 'Thème ' . ($themeChoisi === 'sombre' ? 'sombre' : 'clair') . ' activé et mémorisé pour 7 jours.');
        } else {
            definir_flash('erreur', 'Valeur de thème non reconnue.');
        }
    }

    // Redirection vers la page d'origine ou preferences.php
    $redirect = $_POST['redirect'] ?? 'preferences.php';
    // Sécurité : on n'accepte que des noms de fichiers PHP locaux
    $redirect = basename($redirect);
    if (!preg_match('/^[a-z0-9_]+\.php$/i', $redirect)) {
        $redirect = 'preferences.php';
    }
    header('Location: ' . $redirect);
    exit;
}

// --- Affichage de la page de préférences ---
$themeActuelAffichage = obtenir_theme_actuel();
$titrePage = 'Préférences';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>Préférences</h1>
        <p>Personnalisez votre expérience sur <?= e(SITE_NOM) ?>. Votre choix est enregistré pendant 7 jours via un cookie.</p>
    </div>
</section>

<section class="section" style="padding-top: 1rem;">
    <div class="container" style="display:flex; justify-content:center;">
        <div class="auth-card">
            <h2 style="margin-top:0; font-size:1.3rem;">Apparence de l'interface</h2>
            <p style="color: var(--text-muted); margin-bottom: 1.25rem;">
                Thème actuellement actif :
                <strong><?= $themeActuelAffichage === 'sombre' ? 'Mode sombre' : 'Mode clair' ?></strong>
            </p>

            <div class="theme-choices">
                <!-- Thème clair -->
                <form action="preferences.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(obtenir_csrf_token()) ?>">
                    <input type="hidden" name="theme" value="clair">
                    <input type="hidden" name="redirect" value="preferences.php">
                    <button
                        type="submit"
                        class="theme-choice-btn <?= $themeActuelAffichage === 'clair' ? 'theme-choice-active' : '' ?>"
                    >
                        <div class="theme-preview theme-preview-clair">
                            <div class="tp-header"></div>
                            <div class="tp-body">
                                <div class="tp-line"></div>
                                <div class="tp-line short"></div>
                                <div class="tp-card"></div>
                            </div>
                        </div>
                        <span class="theme-choice-label">Mode clair</span>
                        <?php if ($themeActuelAffichage === 'clair'): ?>
                            <span class="tag tag-succes" style="margin-top:0.35rem;">Actif</span>
                        <?php endif; ?>
                    </button>
                </form>

                <!-- Thème sombre -->
                <form action="preferences.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(obtenir_csrf_token()) ?>">
                    <input type="hidden" name="theme" value="sombre">
                    <input type="hidden" name="redirect" value="preferences.php">
                    <button
                        type="submit"
                        class="theme-choice-btn <?= $themeActuelAffichage === 'sombre' ? 'theme-choice-active' : '' ?>"
                    >
                        <div class="theme-preview theme-preview-sombre">
                            <div class="tp-header"></div>
                            <div class="tp-body">
                                <div class="tp-line"></div>
                                <div class="tp-line short"></div>
                                <div class="tp-card"></div>
                            </div>
                        </div>
                        <span class="theme-choice-label">Mode sombre</span>
                        <?php if ($themeActuelAffichage === 'sombre'): ?>
                            <span class="tag tag-succes" style="margin-top:0.35rem;">Actif</span>
                        <?php endif; ?>
                    </button>
                </form>
            </div>

            <div class="demo-box" style="margin-top: 1.5rem;">
                <strong>Comment fonctionne ce cookie ?</strong><br>
                Le cookie <code><?= e(COOKIE_THEME_NOM) ?></code> est enregistré dans votre navigateur
                pendant <strong>7 jours</strong>. Il ne contient que la valeur <code>"clair"</code> ou
                <code>"sombre"</code> — aucune donnée personnelle ni mot de passe n'est stocké dans les cookies.
                La lecture se fait via <code>$_COOKIE</code> en PHP, et l'écriture via <code>setcookie()</code>.
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
