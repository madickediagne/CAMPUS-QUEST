<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/auth.php';

rediriger_si_connecte();

$dernierIdentifiant = $_SESSION['form_connexion_identifiant'] ?? '';
unset($_SESSION['form_connexion_identifiant']);

$titrePage = 'Connexion';
require_once __DIR__ . '/includes/header.php';
?>

<section class="auth-wrapper">
    <div class="container" style="display:flex; justify-content:center;">
        <div class="auth-card">
            <h1>Connexion</h1>
            <p class="auth-subtitle">Connecte-toi avec ton pseudo ou ton adresse e-mail.</p>

            <form action="traitement_connexion.php" method="post" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(obtenir_csrf_token()) ?>">

                <div class="form-group">
                    <label for="identifiant">Pseudo ou adresse e-mail *</label>
                    <input
                        type="text"
                        id="identifiant"
                        name="identifiant"
                        class="form-control"
                        required
                        value="<?= e($dernierIdentifiant) ?>"
                        placeholder="Ex : awa_demo ou demo@campusquest.sn"
                    >
                </div>

                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe *</label>
                    <input
                        type="password"
                        id="mot_de_passe"
                        name="mot_de_passe"
                        class="form-control"
                        required
                        placeholder="Votre mot de passe"
                    >
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Se connecter</button>
            </form>

            <div class="demo-box">
                <strong>Profil de démonstration (Jury) :</strong><br>
                Pseudo : <code>awa_demo</code> (ou e-mail <code>demo@campusquest.sn</code>)<br>
                Mot de passe : <code>Demo2026!</code>
            </div>

            <p style="margin: 1.25rem 0 0; text-align: center; font-size: 0.92rem; color: var(--text-muted);">
                Pas encore de compte ? <a href="inscription.php"><strong>Créer un compte</strong></a>
            </p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
