<?php
/**
 * Traitement sécurisé du formulaire d'inscription.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: inscription.php');
    exit;
}

if (!verifier_csrf_token($_POST['csrf_token'] ?? null)) {
    definir_flash('erreur', 'Jeton de sécurité invalide. Veuillez réessayer.');
    header('Location: inscription.php');
    exit;
}

// Nettoyage des données reçues
$nom = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$email = trim($_POST['email'] ?? '');
$pseudo = trim($_POST['pseudo'] ?? '');
$motDePasse = $_POST['mot_de_passe'] ?? '';

$erreurs = [];

// Vérification des champs obligatoires
if ($prenom === '') {
    $erreurs[] = 'Le prénom est obligatoire.';
}
if ($nom === '') {
    $erreurs[] = 'Le nom est obligatoire.';
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erreurs[] = 'Veuillez saisir une adresse e-mail valide.';
}
if ($pseudo === '' || mb_strlen($pseudo) < PSEUDO_MIN_LENGTH) {
    $erreurs[] = 'Le pseudo doit contenir au moins ' . PSEUDO_MIN_LENGTH . ' caractères.';
} elseif (!preg_match('/^[a-zA-Z0-9_-]+$/', $pseudo)) {
    $erreurs[] = 'Le pseudo ne doit contenir que des lettres, chiffres, tirets (-) ou underscores (_).';
}
if (trim($motDePasse) === '' || mb_strlen($motDePasse) < PASSWORD_MIN_LENGTH) {
    $erreurs[] = 'Le mot de passe doit contenir au moins ' . PASSWORD_MIN_LENGTH . ' caractères.';
}

// Vérification d'unicité (pseudo et e-mail) dans les comptes en session
if (empty($erreurs)) {
    foreach ($_SESSION['comptes'] as $compteExistant) {
        if (mb_strtolower($compteExistant['pseudo']) === mb_strtolower($pseudo)) {
            $erreurs[] = 'Ce pseudo est déjà utilisé par un autre participant.';
            break;
        }
        if (mb_strtolower($compteExistant['email']) === mb_strtolower($email)) {
            $erreurs[] = 'Cette adresse e-mail est déjà associée à un compte.';
            break;
        }
    }
}

if (!empty($erreurs)) {
    $_SESSION['erreurs_inscription'] = $erreurs;
    $_SESSION['form_inscription'] = [
        'nom' => $nom,
        'prenom' => $prenom,
        'email' => $email,
        'pseudo' => $pseudo,
    ];
    header('Location: inscription.php');
    exit;
}

// Création du compte avec mot de passe haché
$nouvelId = 'user_' . bin2hex(random_bytes(6));

$_SESSION['comptes'][$nouvelId] = [
    'id' => $nouvelId,
    'nom' => $nom,
    'prenom' => $prenom,
    'email' => $email,
    'pseudo' => $pseudo,
    'mot_de_passe' => password_hash($motDePasse, PASSWORD_DEFAULT),
    'score' => 0,
    'bonnes_reponses' => 0,
    'defis_repondus' => [],
    'badges' => [],
    'date_inscription' => date('d/m/Y H:i'),
];

definir_flash('succes', 'Inscription réussie ! Vous pouvez maintenant vous connecter.');
header('Location: connexion.php');
exit;
