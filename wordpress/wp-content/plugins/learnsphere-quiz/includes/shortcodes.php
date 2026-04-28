<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_shortcode( 'quiz',            'learnsphere_shortcode_quiz' );
add_shortcode( 'newsletter_form', 'learnsphere_shortcode_newsletter' );

// ─── Helper : lit les questions depuis la metabox native (_ls_quiz_questions) ──
function learnsphere_get_quiz_questions( $quiz_id ) {
    $raw = get_post_meta( $quiz_id, '_ls_quiz_questions', true );
    if ( empty( $raw ) ) {
        return [];
    }
    $decoded = json_decode( $raw, true );
    if ( ! is_array( $decoded ) ) {
        return [];
    }
    return $decoded;
}

// ─── Shortcode [quiz id="X"] ──────────────────────────────────────────────
function learnsphere_shortcode_quiz( $atts ) {
    $atts    = shortcode_atts( [ 'id' => 0 ], $atts, 'quiz' );
    $quiz_id = intval( $atts['id'] );

    if ( ! $quiz_id || get_post_type( $quiz_id ) !== 'quiz' ) {
        return '<p class="ls-quiz-error">Quiz introuvable.</p>';
    }

    $questions = learnsphere_get_quiz_questions( $quiz_id );

    if ( empty( $questions ) ) {
        return '<p class="ls-quiz-error">Ce quiz ne contient aucune question.</p>';
    }

    ob_start();
    ?>
    <div class="ls-quiz" id="ls-quiz-<?php echo $quiz_id; ?>" data-quiz-id="<?php echo $quiz_id; ?>">
        <h2 class="ls-quiz__titre"><?php echo esc_html( get_the_title( $quiz_id ) ); ?></h2>

        <form class="ls-quiz__form" id="ls-quiz-form-<?php echo $quiz_id; ?>" novalidate>
            <?php wp_nonce_field( 'learnsphere_quiz_' . $quiz_id, 'ls_quiz_nonce' ); ?>

            <?php foreach ( $questions as $index => $question ) :
                $q_num    = $index + 1;
                $reponses = $question['reponses'] ?? [];
            ?>
            <div class="ls-quiz__question" data-question="<?php echo $q_num; ?>">

                <p class="ls-quiz__question-texte">
                    <strong>Question <?php echo $q_num; ?> :</strong>
                    <?php echo esc_html( $question['texte'] ?? '' ); ?>
                </p>

                <ul class="ls-quiz__reponses">
                    <?php foreach ( $reponses as $r_index => $reponse ) : ?>
                    <li class="ls-quiz__reponse">
                        <label>
                            <input type="radio"
                                   name="question_<?php echo $quiz_id; ?>_<?php echo $q_num; ?>"
                                   value="<?php echo $r_index; ?>"
                                   data-correcte="<?php echo empty( $reponse['correcte'] ) ? '0' : '1'; ?>">
                            <?php echo esc_html( $reponse['texte'] ?? '' ); ?>
                        </label>
                    </li>
                    <?php endforeach; ?>
                </ul>

                <p class="ls-quiz__feedback" aria-live="polite"></p>
            </div>
            <?php endforeach; ?>

            <button type="submit" class="ls-quiz__btn-submit">Valider mes réponses</button>
        </form>

        <div class="ls-quiz__resultat" id="ls-quiz-result-<?php echo $quiz_id; ?>" hidden>
            <p class="ls-quiz__score"></p>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

// ─── Shortcode [newsletter_form] ──────────────────────────────────────────
function learnsphere_shortcode_newsletter() {
    $status = isset( $_GET['newsletter'] ) ? sanitize_text_field( $_GET['newsletter'] ) : '';

    ob_start();

    if ( $status === 'succes' ) : ?>
        <div class="ls-newsletter-msg ls-newsletter-msg--succes">
            Merci ! Vous êtes bien inscrit(e) à notre newsletter.
        </div>
    <?php elseif ( $status === 'existe' ) : ?>
        <div class="ls-newsletter-msg ls-newsletter-msg--info">
            Cette adresse email est déjà inscrite.
        </div>
    <?php elseif ( $status === 'erreur' ) : ?>
        <div class="ls-newsletter-msg ls-newsletter-msg--erreur">
            Adresse email invalide. Veuillez réessayer.
        </div>
    <?php endif; ?>

    <form class="ls-newsletter-form" method="post" action="">
        <?php wp_nonce_field( 'learnsphere_newsletter_action', 'learnsphere_newsletter_nonce' ); ?>

        <!-- Honeypot anti-spam -->
        <div style="position:absolute;left:-9999px;opacity:0;height:0;overflow:hidden" aria-hidden="true">
            <input type="text" name="ls_hp_email" value="" tabindex="-1" autocomplete="off">
        </div>

        <label for="ls-newsletter-email">Votre adresse email</label>
        <input
            type="email"
            id="ls-newsletter-email"
            name="learnsphere_email"
            placeholder="exemple@email.com"
            required
        >
        <button type="submit">S'inscrire à la newsletter</button>
    </form>
    <?php
    return ob_get_clean();
}
