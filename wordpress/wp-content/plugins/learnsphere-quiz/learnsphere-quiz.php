<?php
/**
 * Plugin Name: LearnSphere Quiz
 * Plugin URI:  https://github.com/mayssaeBEN
 * Description: Plugin principal de LearnSphere – CPTs Course et Quiz, champs ACF, shortcodes quiz, newsletter.
 * Version:     1.0.0
 * Author:      Maysa & Teddy – Epitech
 * Text Domain: learnsphere-quiz
 * License:     GPL-2.0+
 */

// Sécurité : empêcher l'accès direct au fichier
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Constantes utiles dans tout le plugin
define( 'LEARNSPHERE_VERSION',     '1.0.0' );
define( 'LEARNSPHERE_PLUGIN_DIR',  plugin_dir_path( __FILE__ ) );
define( 'LEARNSPHERE_PLUGIN_URL',  plugin_dir_url( __FILE__ ) );
define( 'LEARNSPHERE_TABLE_NEWSLETTER', 'learnsphere_newsletter' );

// ─── Inclusion des sous-fichiers ───────────────────────────────────────────
require_once LEARNSPHERE_PLUGIN_DIR . 'includes/cpt.php';
require_once LEARNSPHERE_PLUGIN_DIR . 'includes/acf.php';
require_once LEARNSPHERE_PLUGIN_DIR . 'includes/newsletter.php';
require_once LEARNSPHERE_PLUGIN_DIR . 'includes/admin-newsletter.php';
require_once LEARNSPHERE_PLUGIN_DIR . 'includes/contact.php';
require_once LEARNSPHERE_PLUGIN_DIR . 'includes/shortcodes.php';
require_once LEARNSPHERE_PLUGIN_DIR . 'includes/enqueue.php';
require_once LEARNSPHERE_PLUGIN_DIR . 'includes/dashboard.php';
require_once LEARNSPHERE_PLUGIN_DIR . 'admin/newsletter-page.php';

// ─── Activation : création de la table newsletter ─────────────────────────
register_activation_hook( __FILE__, 'learnsphere_activate' );
function learnsphere_activate() {
    learnsphere_create_newsletter_table();
    // Flush des rewrite rules pour les CPTs
    learnsphere_register_cpts();
    flush_rewrite_rules();
}

// ─── Désactivation : flush des rewrite rules ──────────────────────────────
register_deactivation_hook( __FILE__, 'learnsphere_deactivate' );
function learnsphere_deactivate() {
    flush_rewrite_rules();
}
