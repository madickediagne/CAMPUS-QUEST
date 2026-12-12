<?php
/**
 * Fonctions de contrôle d'accès et de protection des pages privées.
 */

/**
 * Indique si un participant est actuellement connecté.
 */
function est_connecte(): bool
{
    return obtenir_utilisateur_connecte() !== null;
}

/**
 * Protège une page privée : redirige vers connexion.php si non authentifié.
 */
function exiger_connexion(): void
{
    if (!est_connecte()) {
        definir_flash('erreur', 'Veuillez vous connecter pour accéder à cette page.');
        header('Location: connexion.php');
        exit;
    }
}

/**
 * Redirige un utilisateur déjà connecté vers son tableau de bord.
 */
function rediriger_si_connecte(): void
{
    if (est_connecte()) {
        header('Location: dashboard.php');
        exit;
    }
}
