<?php
/**
 * Optimisations de performance :
 * suppression des scripts inutiles, lazy loading, preconnect, headers cache.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ── Désactivation des emojis WordPress (~20 KB économisés par page) ──────
add_action( 'init', 'learnsphere_disable_emojis' );

function learnsphere_disable_emojis() {
    remove_action( 'wp_head',             'print_emoji_detection_script', 7 );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'wp_print_styles',     'print_emoji_styles' );
    remove_action( 'admin_print_styles',  'print_emoji_styles' );
    remove_filter( 'the_content_feed',    'wp_staticize_emoji' );
    remove_filter( 'comment_text_rss',    'wp_staticize_emoji' );
    remove_filter( 'wp_mail',             'wp_staticize_emoji_for_email' );
    add_filter( 'tiny_mce_plugins',       'learnsphere_remove_tinymce_emojis' );
    add_filter( 'wp_resource_hints',      'learnsphere_remove_emoji_dns_prefetch', 10, 2 );
}

function learnsphere_remove_tinymce_emojis( $plugins ) {
    return array_diff( $plugins, [ 'wpemoji' ] );
}

function learnsphere_remove_emoji_dns_prefetch( $urls, $relation_type ) {
    if ( $relation_type === 'dns-prefetch' ) {
        return array_filter( $urls, fn( $url ) => ! str_contains( $url, 'twemoji' ) );
    }
    return $urls;
}

// ── Désactivation de XML-RPC (sécurité + performance) ───────────────────
add_filter( 'xmlrpc_enabled', '__return_false' );

// ── Suppression des query strings sur CSS/JS (meilleur cache CDN) ────────
add_filter( 'style_loader_src',  'learnsphere_remove_query_strings' );
add_filter( 'script_loader_src', 'learnsphere_remove_query_strings' );

function learnsphere_remove_query_strings( $src ) {
    // Garde les query strings des scripts d'admin et de sécurité
    if ( is_admin() ) {
        return $src;
    }
    $parts = explode( '?ver=', $src );
    return $parts[0];
}

// ── Preconnect pour les polices Google et ressources externes ────────────
add_action( 'wp_head', 'learnsphere_resource_hints', 2 );

function learnsphere_resource_hints() {
    // Preconnect OpenStreetMap (utilisé sur la page contact)
    if ( is_page( 'contact' ) ) {
        echo '<link rel="preconnect" href="https://tile.openstreetmap.org">' . "\n";
        echo '<link rel="preconnect" href="https://unpkg.com">' . "\n";
    }
}

// ── Lazy loading natif sur toutes les images (attribut loading="lazy") ───
// WordPress >= 5.5 l'ajoute automatiquement, mais on force pour les imgs
// insérées via get_the_post_thumbnail() dans nos templates
add_filter( 'wp_lazy_loading_enabled', '__return_true' );

// ── En-têtes HTTP de cache pour les ressources statiques ─────────────────
add_action( 'send_headers', 'learnsphere_cache_headers' );

function learnsphere_cache_headers() {
    // On ne touche pas à l'admin ni aux pages dynamiques
    if ( is_admin() || is_user_logged_in() ) {
        return;
    }

    if ( is_singular() || is_archive() || is_front_page() ) {
        // Cache public 1 heure pour les pages WordPress
        header( 'Cache-Control: public, max-age=3600, s-maxage=3600' );
    }
}

// ── Suppression du script Block Editor inutile sur le front-end ──────────
add_action( 'wp_enqueue_scripts', 'learnsphere_dequeue_unused_scripts', 100 );

function learnsphere_dequeue_unused_scripts() {
    // Retire le CSS global de Gutenberg sur le front si pas nécessaire
    if ( ! is_singular() || ! has_blocks() ) {
        wp_dequeue_style( 'wp-block-library' );
        wp_dequeue_style( 'wp-block-library-theme' );
        wp_dequeue_style( 'global-styles' );
    }
}

// ── Taille d'image supplémentaire optimisée pour les cards ───────────────
add_action( 'after_setup_theme', 'learnsphere_image_sizes' );

function learnsphere_image_sizes() {
    add_theme_support( 'post-thumbnails' );
    // Format card (16:9, 480px de large)
    add_image_size( 'learnsphere-card', 480, 270, true );
    // Format couverture single (large)
    add_image_size( 'learnsphere-cover', 1200, 500, true );
}
