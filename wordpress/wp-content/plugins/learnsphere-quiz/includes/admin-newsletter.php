<?php
// Sécurité : empêcher l'accès direct
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Page admin : liste des inscrits à la newsletter.
 * Appelée via le menu admin enregistré dans newsletter.php.
 */
function learnsphere_newsletter_admin_page() {
    // Seuls les administrateurs peuvent accéder à cette page
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'Accès non autorisé.' );
    }

    global $wpdb;
    $table    = $wpdb->prefix . LEARNSPHERE_TABLE_NEWSLETTER;
    $inscrits = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY date_inscription DESC" );
    ?>
    <div class="wrap">
        <h1>Inscrits à la Newsletter LearnSphere</h1>

        <?php if ( empty( $inscrits ) ) : ?>
            <p>Aucun inscrit pour le moment.</p>
        <?php else : ?>
            <p>Total : <strong><?php echo count( $inscrits ); ?></strong> inscrit(s)</p>
            <table class="widefat fixed striped">
                <thead>
                    <tr>
                        <th style="width:50px">#</th>
                        <th>Adresse email</th>
                        <th>Date d'inscription</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $inscrits as $inscrit ) : ?>
                        <tr>
                            <td><?php echo intval( $inscrit->id ); ?></td>
                            <td><?php echo esc_html( $inscrit->email ); ?></td>
                            <td><?php echo esc_html( date_i18n( 'd/m/Y à H:i', strtotime( $inscrit->date_inscription ) ) ); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    <?php
}
