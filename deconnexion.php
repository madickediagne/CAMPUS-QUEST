<?php
/**
 * Déconnexion complète et sécurisée du participant.
 * Supprime les données de session, détruit la session et redirige vers l'accueil.
 */
require_once __DIR__ . '/includes/config.php';

// Suppression explicite des variables de session
unset($_SESSION['utilisateur_id'], $_SESSION['utilisateur'], $_SESSION['ordre_questions']);
$_SESSION = [];

// Suppression du cookie de session PHP si actif
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Destruction complète de la session
session_destroy();

header('Location: index.php?deconnecte=1');
exit;
