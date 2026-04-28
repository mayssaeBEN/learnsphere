<?php
// Sécurité : empêcher l'accès direct
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Inclusion des modules SEO et performance
require_once get_stylesheet_directory() . '/includes/seo.php';
require_once get_stylesheet_directory() . '/includes/performance.php';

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

// ── Traitement du formulaire de contact ──────────────────────────────────
add_action( 'init', 'learnsphere_handle_contact_form' );
function learnsphere_handle_contact_form() {
    if ( ! isset( $_POST['learnsphere_contact_nonce'] ) ) {
        return;
    }

    if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['learnsphere_contact_nonce'] ) ), 'learnsphere_contact_action' ) ) {
        wp_die( 'Requête invalide.' );
    }

    // Honeypot : si le champ caché est rempli → c'est un bot, on ignore silencieusement
    if ( ! empty( $_POST['ls_website'] ) ) {
        wp_safe_redirect( add_query_arg( 'contact', 'succes', wp_get_referer() ) );
        exit;
    }

    $nom     = isset( $_POST['contact_nom'] )     ? sanitize_text_field( wp_unslash( $_POST['contact_nom'] ) )     : '';
    $email   = isset( $_POST['contact_email'] )   ? sanitize_email( wp_unslash( $_POST['contact_email'] ) )         : '';
    $message = isset( $_POST['contact_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['contact_message'] ) ) : '';

    // Validation basique
    if ( ! $nom || ! is_email( $email ) || ! $message ) {
        wp_safe_redirect( add_query_arg( 'contact', 'erreur', wp_get_referer() ) );
        exit;
    }

    $destinataire = get_option( 'admin_email' );
    $sujet        = sprintf( '[LearnSphere] Nouveau message de %s', $nom );
    $corps        = sprintf(
        "Vous avez reçu un nouveau message via le formulaire de contact LearnSphere.\n\n" .
        "Nom : %s\n" .
        "Email : %s\n\n" .
        "Message :\n%s",
        $nom,
        $email,
        $message
    );
    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        sprintf( 'Reply-To: %s <%s>', $nom, $email ),
    ];

    $envoye = wp_mail( $destinataire, $sujet, $corps, $headers );

    $statut = $envoye ? 'succes' : 'erreur-envoi';
    wp_safe_redirect( add_query_arg( 'contact', $statut, wp_get_referer() ) );
    exit;
}
