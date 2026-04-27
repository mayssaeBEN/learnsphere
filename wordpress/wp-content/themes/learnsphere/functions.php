<?php
// Sécurité : empêcher l'accès direct
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Charge le CSS du thème parent (obligatoire pour un thème enfant FSE)
add_action( 'wp_enqueue_scripts', 'learnsphere_theme_enqueue' );
function learnsphere_theme_enqueue() {
    wp_enqueue_style(
        'learnsphere-parent',
        get_template_directory_uri() . '/style.css',
        [],
        wp_get_theme( get_template() )->get( 'Version' )
    );
    wp_enqueue_style(
        'learnsphere-child',
        get_stylesheet_uri(),
        [ 'learnsphere-parent' ],
        wp_get_theme()->get( 'Version' )
    );
}

// Active les commentaires sur le CPT 'course' sans connexion requise
add_filter( 'comments_open', 'learnsphere_allow_course_comments', 10, 2 );
function learnsphere_allow_course_comments( $open, $post_id ) {
    if ( get_post_type( $post_id ) === 'course' ) {
        return true;
    }
    return $open;
}

// Autorise les commentaires sans compte sur les cours
add_filter( 'option_require_name_email', '__return_false' );
