/**
 * LearnSphere – Logique quiz côté client.
 * Chaque réponse porte data-correcte="1" (bonne) ou "0" (mauvaise).
 */
(function () {
    'use strict';

    document.querySelectorAll('.ls-quiz__form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            evaluerQuiz(form);
        });
    });

    function evaluerQuiz(form) {
        var quiz      = form.closest('.ls-quiz');
        var questions = form.querySelectorAll('.ls-quiz__question');
        var score     = 0;
        var total     = questions.length;

        questions.forEach(function (qBlock) {
            var radios   = qBlock.querySelectorAll('input[type="radio"]');
            var feedback = qBlock.querySelector('.ls-quiz__feedback');
            var radioChoisi = null;

            // Trouver le radio coché
            radios.forEach(function (radio) {
                if (radio.checked) radioChoisi = radio;
                radio.disabled = true;
            });

            // Surligner toutes les bonnes réponses en vert
            radios.forEach(function (radio) {
                if (radio.dataset.correcte === '1') {
                    radio.closest('li').classList.add('ls-reponse--correcte');
                }
            });

            if (!radioChoisi) {
                feedback.textContent = 'Sans réponse.';
                feedback.className   = 'ls-quiz__feedback ls-feedback--manquante';
            } else if (radioChoisi.dataset.correcte === '1') {
                score++;
                feedback.textContent = 'Bonne réponse !';
                feedback.className   = 'ls-quiz__feedback ls-feedback--correct';
            } else {
                // Surligner la mauvaise réponse choisie en rouge
                radioChoisi.closest('li').classList.add('ls-reponse--incorrecte');
                feedback.textContent = 'Mauvaise réponse.';
                feedback.className   = 'ls-quiz__feedback ls-feedback--incorrect';
            }
        });

        // Affichage du score
        var resultatBox = quiz.querySelector('.ls-quiz__resultat');
        var scoreEl     = resultatBox.querySelector('.ls-quiz__score');
        var pct         = total > 0 ? Math.round((score / total) * 100) : 0;

        scoreEl.innerHTML =
            'Votre score : <strong>' + score + ' / ' + total + '</strong>' +
            ' (' + pct + '%)' + obtenirMention(pct);

        resultatBox.hidden = false;
        resultatBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        form.querySelector('.ls-quiz__btn-submit').hidden = true;
    }

    function obtenirMention(pct) {
        if (pct === 100) return ' — Félicitations, score parfait !';
        if (pct >= 80)   return ' — Très bien !';
        if (pct >= 60)   return ' — Bien, continuez vos efforts.';
        if (pct >= 40)   return ' — Passable, révisez ce cours.';
        return ' — À retravailler.';
    }
})();
