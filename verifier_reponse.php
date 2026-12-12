<?php
/**
 * Validation côté serveur d'une réponse soumise depuis defis.php.
 * Calcule les points, empêche les doubles validations et attribue les badges.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/questions.php';

// Page privée : accès réservé aux participants connectés
exiger_connexion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: defis.php');
    exit;
}

$categorieRetour = $_POST['categorie_retour'] ?? 'toutes';
if ($categorieRetour !== 'toutes' && !array_key_exists($categorieRetour, CATEGORIES_DEFIS)) {
    $categorieRetour = 'toutes';
}
$urlRetour = 'defis.php?categorie=' . urlencode($categorieRetour);

if (!verifier_csrf_token($_POST['csrf_token'] ?? null)) {
    definir_flash('erreur', 'Jeton de sécurité invalide. Veuillez soumettre à nouveau votre réponse.');
    header('Location: ' . $urlRetour);
    exit;
}

if (!isset($_POST['question_id']) || !is_numeric($_POST['question_id'])) {
    definir_flash('erreur', 'Identifiant de défi invalide.');
    header('Location: ' . $urlRetour);
    exit;
}

$questionId = (int) $_POST['question_id'];
$question = obtenir_question_par_id($questionId);

if ($question === null) {
    definir_flash('erreur', 'Ce défi est introuvable.');
    header('Location: ' . $urlRetour);
    exit;
}

$reponseChoisie = trim($_POST['reponse'] ?? '');
if ($reponseChoisie === '' || !array_key_exists($reponseChoisie, $question['propositions'])) {
    definir_flash('erreur', 'Veuillez sélectionner une proposition valide avant de valider.');
    header('Location: ' . $urlRetour);
    exit;
}

$utilisateur = obtenir_utilisateur_connecte();
$userId = $utilisateur['id'];

// Règle stricte : une question ne peut pas rapporter plusieurs fois des points
if (isset($_SESSION['comptes'][$userId]['defis_repondus'][$questionId])) {
    definir_flash('erreur', 'Ce défi a déjà été validé : impossible de gagner des points deux fois pour la même question.');
    header('Location: ' . $urlRetour);
    exit;
}

// Vérification de la bonne réponse côté serveur uniquement
$estCorrecte = ($reponseChoisie === $question['reponse_correcte']);
$pointsGagnes = $estCorrecte ? POINTS_PAR_BONNE_REPONSE : 0;

if ($estCorrecte) {
    $_SESSION['comptes'][$userId]['score'] += $pointsGagnes;
    $_SESSION['comptes'][$userId]['bonnes_reponses'] += 1;
}

// Enregistrement dans l'historique du participant
$_SESSION['comptes'][$userId]['defis_repondus'][$questionId] = [
    'question_id' => $questionId,
    'categorie' => $question['categorie'],
    'question' => $question['question'],
    'reponse_choisie' => $reponseChoisie,
    'reponse_correcte' => $question['reponse_correcte'],
    'est_correcte' => $estCorrecte,
    'points' => $pointsGagnes,
    'date' => date('d/m/Y H:i:s'),
];

// Attribution automatique des badges
$nouveauxBadgesIds = verifier_et_attribuer_badges($_SESSION['comptes'][$userId]);
$nomsNouveauxBadges = [];
foreach ($nouveauxBadgesIds as $badgeId) {
    if (isset(BADGES_CONFIG[$badgeId])) {
        $nomsNouveauxBadges[] = BADGES_CONFIG[$badgeId]['nom'];
    }
}

synchroniser_session_utilisateur($userId);

$_SESSION['dernier_resultat_defi'] = [
    'est_correcte' => $estCorrecte,
    'titre' => $estCorrecte ? 'Bien joué !' : 'Mauvaise réponse, essaie encore !',
    'points' => $pointsGagnes,
    'explication' => $question['explication'],
    'nouveaux_badges' => $nomsNouveauxBadges,
];

header('Location: ' . $urlRetour);
exit;
