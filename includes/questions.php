<?php
/**
 * Banque centralisée des défis (16 questions réparties en 4 catégories).
 * Aucune base de données utilisée : les questions sont stockées dans un tableau PHP.
 */

/**
 * Retourne l'ensemble des questions disponibles.
 */
function obtenir_toutes_questions(): array
{
    return [
        // --- 1. CULTURE GÉNÉRALE ---
        [
            'id' => 1,
            'categorie' => 'culture_generale',
            'question' => 'En quelle année l’Université Cheikh Anta Diop de Dakar (UCAD) a-t-elle été officiellement fondée sous le nom d’Université de Dakar ?',
            'propositions' => [
                'A' => '1945',
                'B' => '1957',
                'C' => '1960',
                'D' => '1972',
            ],
            'reponse_correcte' => 'B',
            'explication' => 'L’Université de Dakar a été créée officiellement le 24 février 1957, avant d’être rebaptisée Université Cheikh Anta Diop en 1987.',
        ],
        [
            'id' => 2,
            'categorie' => 'culture_generale',
            'question' => 'Quel écrivain et cinéaste sénégalais est l’auteur du roman « Les Bouts de bois de Dieu » ?',
            'propositions' => [
                'A' => 'Léopold Sédar Senghor',
                'B' => 'Birago Diop',
                'C' => 'Ousmane Sembène',
                'D' => 'Mariama Bâ',
            ],
            'reponse_correcte' => 'C',
            'explication' => 'Publié en 1960 par Ousmane Sembène, « Les Bouts de bois de Dieu » retrace la grève des cheminots du Dakar-Niger de 1947-1948.',
        ],
        [
            'id' => 3,
            'categorie' => 'culture_generale',
            'question' => 'Quelle île du Sénégal, située en face de Dakar, est classée au patrimoine mondial de l’UNESCO depuis 1978 ?',
            'propositions' => [
                'A' => 'L’île de Gorée',
                'B' => 'L’île de Carabane',
                'C' => 'L’île de Ngor',
                'D' => 'L’île de Fadiouth',
            ],
            'reponse_correcte' => 'A',
            'explication' => 'L’île de Gorée a été l’un des tout premiers sites inscrits sur la liste du patrimoine mondial de l’UNESCO en 1978.',
        ],
        [
            'id' => 4,
            'categorie' => 'culture_generale',
            'question' => 'Dans quel ouvrage majeur Cheikh Anta Diop défend-il la thèse de l’antériorité des civilisations africaines ?',
            'propositions' => [
                'A' => 'Une si longue lettre',
                'B' => 'Nations nègres et culture',
                'C' => 'L’Aventure ambiguë',
                'D' => 'Sous l’orage',
            ],
            'reponse_correcte' => 'B',
            'explication' => 'Publié en 1954, « Nations nègres et culture » est l’œuvre fondatrice de Cheikh Anta Diop sur l’histoire de l’Égypte antique et de l’Afrique.',
        ],

        // --- 2. VIE ÉTUDIANTE ---
        [
            'id' => 5,
            'categorie' => 'vie_etudiante',
            'question' => 'Au Sénégal, quel organisme gère principalement l’hébergement et la restauration des étudiants à l’UCAD ?',
            'propositions' => [
                'A' => 'Le CROUS',
                'B' => 'Le COUD',
                'C' => 'L’ANPEJ',
                'D' => 'L’ANAQ-Sup',
            ],
            'reponse_correcte' => 'B',
            'explication' => 'Le COUD (Centre des Œuvres Universitaires de Dakar) assure les services sociaux (logement, restauration, santé) des étudiants de l’UCAD.',
        ],
        [
            'id' => 6,
            'categorie' => 'vie_etudiante',
            'question' => 'Dans le système LMD (Licence - Master - Doctorat) en vigueur dans les universités sénégalaises, combien de crédits faut-il valider pour obtenir une Licence ?',
            'propositions' => [
                'A' => '120 crédits',
                'B' => '150 crédits',
                'C' => '180 crédits',
                'D' => '240 crédits',
            ],
            'reponse_correcte' => 'C',
            'explication' => 'Une Licence LMD dure 3 ans (6 semestres de 30 crédits chacun), soit un total de 180 crédits capitalisables.',
        ],
        [
            'id' => 7,
            'categorie' => 'vie_etudiante',
            'question' => 'Dans quelle ville du Sénégal se trouve l’Université Gaston Berger (UGB), deuxième université publique créée au pays ?',
            'propositions' => [
                'A' => 'Thiès',
                'B' => 'Saint-Louis',
                'C' => 'Ziguinchor',
                'D' => 'Bambey',
            ],
            'reponse_correcte' => 'B',
            'explication' => 'L’Université Gaston Berger (UGB) est implantée à Sanar, à quelques kilomètres de Saint-Louis, et a ouvert ses portes en 1990.',
        ],
        [
            'id' => 8,
            'categorie' => 'vie_etudiante',
            'question' => 'Quelle méthode de gestion du temps consiste à alterner 25 minutes de révision concentrée et 5 minutes de pause ?',
            'propositions' => [
                'A' => 'La méthode Kanban',
                'B' => 'La méthode Pomodoro',
                'C' => 'La matrice d’Eisenhower',
                'D' => 'Le mind mapping',
            ],
            'reponse_correcte' => 'B',
            'explication' => 'La technique Pomodoro aide les étudiants à maintenir leur concentration sur des blocs courts de 25 minutes suivis d’une pause.',
        ],

        // --- 3. LOGIQUE ---
        [
            'id' => 9,
            'categorie' => 'logique',
            'question' => 'Quelle valeur complète logiquement cette suite numérique : 2, 6, 12, 20, 30, ... ?',
            'propositions' => [
                'A' => '36',
                'B' => '40',
                'C' => '42',
                'D' => '44',
            ],
            'reponse_correcte' => 'C',
            'explication' => 'Les écarts augmentent de 2 à chaque étape (+4, +6, +8, +10, puis +12). On obtient donc 30 + 12 = 42.',
        ],
        [
            'id' => 10,
            'categorie' => 'logique',
            'question' => 'Si 5 développeurs écrivent 5 modules en 5 heures au même rythme, combien d’heures faut-il à 10 développeurs pour écrire 10 modules ?',
            'propositions' => [
                'A' => '2 heures',
                'B' => '5 heures',
                'C' => '10 heures',
                'D' => '20 heures',
            ],
            'reponse_correcte' => 'B',
            'explication' => 'Chaque développeur produit 1 module en 5 heures. En travaillant en parallèle, 10 développeurs produisent 10 modules en 5 heures.',
        ],
        [
            'id' => 11,
            'categorie' => 'logique',
            'question' => 'Dans une salle d’examen, Moussa est classé 7e en partant du haut et 7e en partant du bas. Combien d’étudiants y a-t-il dans la salle ?',
            'propositions' => [
                'A' => '12',
                'B' => '13',
                'C' => '14',
                'D' => '15',
            ],
            'reponse_correcte' => 'B',
            'explication' => 'Il y a 6 étudiants devant Moussa et 6 étudiants derrière lui, plus Moussa lui-même : 6 + 1 + 6 = 13 étudiants.',
        ],
        [
            'id' => 12,
            'categorie' => 'logique',
            'question' => 'Tous les étudiants en informatique maîtrisent l’algorithmique. Aminata est étudiante en informatique. Quelle conclusion est obligatoirement vraie ?',
            'propositions' => [
                'A' => 'Aminata maîtrise uniquement PHP',
                'B' => 'Aminata maîtrise l’algorithmique',
                'C' => 'Seuls les étudiants en informatique font de l’algorithmique',
                'D' => 'Aminata est en Master',
            ],
            'reponse_correcte' => 'B',
            'explication' => 'Par syllogisme direct, puisque Aminata appartient à l’ensemble des étudiants en informatique, elle possède la propriété de cet ensemble.',
        ],

        // --- 4. INFORMATIQUE ---
        [
            'id' => 13,
            'categorie' => 'informatique',
            'question' => 'En PHP, quelle fonction permet de protéger l’affichage d’une variable contre les failles XSS (injections HTML) ?',
            'propositions' => [
                'A' => 'trim()',
                'B' => 'htmlspecialchars()',
                'C' => 'password_hash()',
                'D' => 'session_start()',
            ],
            'reponse_correcte' => 'B',
            'explication' => 'htmlspecialchars() convertit les caractères spéciaux (<, >, ", \') en entités HTML inoffensives lors de l’affichage.',
        ],
        [
            'id' => 14,
            'categorie' => 'informatique',
            'question' => 'Quelle fonction PHP doit-on utiliser pour vérifier un mot de passe saisi face à une empreinte créée par password_hash() ?',
            'propositions' => [
                'A' => 'md5_verify()',
                'B' => 'hash_equals()',
                'C' => 'password_verify()',
                'D' => 'filter_var()',
            ],
            'reponse_correcte' => 'C',
            'explication' => 'password_verify() compare en toute sécurité le mot de passe en clair avec le hachage stocké par password_hash().',
        ],
        [
            'id' => 15,
            'categorie' => 'informatique',
            'question' => 'Quelle est la différence principale entre $_SESSION et $_COOKIE en PHP ?',
            'propositions' => [
                'A' => '$_SESSION est stockée côté serveur tandis que $_COOKIE est stocké côté client (navigateur)',
                'B' => '$_COOKIE est chiffré automatiquement et $_SESSION ne l’est jamais',
                'C' => '$_SESSION sert uniquement aux images et $_COOKIE au texte',
                'D' => 'Il n’y a aucune différence entre les deux',
            ],
            'reponse_correcte' => 'A',
            'explication' => 'Les données de session restent sur le serveur (seul un identifiant transite), alors que les cookies sont enregistrés dans le navigateur de l’utilisateur.',
        ],
        [
            'id' => 16,
            'categorie' => 'informatique',
            'question' => 'Pourquoi faut-il toujours placer « exit; » juste après « header(\'Location: ...\'); » en PHP ?',
            'propositions' => [
                'A' => 'Pour vider le cache du navigateur',
                'B' => 'Pour arrêter immédiatement l’exécution du script et éviter que le code suivant ne s’exécute',
                'C' => 'Pour détruire la session active',
                'D' => 'Pour convertir la page en JSON',
            ],
            'reponse_correcte' => 'B',
            'explication' => 'header() envoie simplement l’en-tête HTTP de redirection ; sans exit, PHP continue d’exécuter le reste du fichier.',
        ],
    ];
}

/**
 * Recherche une question précise par son identifiant.
 */
function obtenir_question_par_id(int $id): ?array
{
    foreach (obtenir_toutes_questions() as $question) {
        if ($question['id'] === $id) {
            return $question;
        }
    }
    return null;
}

/**
 * Génère ou récupère l'ordre aléatoire des questions pour la session en cours.
 */
function obtenir_ordre_questions_session(): array
{
    $questions = obtenir_toutes_questions();
    $tousIds = array_column($questions, 'id');

    if (empty($_SESSION['ordre_questions']) || count($_SESSION['ordre_questions']) !== count($tousIds)) {
        shuffle($tousIds);
        $_SESSION['ordre_questions'] = $tousIds;
    }

    return $_SESSION['ordre_questions'];
}
