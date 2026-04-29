<?php
/**
 * Plugin Name: LearnSphere Quiz
 * Plugin URI:  https://github.com/mayssaeBEN
 * Description: Plugin principal de LearnSphere – CPTs Course et Quiz, champs Meta Box, shortcodes quiz, newsletter.
 * Version:     1.1.0
 * Author:      Maysa & Teddy – Epitech
 * Text Domain: learnsphere-quiz
 * License:     GPL-2.0+
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'LEARNSPHERE_VERSION',          '1.1.0' );
define( 'LEARNSPHERE_PLUGIN_DIR',       plugin_dir_path( __FILE__ ) );
define( 'LEARNSPHERE_PLUGIN_URL',       plugin_dir_url( __FILE__ ) );
define( 'LEARNSPHERE_TABLE_NEWSLETTER', 'learnsphere_newsletter' );

// ─── Sous-fichiers ────────────────────────────────────────────────────────
require_once LEARNSPHERE_PLUGIN_DIR . 'includes/cpt.php';
require_once LEARNSPHERE_PLUGIN_DIR . 'includes/fse-shortcodes.php';
require_once LEARNSPHERE_PLUGIN_DIR . 'includes/acf.php';            // champs simples Meta Box (image, difficulté, catégorie)
require_once LEARNSPHERE_PLUGIN_DIR . 'includes/quiz-metabox.php';   // metabox native questions/réponses (sans Meta Box Group)
require_once LEARNSPHERE_PLUGIN_DIR . 'includes/shortcodes.php';     // [quiz], [newsletter_form], [contact_form]
require_once LEARNSPHERE_PLUGIN_DIR . 'includes/contact.php';
require_once LEARNSPHERE_PLUGIN_DIR . 'includes/newsletter.php';
require_once LEARNSPHERE_PLUGIN_DIR . 'includes/enqueue.php';
require_once LEARNSPHERE_PLUGIN_DIR . 'includes/dashboard.php';
require_once LEARNSPHERE_PLUGIN_DIR . 'admin/newsletter-page.php';

// ─── Activation ───────────────────────────────────────────────────────────
register_activation_hook( __FILE__, 'learnsphere_activate' );
function learnsphere_activate() {
    learnsphere_create_newsletter_table();
    learnsphere_register_cpts();
    flush_rewrite_rules();
}

// ─── Désactivation ────────────────────────────────────────────────────────
register_deactivation_hook( __FILE__, 'learnsphere_deactivate' );
function learnsphere_deactivate() {
    flush_rewrite_rules();
}
