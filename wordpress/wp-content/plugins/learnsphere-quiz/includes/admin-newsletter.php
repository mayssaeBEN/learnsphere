<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Page admin : inscrits newsletter avec export CSV et suppression.
 */
function learnsphere_newsletter_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'Accès non autorisé.' );
    }

    global $wpdb;
    $table = $wpdb->prefix . LEARNSPHERE_TABLE_NEWSLETTER;

    // ── Suppression d'un inscrit ──────────────────────────────────────────
    if (
        isset( $_GET['action'], $_GET['id'], $_GET['_wpnonce'] ) &&
        $_GET['action'] === 'supprimer' &&
        wp_verify_nonce( sanitize_text_field( $_GET['_wpnonce'] ), 'ls_supprimer_inscrit' )
    ) {
        $wpdb->delete( $table, [ 'id' => intval( $_GET['id'] ) ], [ '%d' ] );
        echo '<div class="notice notice-success"><p>Inscrit supprimé.</p></div>';
    }

    // ── Export CSV ────────────────────────────────────────────────────────
    if (
        isset( $_GET['action'], $_GET['_wpnonce'] ) &&
        $_GET['action'] === 'export_csv' &&
        wp_verify_nonce( sanitize_text_field( $_GET['_wpnonce'] ), 'ls_export_csv' )
    ) {
        $inscrits = $wpdb->get_results( "SELECT email, date_inscription FROM {$table} ORDER BY date_inscription DESC" );

        header( 'Content-Type: text/csv; charset=UTF-8' );
        header( 'Content-Disposition: attachment; filename="newsletter-learnsphere-' . date( 'Y-m-d' ) . '.csv"' );
        header( 'Pragma: no-cache' );

        $out = fopen( 'php://output', 'w' );
        fprintf( $out, chr( 0xEF ) . chr( 0xBB ) . chr( 0xBF ) ); // BOM UTF-8
        fputcsv( $out, [ 'Email', 'Date d\'inscription' ], ';' );
        foreach ( $inscrits as $row ) {
            fputcsv( $out, [ $row->email, $row->date_inscription ], ';' );
        }
        fclose( $out );
        exit;
    }

    $inscrits = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY date_inscription DESC" );
    $total    = count( $inscrits );
    $export_url  = wp_nonce_url(
        add_query_arg( [ 'page' => 'learnsphere-newsletter', 'action' => 'export_csv' ], admin_url( 'admin.php' ) ),
        'ls_export_csv'
    );
    ?>
    <div class="wrap">
        <h1 style="display:flex;align-items:center;gap:12px">
            Inscrits à la Newsletter LearnSphere
            <a href="<?php echo esc_url( $export_url ); ?>" class="button button-primary">
                ⬇ Exporter CSV
            </a>
        </h1>

        <p>Total : <strong><?php echo $total; ?></strong> inscrit<?php echo $total > 1 ? 's' : ''; ?></p>

        <?php if ( empty( $inscrits ) ) : ?>
            <p>Aucun inscrit pour le moment.</p>
        <?php else : ?>
            <table class="widefat fixed striped">
                <thead>
                    <tr>
                        <th style="width:40px">#</th>
                        <th>Adresse email</th>
                        <th>Date d'inscription</th>
                        <th style="width:100px">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $inscrits as $inscrit ) :
                        $del_url = wp_nonce_url(
                            add_query_arg( [
                                'page'   => 'learnsphere-newsletter',
                                'action' => 'supprimer',
                                'id'     => $inscrit->id,
                            ], admin_url( 'admin.php' ) ),
                            'ls_supprimer_inscrit'
                        );
                    ?>
                        <tr>
                            <td><?php echo intval( $inscrit->id ); ?></td>
                            <td><?php echo esc_html( $inscrit->email ); ?></td>
                            <td><?php echo esc_html( date_i18n( 'd/m/Y à H:i', strtotime( $inscrit->date_inscription ) ) ); ?></td>
                            <td>
                                <a href="<?php echo esc_url( $del_url ); ?>"
                                   class="button button-small"
                                   onclick="return confirm('Supprimer cet inscrit ?')">
                                    Supprimer
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    <?php
}
