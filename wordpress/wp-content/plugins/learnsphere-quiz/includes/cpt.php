<?php
// Sécurité : empêcher l'accès direct
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Enregistrement des CPTs au bon hook
add_action( 'init', 'learnsphere_register_cpts' );

/**
 * Enregistre les Custom Post Types 'course' et 'quiz'.
 */
function learnsphere_register_cpts() {
    learnsphere_register_cpt_course();
    learnsphere_register_cpt_quiz();
}

// ─── CPT : Course (Cours) ─────────────────────────────────────────────────
function learnsphere_register_cpt_course() {
    $labels = [
        'name'               => 'Cours',
        'singular_name'      => 'Cours',
        'menu_name'          => 'Cours',
        'add_new'            => 'Ajouter un cours',
        'add_new_item'       => 'Ajouter un nouveau cours',
        'edit_item'          => 'Modifier le cours',
        'new_item'           => 'Nouveau cours',
        'view_item'          => 'Voir le cours',
        'search_items'       => 'Rechercher des cours',
        'not_found'          => 'Aucun cours trouvé',
        'not_found_in_trash' => 'Aucun cours dans la corbeille',
        'all_items'          => 'Tous les cours',
    ];

    $args = [
        'labels'      => $labels,
        'public'      => true,
        'has_archive' => true,
        'menu_icon'   => 'dashicons-welcome-learn-more',
        'supports'    => [ 'title', 'editor', 'thumbnail' ],
        'rewrite'     => [ 'slug' => 'cours' ],
        'show_in_rest' => true, // compatibilité Gutenberg
    ];

    register_post_type( 'course', $args );
}

// ─── CPT : Quiz ───────────────────────────────────────────────────────────
function learnsphere_register_cpt_quiz() {
    $labels = [
        'name'               => 'Quiz',
        'singular_name'      => 'Quiz',
        'menu_name'          => 'Quiz',
        'add_new'            => 'Ajouter un quiz',
        'add_new_item'       => 'Ajouter un nouveau quiz',
        'edit_item'          => 'Modifier le quiz',
        'new_item'           => 'Nouveau quiz',
        'view_item'          => 'Voir le quiz',
        'search_items'       => 'Rechercher des quiz',
        'not_found'          => 'Aucun quiz trouvé',
        'not_found_in_trash' => 'Aucun quiz dans la corbeille',
        'all_items'          => 'Tous les quiz',
    ];

    $args = [
        'labels'      => $labels,
        'public'      => true,
        'has_archive' => true,
        'menu_icon'   => 'dashicons-format-quiz',
        'supports'    => [ 'title', 'editor', 'thumbnail' ],
        'rewrite'     => [ 'slug' => 'quiz' ],
        'show_in_rest' => true,
    ];

    register_post_type( 'quiz', $args );
}
