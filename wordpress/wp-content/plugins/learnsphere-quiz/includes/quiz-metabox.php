<?php
/**
 * Metabox native WordPress pour les questions de quiz.
 * Aucune dépendance externe — remplace le champ group/clone de Meta Box (premium).
 * Les questions sont stockées en JSON dans le meta _ls_quiz_questions.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ─── Enregistrement de la metabox ─────────────────────────────────────────
add_action( 'add_meta_boxes', 'learnsphere_add_quiz_questions_metabox' );

function learnsphere_add_quiz_questions_metabox() {
    add_meta_box(
        'ls_quiz_questions',
        'Questions du quiz',
        'learnsphere_quiz_questions_render',
        'quiz',
        'normal',
        'high'
    );
}

// ─── Rendu de la metabox ──────────────────────────────────────────────────
function learnsphere_quiz_questions_render( $post ) {
    wp_nonce_field( 'ls_save_quiz_questions', 'ls_quiz_questions_nonce' );

    $questions = get_post_meta( $post->ID, '_ls_quiz_questions', true );
    $questions = $questions ? json_decode( $questions, true ) : [];
    if ( ! is_array( $questions ) ) {
        $questions = [];
    }

    // On passe les données existantes au JS via JSON encodé
    $questions_json = wp_json_encode( $questions );
    ?>
    <div id="ls-qb-app" data-questions="<?php echo esc_attr( $questions_json ); ?>">

        <p style="color:#555;font-size:13px;margin-bottom:12px">
            Ajoutez vos questions, renseignez les réponses possibles et cochez la bonne réponse pour chacune.
        </p>

        <div id="ls-qb-list"></div>

        <button type="button" id="ls-qb-add" class="button button-primary" style="margin-top:12px">
            + Ajouter une question
        </button>

        <!-- Champ caché qui contiendra le JSON sauvegardé -->
        <input type="hidden" name="ls_quiz_questions_json" id="ls-qb-json">
    </div>

    <style>
        .ls-qb-question {
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 14px 16px;
            margin-bottom: 14px;
        }
        .ls-qb-question h4 {
            margin: 0 0 10px;
            font-size: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .ls-qb-question textarea {
            width: 100%;
            min-height: 60px;
            font-size: 13px;
            resize: vertical;
        }
        .ls-qb-reponses { margin-top: 10px; }
        .ls-qb-reponse {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }
        .ls-qb-reponse input[type="text"] { flex: 1; font-size: 13px; }
        .ls-qb-reponse input[type="checkbox"] { width: 16px; height: 16px; cursor: pointer; }
        .ls-qb-reponse label { font-size: 12px; color: #555; white-space: nowrap; }
        .ls-qb-btn-del {
            background: #dc3545;
            color: #fff;
            border: none;
            border-radius: 4px;
            padding: 3px 10px;
            cursor: pointer;
            font-size: 12px;
        }
        .ls-qb-btn-del:hover { background: #b02a37; }
        .ls-qb-add-rep {
            font-size: 12px;
            margin-top: 6px;
            cursor: pointer;
            color: #0073aa;
            background: none;
            border: none;
            padding: 0;
        }
        .ls-qb-add-rep:hover { text-decoration: underline; }
    </style>

    <script>
    (function() {
        'use strict';

        var app      = document.getElementById('ls-qb-app');
        var list     = document.getElementById('ls-qb-list');
        var addBtn   = document.getElementById('ls-qb-add');
        var jsonInput = document.getElementById('ls-qb-json');

        // Données initiales depuis PHP
        var questions = [];
        try {
            questions = JSON.parse(app.dataset.questions || '[]');
        } catch(e) { questions = []; }

        // Rendu initial
        questions.forEach(function(q) { addQuestionBlock(q); });
        syncJSON();

        // Ajouter une nouvelle question vide
        addBtn.addEventListener('click', function() {
            addQuestionBlock({ texte: '', reponses: [
                { texte: '', correcte: false },
                { texte: '', correcte: false }
            ]});
            syncJSON();
        });

        function addQuestionBlock(data) {
            var idx     = list.children.length + 1;
            var block   = document.createElement('div');
            block.className = 'ls-qb-question';

            var header = document.createElement('h4');
            header.innerHTML = '<span>Question ' + idx + '</span>';

            var delBtn = document.createElement('button');
            delBtn.type      = 'button';
            delBtn.className = 'ls-qb-btn-del';
            delBtn.textContent = 'Supprimer';
            delBtn.addEventListener('click', function() {
                list.removeChild(block);
                renumberQuestions();
                syncJSON();
            });
            header.appendChild(delBtn);
            block.appendChild(header);

            // Champ texte question
            var texteLabel = document.createElement('label');
            texteLabel.style.fontSize = '12px';
            texteLabel.textContent = 'Texte de la question *';
            var texte = document.createElement('textarea');
            texte.placeholder = 'Saisissez ici la question…';
            texte.value = data.texte || '';
            texte.addEventListener('input', syncJSON);
            block.appendChild(texteLabel);
            block.appendChild(texte);

            // Réponses
            var repWrap = document.createElement('div');
            repWrap.className = 'ls-qb-reponses';

            var repLabel = document.createElement('p');
            repLabel.style.cssText = 'font-size:12px;margin:8px 0 4px;font-weight:600';
            repLabel.textContent = 'Réponses (cochez la bonne réponse) :';
            repWrap.appendChild(repLabel);

            (data.reponses || []).forEach(function(r) {
                addReponseRow(repWrap, r, block);
            });

            var addRepBtn = document.createElement('button');
            addRepBtn.type = 'button';
            addRepBtn.className = 'ls-qb-add-rep';
            addRepBtn.textContent = '+ Ajouter une réponse (max 5)';
            addRepBtn.addEventListener('click', function() {
                var rows = repWrap.querySelectorAll('.ls-qb-reponse');
                if (rows.length >= 5) {
                    alert('Maximum 5 réponses par question.');
                    return;
                }
                addReponseRow(repWrap, { texte: '', correcte: false }, block);
                repWrap.appendChild(addRepBtn); // garder le bouton en dernier
                syncJSON();
            });

            repWrap.appendChild(addRepBtn);
            block.appendChild(repWrap);
            list.appendChild(block);
        }

        function addReponseRow(container, data, block) {
            var row = document.createElement('div');
            row.className = 'ls-qb-reponse';

            var input = document.createElement('input');
            input.type = 'text';
            input.placeholder = 'Texte de la réponse';
            input.value = data.texte || '';
            input.addEventListener('input', syncJSON);

            var cb = document.createElement('input');
            cb.type = 'checkbox';
            cb.checked = !!data.correcte;
            cb.title = 'Bonne réponse';
            // Une seule bonne réponse par question
            cb.addEventListener('change', function() {
                if (cb.checked) {
                    block.querySelectorAll('.ls-qb-reponse input[type="checkbox"]').forEach(function(c) {
                        if (c !== cb) c.checked = false;
                    });
                }
                syncJSON();
            });

            var cbLabel = document.createElement('label');
            cbLabel.textContent = '✓ Bonne réponse';

            var delRow = document.createElement('button');
            delRow.type = 'button';
            delRow.className = 'ls-qb-btn-del';
            delRow.textContent = '✕';
            delRow.style.padding = '2px 7px';
            delRow.addEventListener('click', function() {
                container.removeChild(row);
                syncJSON();
            });

            row.appendChild(input);
            row.appendChild(cb);
            row.appendChild(cbLabel);
            row.appendChild(delRow);

            // Insérer avant le bouton "Ajouter"
            var addBtn = container.querySelector('.ls-qb-add-rep');
            if (addBtn) {
                container.insertBefore(row, addBtn);
            } else {
                container.appendChild(row);
            }
        }

        function renumberQuestions() {
            list.querySelectorAll('.ls-qb-question h4 span').forEach(function(span, i) {
                span.textContent = 'Question ' + (i + 1);
            });
        }

        // Sérialise l'état courant en JSON dans le champ caché
        function syncJSON() {
            var data = [];
            list.querySelectorAll('.ls-qb-question').forEach(function(block) {
                var texte    = block.querySelector('textarea').value.trim();
                var reponses = [];
                block.querySelectorAll('.ls-qb-reponse').forEach(function(row) {
                    reponses.push({
                        texte:    row.querySelector('input[type="text"]').value.trim(),
                        correcte: row.querySelector('input[type="checkbox"]').checked
                    });
                });
                data.push({ texte: texte, reponses: reponses });
            });
            jsonInput.value = JSON.stringify(data);
        }

        // Synchroniser avant soumission du formulaire
        document.querySelector('#post')  && document.querySelector('#post').addEventListener('submit', syncJSON);
        document.querySelector('#post-2') && document.querySelector('#post-2').addEventListener('submit', syncJSON);
    })();
    </script>
    <?php
}

// ─── Sauvegarde ───────────────────────────────────────────────────────────
add_action( 'save_post_quiz', 'learnsphere_save_quiz_questions', 10, 2 );

function learnsphere_save_quiz_questions( $post_id, $post ) {
    // Vérifications standard WordPress
    if ( ! isset( $_POST['ls_quiz_questions_nonce'] ) ) {
        return;
    }
    if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ls_quiz_questions_nonce'] ) ), 'ls_save_quiz_questions' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( ! isset( $_POST['ls_quiz_questions_json'] ) ) {
        return;
    }

    $raw      = wp_unslash( $_POST['ls_quiz_questions_json'] );
    $decoded  = json_decode( $raw, true );

    if ( ! is_array( $decoded ) ) {
        return;
    }

    // Sanitization de chaque question et réponse
    $clean = [];
    foreach ( $decoded as $question ) {
        if ( empty( $question['texte'] ) ) {
            continue;
        }
        $reponses = [];
        foreach ( $question['reponses'] ?? [] as $rep ) {
            if ( empty( $rep['texte'] ) ) {
                continue;
            }
            $reponses[] = [
                'texte'    => sanitize_text_field( $rep['texte'] ),
                'correcte' => ! empty( $rep['correcte'] ),
            ];
        }
        if ( count( $reponses ) < 2 ) {
            continue; // au minimum 2 réponses
        }
        $clean[] = [
            'texte'    => sanitize_textarea_field( $question['texte'] ),
            'reponses' => $reponses,
        ];
    }

    update_post_meta( $post_id, '_ls_quiz_questions', wp_json_encode( $clean ) );
}
