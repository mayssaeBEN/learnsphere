<?php
// Sécurité : empêcher l'accès direct
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Inclusion des modules SEO et performance
require_once get_stylesheet_directory() . '/includes/seo.php';
require_once get_stylesheet_directory() . '/includes/performance.php';

// Force le chargement du CSS des blocs navigation + social-links sur toutes les pages
add_action( 'wp_enqueue_scripts', 'learnsphere_force_block_styles', 1 );
function learnsphere_force_block_styles() {
    wp_enqueue_style( 'wp-block-social-links' );
    wp_enqueue_style( 'wp-block-navigation' );
    wp_enqueue_style( 'wp-block-site-logo' );
}

// ── pre_get_posts : filtres archive cours + quiz ──────────────────────────
add_action( 'pre_get_posts', 'learnsphere_filter_archives' );

function learnsphere_filter_archives( $query ) {
    // Uniquement sur le front-end, sur la requête principale, sur les archives CPT
    if ( is_admin() || ! $query->is_main_query() ) {
        return;
    }

    $post_type = $query->get( 'post_type' );
    if ( ! in_array( $post_type, [ 'course', 'quiz' ], true ) &&
         ! $query->is_post_type_archive( [ 'course', 'quiz' ] ) ) {
        return;
    }

    // Détecter le type courant
    $type = $query->is_post_type_archive( 'quiz' ) ? 'quiz' : 'course';

    // Tri
    $tri = isset( $_GET['tri'] ) && $_GET['tri'] === 'asc' ? 'ASC' : 'DESC';
    $query->set( 'orderby', 'date' );
    $query->set( 'order', $tri );
    $query->set( 'posts_per_page', 9 );

    // Recherche
    if ( ! empty( $_GET['recherche'] ) ) {
        $query->set( 's', sanitize_text_field( wp_unslash( $_GET['recherche'] ) ) );
    }

    // Filtres meta (difficulté + catégorie)
    $meta_query = [];

    $diff = isset( $_GET['difficulte'] ) ? sanitize_text_field( wp_unslash( $_GET['difficulte'] ) ) : '';
    if ( $diff ) {
        $meta_query[] = [
            'key'     => $type . '_difficulte',
            'value'   => $diff,
            'compare' => '=',
        ];
    }

    $cat = isset( $_GET['categorie'] ) ? sanitize_text_field( wp_unslash( $_GET['categorie'] ) ) : '';
    if ( $cat ) {
        $meta_query[] = [
            'key'     => $type . '_categorie',
            'value'   => $cat,
            'compare' => '=',
        ];
    }

    if ( ! empty( $meta_query ) ) {
        $query->set( 'meta_query', $meta_query );
    }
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

// ── Enqueue Leaflet.js + CSS uniquement sur la page Contact ──────────────
add_action( 'wp_enqueue_scripts', 'learnsphere_enqueue_contact_assets' );
function learnsphere_enqueue_contact_assets() {
    if ( ! is_page( 'contact' ) ) {
        return;
    }

    // Leaflet CSS
    wp_enqueue_style(
        'leaflet',
        'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
        [],
        '1.9.4'
    );

    // Leaflet JS
    wp_enqueue_script(
        'leaflet',
        'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
        [],
        '1.9.4',
        true
    );

    // Script d'initialisation de la carte
    wp_enqueue_script(
        'learnsphere-contact-map',
        get_stylesheet_directory_uri() . '/assets/js/contact-map.js',
        [ 'leaflet' ],
        wp_get_theme()->get( 'Version' ),
        true
    );
}

// Traitement du formulaire de contact géré dans le plugin (includes/contact.php)
