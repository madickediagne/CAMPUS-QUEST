<?php
/**
 * Fonctions utilitaires et logique métier de CAMPUS QUEST.
 * Code procédural commenté à vocation pédagogique.
 */

/**
 * Échappe une chaîne pour prévenir les injections HTML (XSS).
 */
function e(mixed $valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

/**
 * Retourne le jeton CSRF actuel de la session.
 */
function obtenir_csrf_token(): string
{
    return $_SESSION['csrf_token'] ?? '';
}

/**
 * Vérifie la validité du jeton CSRF reçu via POST.
 */
function verifier_csrf_token(?string $token): bool
{
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Enregistre un message flash en session pour la prochaine page.
 */
function definir_flash(string $type, string $message): void
{
    $_SESSION['flash'][] = [
        'type' => $type, // 'succes', 'erreur', 'info', 'badge'
        'message' => $message,
    ];
}

/**
 * Récupère et efface les messages flash en attente.
 */
function recuperer_flash(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

/**
 * Lit la préférence de thème dans le cookie (clair par défaut).
 */
function obtenir_theme_actuel(): string
{
    if (isset($_COOKIE[COOKIE_THEME_NOM])) {
        $theme = $_COOKIE[COOKIE_THEME_NOM];
        if ($theme === 'clair' || $theme === 'sombre') {
            return $theme;
        }
    }
    return THEME_DEFAUT;
}

/**
 * Retourne les données du participant connecté, ou null s'il n'est pas connecté.
 */
function obtenir_utilisateur_connecte(): ?array
{
    if (empty($_SESSION['utilisateur_id'])) {
        return null;
    }
    $id = $_SESSION['utilisateur_id'];
    if (!isset($_SESSION['comptes'][$id])) {
        return null;
    }
    return $_SESSION['comptes'][$id];
}

/**
 * Synchronise les clés rapides demandées dans $_SESSION['utilisateur']
 * à partir du compte conservé dans $_SESSION['comptes'].
 */
function synchroniser_session_utilisateur(string $id): void
{
    if (!isset($_SESSION['comptes'][$id])) {
        return;
    }
    $compte = $_SESSION['comptes'][$id];
    $_SESSION['utilisateur_id'] = $id;
    $_SESSION['utilisateur'] = [
        'id' => $compte['id'],
        'pseudo' => $compte['pseudo'],
        'nom' => $compte['nom'],
        'prenom' => $compte['prenom'],
        'score' => $compte['score'],
        'bonnes_reponses' => $compte['bonnes_reponses'],
    ];
}

/**
 * Calcule le niveau actuel du participant et sa progression vers le suivant.
 */
function calculer_niveau(int $score): array
{
    $niveaux = NIVEAUX_CONFIG;
    $indexActuel = 0;

    foreach ($niveaux as $index => $niveau) {
        if ($score >= $niveau['min']) {
            $indexActuel = $index;
        }
    }

    $niveauActuel = $niveaux[$indexActuel];
    $niveauSuivant = $niveaux[$indexActuel + 1] ?? null;

    if ($niveauSuivant === null) {
        $pourcentage = 100;
        $pointsRestants = 0;
    } else {
        $palierMin = $niveauActuel['min'];
        $palierCible = $niveauSuivant['min'];
        $etendue = max(1, $palierCible - $palierMin);
        $progression = max(0, $score - $palierMin);
        $pourcentage = min(100, (int) round(($progression / $etendue) * 100));
        $pointsRestants = max(0, $palierCible - $score);
    }

    return [
        'actuel' => $niveauActuel,
        'suivant' => $niveauSuivant,
        'pourcentage' => $pourcentage,
        'points_restants' => $pointsRestants,
    ];
}

/**
 * Vérifie et attribue automatiquement les badges mérités.
 * Retourne la liste des identifiants de badges nouvellement débloqués.
 */
function verifier_et_attribuer_badges(array &$compte): array
{
    $dejaObtenus = $compte['badges'] ?? [];
    $nouveaux = [];

    $regles = [
        'premier_pas' => ($compte['bonnes_reponses'] >= 1),
        'explorateur' => ($compte['bonnes_reponses'] >= 5),
        'expert'      => ($compte['bonnes_reponses'] >= 10),
        'champion'    => ($compte['score'] >= 200),
    ];

    foreach ($regles as $badgeId => $conditionRemplie) {
        if ($conditionRemplie && !in_array($badgeId, $dejaObtenus, true)) {
            $dejaObtenus[] = $badgeId;
            $nouveaux[] = $badgeId;
        }
    }

    $compte['badges'] = $dejaObtenus;
    return $nouveaux;
}

/**
 * Trie les comptes de la session pour le classement temporaire.
 */
function obtenir_classement_session(array $comptes): array
{
    $liste = array_values($comptes);
    usort($liste, function (array $a, array $b): int {
        if ($b['score'] !== $a['score']) {
            return $b['score'] <=> $a['score'];
        }
        return $b['bonnes_reponses'] <=> $a['bonnes_reponses'];
    });
    return $liste;
}
