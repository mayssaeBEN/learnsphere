<?php
// Sécurité : empêcher l'accès direct
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'wp_enqueue_scripts', 'learnsphere_enqueue_assets' );

function learnsphere_enqueue_assets() {
    // On charge les assets uniquement si la page contient un shortcode quiz ou newsletter
    // (pour éviter de surcharger toutes les pages)
    global $post;

    $has_quiz       = is_a( $post, 'WP_Post' ) && has_shortcode( $post->post_content, 'quiz' );
    $has_newsletter = is_a( $post, 'WP_Post' ) && has_shortcode( $post->post_content, 'newsletter_form' );
    $is_quiz_cpt    = is_singular( 'quiz' );

    if ( $has_quiz || $is_quiz_cpt ) {
        // CSS du quiz
        wp_enqueue_style(
            'learnsphere-quiz',
            LEARNSPHERE_PLUGIN_URL . 'assets/css/quiz.css',
            [],
            LEARNSPHERE_VERSION
        );

        // JS du quiz (chargé en pied de page, defer)
        wp_enqueue_script(
            'learnsphere-quiz',
            LEARNSPHERE_PLUGIN_URL . 'assets/js/quiz.js',
            [],              // Pas de dépendance jQuery : vanilla JS
            LEARNSPHERE_VERSION,
            true             // in_footer = true
        );
    }

    if ( $has_newsletter ) {
        // Réutilise le CSS commun pour le formulaire newsletter
        wp_enqueue_style(
            'learnsphere-quiz',
            LEARNSPHERE_PLUGIN_URL . 'assets/css/quiz.css',
            [],
            LEARNSPHERE_VERSION
        );
    }
}
