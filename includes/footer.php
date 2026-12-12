    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <div class="brand-inline">
                    <img src="images/logo.svg" alt="Logo CAMPUS QUEST" width="34" height="34">
                    <strong><?= e(SITE_NOM) ?></strong>
                </div>
                <p><?= e(SITE_SLOGAN) ?>. Plateforme pédagogique interactive dédiée à la culture générale, la logique, l'informatique et la vie étudiante.</p>
            </div>

            <div class="footer-links">
                <h4>Navigation</h4>
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="regles.php">Règles du jeu</a></li>
                    <li><a href="apropos.php">À propos</a></li>
                    <li><a href="preferences.php">Préférences</a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h4>Espace Joueur</h4>
                <ul>
                    <?php if (est_connecte()): ?>
                        <li><a href="dashboard.php">Mon tableau de bord</a></li>
                        <li><a href="defis.php">Participer aux défis</a></li>
                        <li><a href="deconnexion.php">Se déconnecter</a></li>
                    <?php else: ?>
                        <li><a href="inscription.php">Créer un compte</a></li>
                        <li><a href="connexion.php">Se connecter</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="container footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= e(SITE_NOM) ?> — Projet académique PHP 8.x (sans base de données).</p>
            <p>Thème actif : <strong><?= obtenir_theme_actuel() === 'sombre' ? 'Sombre' : 'Clair' ?></strong></p>
        </div>
    </footer>

    <script src="js/app.js"></script>
</body>
</html>
