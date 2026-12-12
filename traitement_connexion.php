<?php
/**
 * Traitement sécurisé du formulaire de connexion.
 * Accepte le pseudo ou l'adresse e-mail et régénère l'identifiant de session.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: connexion.php');
    exit;
}

if (!verifier_csrf_token($_POST['csrf_token'] ?? null)) {
    definir_flash('erreur', 'Jeton de sécurité invalide. Veuillez réessayer.');
    header('Location: connexion.php');
    exit;
}

$identifiant = trim($_POST['identifiant'] ?? '');
$motDePasse = $_POST['mot_de_passe'] ?? '';

if ($identifiant === '' || $motDePasse === '') {
    $_SESSION['form_connexion_identifiant'] = $identifiant;
    definir_flash('erreur', 'Veuillez renseigner votre identifiant et votre mot de passe.');
    header('Location: connexion.php');
    exit;
}

// Recherche du compte par pseudo ou adresse e-mail
$compteTrouve = null;
$identifiantMin = mb_strtolower($identifiant);

foreach ($_SESSION['comptes'] as $compte) {
    if (
        mb_strtolower($compte['pseudo']) === $identifiantMin ||
        mb_strtolower($compte['email']) === $identifiantMin
    ) {
        $compteTrouve = $compte;
        break;
    }
}

if ($compteTrouve === null || !password_verify($motDePasse, $compteTrouve['mot_de_passe'])) {
    $_SESSION['form_connexion_identifiant'] = $identifiant;
    definir_flash('erreur', 'Identifiant ou mot de passe incorrect.');
    header('Location: connexion.php');
    exit;
}

// Sécurisation de la session contre la fixation de session
session_regenerate_id(true);
synchroniser_session_utilisateur($compteTrouve['id']);

definir_flash('succes', 'Connexion réussie ! Bienvenue ' . $compteTrouve['prenom'] . ' !');
header('Location: dashboard.php');
exit;
