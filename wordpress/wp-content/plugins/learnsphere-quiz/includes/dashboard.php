<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'wp_dashboard_setup', 'learnsphere_register_dashboard_widget' );

function learnsphere_register_dashboard_widget() {
    wp_add_dashboard_widget(
        'learnsphere_stats',
        'LearnSphere — Statistiques',
        'learnsphere_dashboard_widget_render'
    );
}

function learnsphere_dashboard_widget_render() {
    global $wpdb;

    $nb_cours  = wp_count_posts( 'course' )->publish ?? 0;
    $nb_quiz   = wp_count_posts( 'quiz' )->publish   ?? 0;
    $nb_inscrits = (int) $wpdb->get_var(
        "SELECT COUNT(*) FROM {$wpdb->prefix}" . LEARNSPHERE_TABLE_NEWSLETTER
    );
    ?>
    <ul style="margin:0;padding:0;list-style:none;display:flex;gap:1.5rem;flex-wrap:wrap">
        <li style="text-align:center;flex:1;min-width:80px;padding:12px;background:#f0f6fc;border-radius:6px">
            <strong style="font-size:2rem;display:block;color:#0073aa"><?php echo $nb_cours; ?></strong>
            <span style="font-size:0.85rem;color:#555">Cours publiés</span>
        </li>
        <li style="text-align:center;flex:1;min-width:80px;padding:12px;background:#f0f6fc;border-radius:6px">
            <strong style="font-size:2rem;display:block;color:#0073aa"><?php echo $nb_quiz; ?></strong>
            <span style="font-size:0.85rem;color:#555">Quiz publiés</span>
        </li>
        <li style="text-align:center;flex:1;min-width:80px;padding:12px;background:#f0f6fc;border-radius:6px">
            <strong style="font-size:2rem;display:block;color:#0073aa"><?php echo $nb_inscrits; ?></strong>
            <span style="font-size:0.85rem;color:#555">Inscrits newsletter</span>
        </li>
    </ul>
    <p style="margin:12px 0 0;text-align:right">
        <a href="<?php echo admin_url( 'admin.php?page=learnsphere-newsletter' ); ?>">
            Gérer la newsletter →
        </a>
    </p>
    <?php
}
