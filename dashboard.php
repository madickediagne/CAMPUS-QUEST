<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/questions.php';

// Protection de la page privée
exiger_connexion();

$utilisateur = obtenir_utilisateur_connecte();
$score = (int) $utilisateur['score'];
$bonnesReponses = (int) $utilisateur['bonnes_reponses'];
$defisRepondus = $utilisateur['defis_repondus'] ?? [];
$badgesObtenus = $utilisateur['badges'] ?? [];

$totalQuestions = count(obtenir_toutes_questions());
$nbDefisRealises = count($defisRepondus);
$niveauInfo = calculer_niveau($score);
$classement = obtenir_classement_session($_SESSION['comptes'] ?? []);

// Historique trié du plus récent au plus ancien
$historique = array_reverse($defisRepondus);

$titrePage = 'Tableau de bord';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container" style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1>Bienvenue, <?= e($utilisateur['prenom'] . ' ' . $utilisateur['nom']) ?></h1>
            <p>Pseudo : <strong><?= e($utilisateur['pseudo']) ?></strong> — Suivi de votre progression sur <?= e(SITE_NOM) ?>.</p>
        </div>
        <div style="display:flex; gap:0.65rem; flex-wrap:wrap;">
            <a href="defis.php" class="btn btn-primary">Continuer les défis</a>
            <a href="#statistiques" class="btn btn-outline">Voir mes statistiques</a>
            <a href="deconnexion.php" class="btn btn-danger">Déconnexion</a>
        </div>
    </div>
</section>

<section class="section" style="padding-top: 0.75rem;">
    <div class="container">
        <!-- Cartes de synthèse -->
        <div class="grid-4" style="margin-bottom: 1.75rem;">
            <article class="card">
                <span class="level-pill">Score total</span>
                <h2 style="margin:0; font-size:2rem; color: var(--bleu-electrique);"><?= $score ?> pts</h2>
                <p style="margin-top:0.35rem;">+<?= POINTS_PAR_BONNE_REPONSE ?> points par bonne réponse</p>
            </article>

            <article class="card">
                <span class="level-pill">Bonnes réponses</span>
                <h2 style="margin:0; font-size:2rem; color: var(--succes);"><?= $bonnesReponses ?></h2>
                <p style="margin-top:0.35rem;">Sur <?= $nbDefisRealises ?> défi(s) validé(s)</p>
            </article>

            <article class="card">
                <span class="level-pill">Défis réalisés</span>
                <h2 style="margin:0; font-size:2rem;"><?= $nbDefisRealises ?> / <?= $totalQuestions ?></h2>
                <p style="margin-top:0.35rem;">Questions complétées</p>
            </article>

            <article class="card">
                <span class="level-pill">Niveau actuel</span>
                <h2 style="margin:0; font-size:1.65rem; color: var(--violet);"><?= e($niveauInfo['actuel']['nom']) ?></h2>
                <p style="margin-top:0.35rem;"><?= e($niveauInfo['actuel']['description']) ?></p>
            </article>
        </div>

        <!-- Progression vers le niveau suivant -->
        <article class="card" style="margin-bottom: 1.75rem;">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.5rem; margin-bottom:0.65rem;">
                <h3 style="margin:0;">Progression vers le niveau suivant</h3>
                <?php if ($niveauInfo['suivant'] !== null): ?>
                    <span style="color: var(--text-muted); font-size:0.92rem;">
                        Prochain palier : <strong><?= e($niveauInfo['suivant']['nom']) ?></strong>
                        (encore <strong><?= (int) $niveauInfo['points_restants'] ?> pts</strong>)
                    </span>
                <?php else: ?>
                    <span class="tag tag-succes">Niveau maximal atteint</span>
                <?php endif; ?>
            </div>

            <div class="progress-track" role="progressbar" aria-valuenow="<?= (int) $niveauInfo['pourcentage'] ?>" aria-valuemin="0" aria-valuemax="100">
                <div class="progress-fill" style="width: <?= (int) $niveauInfo['pourcentage'] ?>%;"></div>
            </div>
            <p style="margin:0.55rem 0 0; font-size:0.88rem; color: var(--text-muted);">
                Progression dans le palier actuel : <?= (int) $niveauInfo['pourcentage'] ?> %
            </p>
        </article>

        <!-- Badges obtenus et à débloquer -->
        <div style="margin-bottom: 2rem;">
            <h2 style="margin: 0 0 1rem; font-size: 1.4rem;">Badges et récompenses (<?= count($badgesObtenus) ?> / <?= count(BADGES_CONFIG) ?>)</h2>
            <div class="grid-4">
                <?php foreach (BADGES_CONFIG as $badgeId => $badge): ?>
                    <?php $estDebloque = in_array($badgeId, $badgesObtenus, true); ?>
                    <article class="card badge-card <?= $estDebloque ? '' : 'locked' ?>">
                        <div class="badge-emoji"><?= e($badge['icone']) ?></div>
                        <h3><?= e($badge['nom']) ?></h3>
                        <p style="margin-bottom: 0.75rem;"><?= e($badge['condition']) ?></p>
                        <?php if ($estDebloque): ?>
                            <span class="tag tag-succes">Débloqué</span>
                        <?php else: ?>
                            <span class="tag tag-erreur">À obtenir</span>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Section Statistiques : Historique + Classement temporaire -->
        <div id="statistiques" class="grid-2">
            <article class="card">
                <h3 style="margin-top:0;">Historique des défis réalisés</h3>
                <?php if (empty($historique)): ?>
                    <p style="margin-bottom:1rem;">Vous n'avez encore validé aucun défi dans cette partie.</p>
                    <a href="defis.php" class="btn btn-primary btn-sm">Lancer mon premier défi</a>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Catégorie</th>
                                    <th>Résultat</th>
                                    <th>Points</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($historique as $item): ?>
                                    <?php $nomCat = CATEGORIES_DEFIS[$item['categorie']]['nom'] ?? $item['categorie']; ?>
                                    <tr>
                                        <td><strong>#<?= (int) $item['question_id'] ?></strong></td>
                                        <td><?= e($nomCat) ?></td>
                                        <td>
                                            <?php if ($item['est_correcte']): ?>
                                                <span class="tag tag-succes">Réussi (<?= e($item['reponse_choisie']) ?>)</span>
                                            <?php else: ?>
                                                <span class="tag tag-erreur">Manqué (<?= e($item['reponse_choisie']) ?> / <?= e($item['reponse_correcte']) ?>)</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><strong><?= (int) $item['points'] ?> pts</strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </article>

            <article class="card">
                <h3 style="margin-top:0;">Classement temporaire (session)</h3>
                <p style="margin-bottom:1rem; font-size:0.88rem;">Comparatif des participants inscrits sur ce navigateur durant la session.</p>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Rang</th>
                                <th>Pseudo</th>
                                <th>Niveau</th>
                                <th>Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($classement as $index => $joueur): ?>
                                <?php
                                $rang = $index + 1;
                                $nivJoueur = calculer_niveau((int) $joueur['score']);
                                $estMoi = ($joueur['id'] === $utilisateur['id']);
                                ?>
                                <tr>
                                    <td><strong>#<?= $rang ?></strong></td>
                                    <td>
                                        <strong><?= e($joueur['pseudo']) ?></strong>
                                        <?php if ($estMoi): ?>
                                            <span class="tag tag-succes">Vous</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= e($nivJoueur['actuel']['nom']) ?></td>
                                    <td><strong><?= (int) $joueur['score'] ?> pts</strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </article>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
