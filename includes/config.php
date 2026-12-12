<?php
/**
 * Fichier de configuration central de CAMPUS QUEST.
 * Initialise la session, les constantes globales, les barèmes
 * et le compte de démonstration en session.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Identité de la plateforme
define('SITE_NOM', 'CAMPUS QUEST');
define('SITE_SLOGAN', 'Le défi numérique des étudiants');

// Règles de score et sécurité
define('POINTS_PAR_BONNE_REPONSE', 10);
define('PASSWORD_MIN_LENGTH', 6);
define('PSEUDO_MIN_LENGTH', 3);

// Configuration du cookie de thème (7 jours minimum)
define('COOKIE_THEME_NOM', 'campus_quest_theme');
define('COOKIE_THEME_DUREE', 7 * 24 * 60 * 60); // 604 800 secondes = 7 jours
define('THEME_DEFAUT', 'clair');

// Catégories des défis
define('CATEGORIES_DEFIS', [
    'culture_generale' => [
        'nom' => 'Culture générale',
        'icone' => '01',
        'couleur' => 'blue',
        'description' => 'Histoire, géographie, patrimoine sénégalais, africain et savoirs universels.'
    ],
    'vie_etudiante' => [
        'nom' => 'Vie étudiante',
        'icone' => '02',
        'couleur' => 'purple',
        'description' => 'Campus universitaires au Sénégal, méthodologie, bourses et vie associative.'
    ],
    'logique' => [
        'nom' => 'Logique',
        'icone' => '03',
        'couleur' => 'cyan',
        'description' => 'Suites numériques, déductions rapides et raisonnement analytique.'
    ],
    'informatique' => [
        'nom' => 'Informatique',
        'icone' => '04',
        'couleur' => 'indigo',
        'description' => 'Web, PHP, algorithmique, réseaux et bonnes pratiques numériques.'
    ],
]);

// Configuration des niveaux
define('NIVEAUX_CONFIG', [
    [
        'nom' => 'Débutant',
        'min' => 0,
        'max' => 40,
        'icone' => 'N1',
        'description' => 'Premiers pas dans l’arène académique.'
    ],
    [
        'nom' => 'Explorateur',
        'min' => 50,
        'max' => 90,
        'icone' => 'N2',
        'description' => 'Tu maîtrises les bases et explores chaque catégorie.'
    ],
    [
        'nom' => 'Expert',
        'min' => 100,
        'max' => 190,
        'icone' => 'N3',
        'description' => 'Tes connaissances font la différence sur le campus.'
    ],
    [
        'nom' => 'Champion',
        'min' => 200,
        'max' => null,
        'icone' => 'N4',
        'description' => 'Sommet du classement : tu domines CAMPUS QUEST !'
    ],
]);

// Configuration des badges
define('BADGES_CONFIG', [
    'premier_pas' => [
        'nom' => 'Premier pas',
        'icone' => 'I',
        'condition' => 'Obtenir votre première bonne réponse.',
    ],
    'explorateur' => [
        'nom' => 'Explorateur',
        'icone' => 'II',
        'condition' => 'Cumuler au moins 5 bonnes réponses.',
    ],
    'expert' => [
        'nom' => 'Expert',
        'icone' => 'III',
        'condition' => 'Cumuler au moins 10 bonnes réponses.',
    ],
    'champion' => [
        'nom' => 'Champion',
        'icone' => 'IV',
        'condition' => 'Atteindre 200 points au total.',
    ],
]);

// Initialisation du stockage temporaire des comptes en session
if (!isset($_SESSION['comptes']) || !is_array($_SESSION['comptes'])) {
    $_SESSION['comptes'] = [
        'demo_1' => [
            'id' => 'demo_1',
            'nom' => 'Diop',
            'prenom' => 'Awa',
            'email' => 'demo@campusquest.sn',
            'pseudo' => 'awa_demo',
            'mot_de_passe' => password_hash('Demo2026!', PASSWORD_DEFAULT),
            'score' => 50,
            'bonnes_reponses' => 5,
            'defis_repondus' => [],
            'badges' => ['premier_pas', 'explorateur'],
            'date_inscription' => date('d/m/Y H:i'),
        ],
    ];
}

// Initialisation du jeton CSRF de session
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
