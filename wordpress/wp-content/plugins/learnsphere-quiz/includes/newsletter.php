<?php
// Sécurité : empêcher l'accès direct
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ─── Création de la table à l'activation ──────────────────────────────────
function learnsphere_create_newsletter_table() {
    global $wpdb;

    $table_name      = $wpdb->prefix . LEARNSPHERE_TABLE_NEWSLETTER;
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS {$table_name} (
        id          BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        email       VARCHAR(200)        NOT NULL,
        date_inscription DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY email (email)
    ) {$charset_collate};";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );
}

// ─── Traitement du formulaire newsletter (POST) ───────────────────────────
add_action( 'init', 'learnsphere_handle_newsletter_form' );

function learnsphere_handle_newsletter_form() {
    // On vérifie que la requête vient bien de notre formulaire
    if ( ! isset( $_POST['learnsphere_newsletter_nonce'] ) ) {
        return;
    }

    if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['learnsphere_newsletter_nonce'] ) ), 'learnsphere_newsletter_action' ) ) {
        wp_die( 'Requête invalide.' );
    }

    $email = isset( $_POST['learnsphere_email'] ) ? sanitize_email( wp_unslash( $_POST['learnsphere_email'] ) ) : '';

    if ( ! is_email( $email ) ) {
        // Redirige avec une erreur
        wp_safe_redirect( add_query_arg( 'newsletter', 'erreur', wp_get_referer() ) );
        exit;
    }

    global $wpdb;
    $table = $wpdb->prefix . LEARNSPHERE_TABLE_NEWSLETTER;

    // Vérifie si l'email est déjà inscrit
    $exists = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE email = %s", $email ) );

    if ( $exists ) {
        wp_safe_redirect( add_query_arg( 'newsletter', 'existe', wp_get_referer() ) );
        exit;
    }

    // Insertion sécurisée
    $wpdb->insert(
        $table,
        [ 'email' => $email, 'date_inscription' => current_time( 'mysql' ) ],
        [ '%s', '%s' ]
    );

    wp_safe_redirect( add_query_arg( 'newsletter', 'succes', wp_get_referer() ) );
    exit;
}

// ─── Envoi email aux inscrits lors d'une publication ─────────────────────
add_action( 'publish_course', 'learnsphere_notify_newsletter_on_publish', 10, 2 );
add_action( 'publish_quiz',   'learnsphere_notify_newsletter_on_publish', 10, 2 );

function learnsphere_notify_newsletter_on_publish( $post_id, $post ) {
    // On n'envoie qu'au vrai passage en "publié" (pas lors d'une mise à jour)
    if ( $post->post_status !== 'publish' ) {
        return;
    }

    // Évite les envois multiples si le post était déjà publié
    if ( get_post_meta( $post_id, '_learnsphere_notif_sent', true ) ) {
        return;
    }

    global $wpdb;
    $table  = $wpdb->prefix . LEARNSPHERE_TABLE_NEWSLETTER;
    $emails = $wpdb->get_col( "SELECT email FROM {$table}" );

    if ( empty( $emails ) ) {
        return;
    }

    $type    = $post->post_type === 'course' ? 'cours' : 'quiz';
    $titre   = get_the_title( $post_id );
    $lien    = get_permalink( $post_id );
    $sujet   = sprintf( '[LearnSphere] Nouveau %s disponible : %s', $type, $titre );
    $message = sprintf(
        "Bonjour,\n\nUn nouveau %s est disponible sur LearnSphere : \"%s\"\n\nDécouvrez-le ici : %s\n\nÀ bientôt sur LearnSphere !",
        $type,
        $titre,
        $lien
    );
    $headers = [ 'Content-Type: text/plain; charset=UTF-8' ];

    foreach ( $emails as $email ) {
        wp_mail( $email, $sujet, $message, $headers );
    }

    // Marque la notification comme envoyée
    update_post_meta( $post_id, '_learnsphere_notif_sent', true );
}

// ─── Menu admin : Inscrits Newsletter ────────────────────────────────────
add_action( 'admin_menu', 'learnsphere_add_newsletter_admin_menu' );

function learnsphere_add_newsletter_admin_menu() {
    add_menu_page(
        'Newsletter LearnSphere',      // Titre de page
        'Newsletter',                  // Titre du menu
        'manage_options',              // Capacité requise
        'learnsphere-newsletter',      // Slug
        'learnsphere_newsletter_admin_page', // Callback
        'dashicons-email-alt',
        30
    );
}
