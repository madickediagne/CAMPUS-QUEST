<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/auth.php';

rediriger_si_connecte();

$erreurs = $_SESSION['erreurs_inscription'] ?? [];
$valeurs = $_SESSION['form_inscription'] ?? [];
unset($_SESSION['erreurs_inscription'], $_SESSION['form_inscription']);

$titrePage = 'Inscription';
require_once __DIR__ . '/includes/header.php';
?>

<section class="auth-wrapper">
    <div class="container" style="display:flex; justify-content:center;">
        <div class="auth-card">
            <h1>Créer un compte</h1>
            <p class="auth-subtitle">Rejoins <?= e(SITE_NOM) ?> et commence à accumuler des points.</p>

            <?php if (!empty($erreurs)): ?>
                <div class="alert alert-erreur" role="alert" style="margin-bottom: 1.25rem; flex-direction: column; align-items: flex-start;">
                    <strong>Veuillez corriger les erreurs suivantes :</strong>
                    <ul style="margin: 0.4rem 0 0 1.1rem; padding: 0;">
                        <?php foreach ($erreurs as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="traitement_inscription.php" method="post" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(obtenir_csrf_token()) ?>">

                <div class="form-grid">
                    <div class="form-group">
                        <label for="prenom">Prénom *</label>
                        <input
                            type="text"
                            id="prenom"
                            name="prenom"
                            class="form-control"
                            required
                            value="<?= e($valeurs['prenom'] ?? '') ?>"
                            placeholder="Ex : Moussa"
                        >
                    </div>

                    <div class="form-group">
                        <label for="nom">Nom *</label>
                        <input
                            type="text"
                            id="nom"
                            name="nom"
                            class="form-control"
                            required
                            value="<?= e($valeurs['nom'] ?? '') ?>"
                            placeholder="Ex : Ndiaye"
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Adresse e-mail *</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        required
                        value="<?= e($valeurs['email'] ?? '') ?>"
                        placeholder="etudiant@universite.sn"
                    >
                </div>

                <div class="form-group">
                    <label for="pseudo">Pseudo *</label>
                    <input
                        type="text"
                        id="pseudo"
                        name="pseudo"
                        class="form-control"
                        required
                        minlength="<?= PSEUDO_MIN_LENGTH ?>"
                        value="<?= e($valeurs['pseudo'] ?? '') ?>"
                        placeholder="Ex : moussa_dev"
                    >
                    <span class="form-hint">Minimum <?= PSEUDO_MIN_LENGTH ?> caractères (lettres, chiffres, tirets ou _).</span>
                </div>

                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe *</label>
                    <input
                        type="password"
                        id="mot_de_passe"
                        name="mot_de_passe"
                        class="form-control"
                        required
                        minlength="<?= PASSWORD_MIN_LENGTH ?>"
                        placeholder="Au moins <?= PASSWORD_MIN_LENGTH ?> caractères"
                    >
                    <span class="form-hint">Minimum <?= PASSWORD_MIN_LENGTH ?> caractères. Chiffré avec <code>password_hash()</code>.</span>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Créer mon compte</button>
            </form>

            <p style="margin: 1.25rem 0 0; text-align: center; font-size: 0.92rem; color: var(--text-muted);">
                Déjà inscrit ? <a href="connexion.php"><strong>Se connecter</strong></a>
            </p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
