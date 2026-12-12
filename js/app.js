/**
 * Interactions JavaScript facultatives pour CAMPUS QUEST.
 * L'application reste 100 % fonctionnelle côté PHP même si JS est désactivé.
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Menu mobile responsive
    const navToggle = document.getElementById('nav-toggle');
    const navMenu = document.getElementById('nav-menu');

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            const estOuvert = navMenu.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', estOuvert ? 'true' : 'false');
        });
    }

    // 2. Fermeture manuelle des alertes flash
    document.querySelectorAll('.alert-close').forEach((btn) => {
        btn.addEventListener('click', () => {
            const alerte = btn.closest('.alert');
            if (alerte) {
                alerte.remove();
            }
        });
    });

    // 3. Chronomètre indicatif pour les questions (si présent sur defis.php)
    const timerElement = document.getElementById('question-timer');
    if (timerElement) {
        let secondes = parseInt(timerElement.dataset.seconds || '45', 10);
        const affichage = timerElement.querySelector('.timer-value');

        const interval = setInterval(() => {
            secondes -= 1;
            if (affichage) {
                affichage.textContent = secondes + 's';
            }
            if (secondes <= 10) {
                timerElement.style.background = 'rgba(239, 68, 68, 0.16)';
                timerElement.style.color = '#EF4444';
            }
            if (secondes <= 0) {
                clearInterval(interval);
                if (affichage) {
                    affichage.textContent = 'Temps écoulé (vous pouvez encore valider)';
                }
            }
        }, 1000);
    }
});
