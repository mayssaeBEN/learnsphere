<?php
// Sécurité : empêcher l'accès direct
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Enregistrement des shortcodes
add_shortcode( 'quiz',            'learnsphere_shortcode_quiz' );
add_shortcode( 'newsletter_form', 'learnsphere_shortcode_newsletter' );

// ─── Helpers ──────────────────────────────────────────────────────────────

/**
 * Récupère les questions d'un quiz via Meta Box.
 * Retourne un tableau normalisé identique à celui qu'ACF produisait,
 * pour que le reste du template n'ait pas à changer.
 *
 * @param int $quiz_id
 * @return array
 */
function learnsphere_get_quiz_questions( $quiz_id ) {
    if ( ! function_exists( 'rwmb_meta' ) ) {
        return [];
    }

    $raw = rwmb_meta( 'quiz_questions', [ 'object_type' => 'post' ], $quiz_id );

    if ( empty( $raw ) || ! is_array( $raw ) ) {
        return [];
    }

    $questions = [];

    foreach ( $raw as $row ) {
        // Image de la question : Meta Box stocke un ID d'attachment
        $question_image = null;
        if ( ! empty( $row['question_image'] ) ) {
            // image_advanced dans un group renvoie un tableau d'IDs
            $img_ids = is_array( $row['question_image'] ) ? $row['question_image'] : [ $row['question_image'] ];
            $img_id  = reset( $img_ids );

            if ( $img_id ) {
                $img_src        = wp_get_attachment_image_src( $img_id, 'medium' );
                $question_image = $img_src ? [
                    'url' => $img_src[0],
                    'alt' => get_post_meta( $img_id, '_wp_attachment_image_alt', true ),
                ] : null;
            }
        }

        // Réponses : groupe clonable imbriqué → tableau de rows
        $reponses = [];
        if ( ! empty( $row['question_reponses'] ) && is_array( $row['question_reponses'] ) ) {
            foreach ( $row['question_reponses'] as $rep ) {
                $reponses[] = [ 'reponse_texte' => $rep['reponse_texte'] ?? '' ];
            }
        }

        $questions[] = [
            'question_texte'    => $row['question_texte']  ?? '',
            'question_image'    => $question_image,
            'question_reponses' => $reponses,
            'bonne_reponse'     => intval( $row['bonne_reponse'] ?? 1 ),
        ];
    }

    return $questions;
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
            <?php foreach ( $questions as $index => $question ) :
                $q_num    = $index + 1;
                $reponses = $question['question_reponses'];
                $bonne    = $question['bonne_reponse'];
            ?>
            <div class="ls-quiz__question"
                 data-question="<?php echo $q_num; ?>"
                 data-bonne="<?php echo $bonne; ?>">

                <p class="ls-quiz__question-texte">
                    <strong>Question <?php echo $q_num; ?> :</strong>
                    <?php echo esc_html( $question['question_texte'] ); ?>
                </p>

                <?php if ( ! empty( $question['question_image'] ) ) : ?>
                    <img class="ls-quiz__question-img"
                         src="<?php echo esc_url( $question['question_image']['url'] ); ?>"
                         alt="<?php echo esc_attr( $question['question_image']['alt'] ); ?>"
                         loading="lazy">
                <?php endif; ?>

                <ul class="ls-quiz__reponses">
                    <?php foreach ( $reponses as $r_index => $reponse ) :
                        $r_num = $r_index + 1;
                    ?>
                    <li class="ls-quiz__reponse">
                        <label>
                            <input type="radio"
                                   name="question_<?php echo $quiz_id; ?>_<?php echo $q_num; ?>"
                                   value="<?php echo $r_num; ?>">
                            <?php echo esc_html( $reponse['reponse_texte'] ); ?>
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
