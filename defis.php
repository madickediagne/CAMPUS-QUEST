<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/questions.php';

// Page privée : accès réservé aux participants connectés
exiger_connexion();

$utilisateur = obtenir_utilisateur_connecte();
$userId = $utilisateur['id'];

// Gestion de l'action bonus : recommencer une partie
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'recommencer') {
    if (!verifier_csrf_token($_POST['csrf_token'] ?? null)) {
        definir_flash('erreur', 'Jeton de sécurité invalide.');
        header('Location: defis.php');
        exit;
    }

    $_SESSION['comptes'][$userId]['score'] = 0;
    $_SESSION['comptes'][$userId]['bonnes_reponses'] = 0;
    $_SESSION['comptes'][$userId]['defis_repondus'] = [];
    $_SESSION['comptes'][$userId]['badges'] = [];
    unset($_SESSION['ordre_questions'], $_SESSION['dernier_resultat_defi']);
    synchroniser_session_utilisateur($userId);

    definir_flash('info', 'Votre partie a été réinitialisée. Bonne chance pour cette nouvelle série !');
    header('Location: defis.php');
    exit;
}

// Filtre par catégorie (optionnel)
$categorieFiltre = $_GET['categorie'] ?? 'toutes';
if ($categorieFiltre !== 'toutes' && !array_key_exists($categorieFiltre, CATEGORIES_DEFIS)) {
    $categorieFiltre = 'toutes';
}

$toutesQuestions = obtenir_toutes_questions();
$ordreIds = obtenir_ordre_questions_session();
$defisRepondus = $utilisateur['defis_repondus'] ?? [];

// Indexation rapide des questions par ID
$questionsParId = [];
foreach ($toutesQuestions as $q) {
    $questionsParId[$q['id']] = $q;
}

// Sélection de la prochaine question non répondue (selon l'ordre aléatoire et le filtre)
$questionCourante = null;
$totalFiltre = 0;
$repondusFiltre = 0;

foreach ($ordreIds as $qid) {
    if (!isset($questionsParId[$qid])) {
        continue;
    }
    $q = $questionsParId[$qid];
    if ($categorieFiltre !== 'toutes' && $q['categorie'] !== $categorieFiltre) {
        continue;
    }
    $totalFiltre++;
    if (isset($defisRepondus[$qid])) {
        $repondusFiltre++;
    } elseif ($questionCourante === null) {
        $questionCourante = $q;
    }
}

$totalGlobal = count($toutesQuestions);
$repondusGlobal = count($defisRepondus);
$progressionPourcent = $totalGlobal > 0 ? (int) round(($repondusGlobal / $totalGlobal) * 100) : 0;

// Récupération du dernier résultat pour afficher le feedback pédagogique
$dernierResultat = $_SESSION['dernier_resultat_defi'] ?? null;
unset($_SESSION['dernier_resultat_defi']);

$niveauInfo = calculer_niveau((int) $utilisateur['score']);

$titrePage = 'Défis';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container" style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1>Arène des défis</h1>
            <p>Réponds aux questions, gagne +<?= POINTS_PAR_BONNE_REPONSE ?> points par bonne réponse et débloque tes badges.</p>
        </div>
        <div style="display:flex; gap:0.65rem; flex-wrap:wrap; align-items:center;">
            <span class="user-pill">Score : <strong><?= (int) $utilisateur['score'] ?> pts</strong></span>
            <span class="user-pill">Niveau : <strong><?= e($niveauInfo['actuel']['nom']) ?></strong></span>
            <a href="dashboard.php" class="btn btn-outline btn-sm">Tableau de bord</a>
        </div>
    </div>
</section>

