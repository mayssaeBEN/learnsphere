/**
 * LearnSphere – Logique du quiz côté client.
 * Vanilla JS, pas de dépendance externe.
 */
(function () {
    'use strict';

    // Initialise tous les formulaires quiz présents sur la page
    document.querySelectorAll('.ls-quiz__form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            evaluerQuiz(form);
        });
    });

    /**
     * Évalue les réponses, affiche la correction et le score.
     * @param {HTMLFormElement} form
     */
    function evaluerQuiz(form) {
        var quiz     = form.closest('.ls-quiz');
        var quizId   = quiz.dataset.quizId;
        var questions = form.querySelectorAll('.ls-quiz__question');
        var score    = 0;
        var total    = questions.length;
        var toutesRepondues = true;

        questions.forEach(function (qBlock) {
            var qNum       = qBlock.dataset.question;
            var bonneIdx   = parseInt(qBlock.dataset.bonne, 10); // index 1-based
            var radios     = qBlock.querySelectorAll('input[type="radio"]');
            var feedback   = qBlock.querySelector('.ls-quiz__feedback');
            var choisi     = null;

            radios.forEach(function (radio) {
                if (radio.checked) {
                    choisi = parseInt(radio.value, 10);
                }
                // Désactiver les choix après validation
                radio.disabled = true;
            });

            // Surligner la bonne réponse dans tous les cas
            radios.forEach(function (radio) {
                var li = radio.closest('li');
                if (parseInt(radio.value, 10) === bonneIdx) {
                    li.classList.add('ls-reponse--correcte');
                }
            });

            if (choisi === null) {
                toutesRepondues = false;
                feedback.textContent = 'Sans réponse.';
                feedback.className = 'ls-quiz__feedback ls-feedback--manquante';
            } else if (choisi === bonneIdx) {
                score++;
                feedback.textContent = 'Bonne réponse !';
                feedback.className = 'ls-quiz__feedback ls-feedback--correct';
            } else {
                // Surligner la mauvaise réponse choisie
                radios.forEach(function (radio) {
                    if (parseInt(radio.value, 10) === choisi) {
                        radio.closest('li').classList.add('ls-reponse--incorrecte');
                    }
                });
                feedback.textContent = 'Mauvaise réponse.';
                feedback.className = 'ls-quiz__feedback ls-feedback--incorrect';
            }
        });

        // Affichage du score global
        var resultatBox  = quiz.querySelector('.ls-quiz__resultat');
        var scoreEl      = resultatBox.querySelector('.ls-quiz__score');
        var pourcentage  = total > 0 ? Math.round((score / total) * 100) : 0;

        scoreEl.innerHTML =
            'Votre score : <strong>' + score + ' / ' + total + '</strong>' +
            ' (' + pourcentage + '%)' +
            obtenirMention(pourcentage);

        resultatBox.hidden = false;
        resultatBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

        // Masquer le bouton submit
        form.querySelector('.ls-quiz__btn-submit').hidden = true;
    }

    /**
     * Retourne une mention textuelle selon le pourcentage obtenu.
     * @param {number} pct
     * @returns {string}
     */
    function obtenirMention(pct) {
        if (pct === 100) return ' — Félicitations, score parfait !';
        if (pct >= 80)  return ' — Très bien !';
        if (pct >= 60)  return ' — Bien, continuez vos efforts.';
        if (pct >= 40)  return ' — Passable, révisez ce cours.';
        return ' — À retravailler.';
    }
})();
