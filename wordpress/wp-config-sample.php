<?php
/**
 * Configuration WordPress — FICHIER EXEMPLE
 *
 * Copier ce fichier en wp-config.php et remplir vos informations locales.
 * Ne jamais committer wp-config.php (contient vos identifiants).
 *
 * @package WordPress
 */

// ** Paramètres de la base de données ** //
define( 'DB_NAME',     'WoRdPressmyt' );   // Nom de votre base MySQL
define( 'DB_USER',     'root' );           // Votre utilisateur MySQL
define( 'DB_PASSWORD', '' );               // Votre mot de passe MySQL
define( 'DB_HOST',     'localhost' );      // Généralement localhost
define( 'DB_CHARSET',  'utf8mb4' );
define( 'DB_COLLATE',  '' );

/**
 * Clés de sécurité uniques — GÉNÉRER LES VÔTRES sur :
 * https://api.wordpress.org/secret-key/1.1/salt/
 */
define( 'AUTH_KEY',         'remplacer-par-une-valeur-unique' );
define( 'SECURE_AUTH_KEY',  'remplacer-par-une-valeur-unique' );
define( 'LOGGED_IN_KEY',    'remplacer-par-une-valeur-unique' );
define( 'NONCE_KEY',        'remplacer-par-une-valeur-unique' );
define( 'AUTH_SALT',        'remplacer-par-une-valeur-unique' );
define( 'SECURE_AUTH_SALT', 'remplacer-par-une-valeur-unique' );
define( 'LOGGED_IN_SALT',   'remplacer-par-une-valeur-unique' );
define( 'NONCE_SALT',       'remplacer-par-une-valeur-unique' );

// Préfixe des tables WordPress
$table_prefix = 'wp_';

// Mode debug (mettre true pour déboguer, false en production)
define( 'WP_DEBUG', false );

// Chemin absolu vers WordPress
if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