<section class="section" style="padding-top: 0.75rem;">
    <div class="container">
        <!-- Barre de progression globale -->
        <div class="card" style="margin-bottom: 1.5rem;">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.5rem; margin-bottom:0.6rem;">
                <strong>Progression globale : <?= $repondusGlobal ?> / <?= $totalGlobal ?> défis réalisés</strong>
                <span style="color: var(--text-muted); font-size:0.9rem;"><?= $progressionPourcent ?> % complété</span>
            </div>
            <div class="progress-track" role="progressbar" aria-valuenow="<?= $progressionPourcent ?>" aria-valuemin="0" aria-valuemax="100">
                <div class="progress-fill" style="width: <?= $progressionPourcent ?>%;"></div>
            </div>

            <!-- Filtres par catégorie -->
            <div style="display:flex; flex-wrap:wrap; gap:0.5rem; margin-top:1.15rem;">
                <a href="defis.php?categorie=toutes" class="btn btn-sm <?= $categorieFiltre === 'toutes' ? 'btn-primary' : 'btn-outline' ?>">
                    Toutes (<?= $totalGlobal ?>)
                </a>
                <?php foreach (CATEGORIES_DEFIS as $cleCat => $cat): ?>
                    <a href="defis.php?categorie=<?= e($cleCat) ?>" class="btn btn-sm <?= $categorieFiltre === $cleCat ? 'btn-primary' : 'btn-outline' ?>">
                        <?= e($cat['nom']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Feedback visuel après soumission -->
        <?php if ($dernierResultat !== null): ?>
            <div class="alert <?= $dernierResultat['est_correcte'] ? 'alert-succes' : 'alert-erreur' ?>" style="margin-bottom: 1.5rem; flex-direction: column; align-items: flex-start;">
                <strong style="font-size: 1.05rem;">
                    <?= e($dernierResultat['titre']) ?>
                    (<?= $dernierResultat['points'] > 0 ? '+' . (int) $dernierResultat['points'] . ' points' : '0 point' ?>)
                </strong>
                <p style="margin: 0.35rem 0 0;"><?= e($dernierResultat['explication']) ?></p>
                <?php if (!empty($dernierResultat['nouveaux_badges'])): ?>
                    <p style="margin: 0.5rem 0 0; font-weight: 700; color: var(--violet);">
                        Nouveau(x) badge(s) débloqué(s) : <?= e(implode(', ', $dernierResultat['nouveaux_badges'])) ?> !
                    </p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Carte de la question active ou fin de série -->
        <?php if ($questionCourante !== null): ?>
            <?php $catInfo = CATEGORIES_DEFIS[$questionCourante['categorie']]; ?>
            <article class="card" style="max-width: 780px; margin: 0 auto;">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem; margin-bottom:1rem;">
                    <span class="level-pill" style="margin-bottom:0;">
                        Défi #<?= (int) $questionCourante['id'] ?> — <?= e($catInfo['nom']) ?>
                    </span>
                    <span class="timer-pill" id="question-timer" data-seconds="45">
                        Chrono : <span class="timer-value">45s</span>
                    </span>
                </div>

                <h2 style="margin: 0 0 1rem; font-size: 1.3rem; line-height: 1.4;">
                    <?= e($questionCourante['question']) ?>
                </h2>

                <form action="verifier_reponse.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(obtenir_csrf_token()) ?>">
                    <input type="hidden" name="question_id" value="<?= (int) $questionCourante['id'] ?>">
                    <input type="hidden" name="categorie_retour" value="<?= e($categorieFiltre) ?>">

                    <div class="option-list">
                        <?php foreach ($questionCourante['propositions'] as $lettre => $texteProposition): ?>
                            <label class="option-item">
                                <input type="radio" name="reponse" value="<?= e($lettre) ?>" required>
                                <span><strong><?= e($lettre) ?>.</strong> <?= e($texteProposition) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem;">
                        <span style="font-size:0.86rem; color: var(--text-muted);">
                            Question <?= $repondusFiltre + 1 ?> sur <?= $totalFiltre ?> dans cette sélection
                        </span>
                        <button type="submit" class="btn btn-primary">Valider ma réponse</button>
                    </div>
                </form>
            </article>
        <?php else: ?>
            <article class="card" style="max-width: 720px; margin: 0 auto; text-align: center;">
                <h2 style="margin-top:0;">Série terminée</h2>
                <p style="margin-bottom: 1.25rem;">
                    <?php if ($categorieFiltre === 'toutes'): ?>
                        Bravo, vous avez répondu à l'ensemble des <?= $totalGlobal ?> défis disponibles !
                    <?php else: ?>
                        Vous avez complété tous les défis de la catégorie <strong><?= e(CATEGORIES_DEFIS[$categorieFiltre]['nom']) ?></strong>.
                    <?php endif; ?>
                </p>
                <div style="display:flex; justify-content:center; gap:0.85rem; flex-wrap:wrap;">
                    <a href="dashboard.php" class="btn btn-primary">Voir mon tableau de bord</a>
                    <?php if ($categorieFiltre !== 'toutes'): ?>
                        <a href="defis.php?categorie=toutes" class="btn btn-outline">Voir les autres catégories</a>
                    <?php endif; ?>
                    <form action="defis.php" method="post" style="margin:0;">
                        <input type="hidden" name="csrf_token" value="<?= e(obtenir_csrf_token()) ?>">
                        <input type="hidden" name="action" value="recommencer">
                        <button type="submit" class="btn btn-outline">Recommencer une partie</button>
                    </form>
                </div>
            </article>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
