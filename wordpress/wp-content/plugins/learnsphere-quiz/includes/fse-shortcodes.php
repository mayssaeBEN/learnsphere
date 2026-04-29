<?php
/**
 * Shortcodes utilisés dans les templates FSE (HTML).
 * Permettent d'injecter du contenu PHP dynamique dans les block templates.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$labels_diff = [
    'facile'    => 'Facile',
    'moyen'     => 'Moyen',
    'difficile' => 'Difficile',
];
$labels_cat = [
    'informatique' => 'Informatique',
    'langue'       => 'Langue',
    'marketing'    => 'Marketing',
    'design'       => 'Design',
    'entreprise'   => 'Entreprise',
];

// ─── [ls_post_badges] : badges difficulté + catégorie du post courant ────
add_shortcode( 'ls_post_badges', function() use ( $labels_diff, $labels_cat ) {
    $post_id   = get_the_ID();
    if ( ! $post_id ) return '';
    $prefix    = get_post_type( $post_id ) === 'quiz' ? 'quiz' : 'course';
    $diff      = get_post_meta( $post_id, $prefix . '_difficulte', true );
    $cat       = get_post_meta( $post_id, $prefix . '_categorie',  true );

    $out = '<div class="ls-card__meta">';
    if ( $diff && isset( $labels_diff[ $diff ] ) ) {
        $out .= '<span class="ls-badge ls-badge--' . esc_attr( $diff ) . '">' . esc_html( $labels_diff[ $diff ] ) . '</span>';
    }
    if ( $cat && isset( $labels_cat[ $cat ] ) ) {
        $out .= '<span class="ls-badge ls-badge--cat">' . esc_html( $labels_cat[ $cat ] ) . '</span>';
    }
    $out .= '</div>';
    return $out;
} );

// ─── [ls_single_meta] : badges + date pour les pages single ─────────────
add_shortcode( 'ls_single_meta', function() use ( $labels_diff, $labels_cat ) {
    $post_id = get_the_ID();
    if ( ! $post_id ) return '';
    $prefix  = get_post_type( $post_id ) === 'quiz' ? 'quiz' : 'course';
    $diff    = get_post_meta( $post_id, $prefix . '_difficulte', true );
    $cat     = get_post_meta( $post_id, $prefix . '_categorie',  true );

    $out = '<div class="ls-course__badges">';
    if ( $diff && isset( $labels_diff[ $diff ] ) ) {
        $out .= '<span class="ls-badge ls-badge--' . esc_attr( $diff ) . '">' . esc_html( $labels_diff[ $diff ] ) . '</span>';
    }
    if ( $cat && isset( $labels_cat[ $cat ] ) ) {
        $out .= '<span class="ls-badge ls-badge--cat">' . esc_html( $labels_cat[ $cat ] ) . '</span>';
    }
    $out .= '</div>';
    $out .= '<div class="ls-course__meta"><span class="ls-course__date">Publié le ' . esc_html( get_the_date( 'd/m/Y' ) ) . '</span></div>';
    return $out;
} );

// ─── [ls_course_filters] : formulaire de filtres pour l'archive cours ───
add_shortcode( 'ls_course_filters', function() {
    $diff      = isset( $_GET['difficulte'] ) ? sanitize_text_field( wp_unslash( $_GET['difficulte'] ) ) : '';
    $cat       = isset( $_GET['categorie'] )  ? sanitize_text_field( wp_unslash( $_GET['categorie'] ) )  : '';
    $tri       = isset( $_GET['tri'] ) && $_GET['tri'] === 'asc' ? 'asc' : 'desc';
    $recherche = isset( $_GET['recherche'] )  ? sanitize_text_field( wp_unslash( $_GET['recherche'] ) )  : '';
    $action    = get_post_type_archive_link( 'course' ) ?: '/cours/';
    $has       = $diff || $cat || $recherche || $tri === 'asc';

    ob_start(); ?>
    <form class="ls-filters" method="get" action="<?php echo esc_url( $action ); ?>">
        <div class="ls-filters__row">
            <div class="ls-filters__field ls-filters__field--search">
                <input type="search" name="recherche" value="<?php echo esc_attr( $recherche ); ?>" placeholder="Rechercher un cours…">
            </div>
            <div class="ls-filters__field">
                <select name="difficulte">
                    <option value="">Toutes les difficultés</option>
                    <option value="facile"    <?php selected( $diff, 'facile' ); ?>>Facile</option>
                    <option value="moyen"     <?php selected( $diff, 'moyen' ); ?>>Moyen</option>
                    <option value="difficile" <?php selected( $diff, 'difficile' ); ?>>Difficile</option>
                </select>
            </div>
            <div class="ls-filters__field">
                <select name="categorie">
                    <option value="">Toutes les catégories</option>
                    <option value="informatique" <?php selected( $cat, 'informatique' ); ?>>Informatique</option>
                    <option value="langue"       <?php selected( $cat, 'langue' ); ?>>Langue</option>
                    <option value="marketing"    <?php selected( $cat, 'marketing' ); ?>>Marketing</option>
                    <option value="design"       <?php selected( $cat, 'design' ); ?>>Design</option>
                    <option value="entreprise"   <?php selected( $cat, 'entreprise' ); ?>>Entreprise</option>
                </select>
            </div>
            <div class="ls-filters__field">
                <select name="tri">
                    <option value="desc" <?php selected( $tri, 'desc' ); ?>>Plus récents</option>
                    <option value="asc"  <?php selected( $tri, 'asc' ); ?>>Plus anciens</option>
                </select>
            </div>
            <button type="submit" class="ls-filters__btn">Filtrer</button>
            <?php if ( $has ) : ?>
                <a href="<?php echo esc_url( $action ); ?>" class="ls-filters__reset">Réinitialiser</a>
            <?php endif; ?>
        </div>
    </form>
    <?php return ob_get_clean();
} );

// ─── [ls_quiz_filters] : formulaire de filtres pour l'archive quiz ───────
add_shortcode( 'ls_quiz_filters', function() {
    $diff      = isset( $_GET['difficulte'] ) ? sanitize_text_field( wp_unslash( $_GET['difficulte'] ) ) : '';
    $cat       = isset( $_GET['categorie'] )  ? sanitize_text_field( wp_unslash( $_GET['categorie'] ) )  : '';
    $tri       = isset( $_GET['tri'] ) && $_GET['tri'] === 'asc' ? 'asc' : 'desc';
    $recherche = isset( $_GET['recherche'] )  ? sanitize_text_field( wp_unslash( $_GET['recherche'] ) )  : '';
    $action    = get_post_type_archive_link( 'quiz' ) ?: '/quiz/';
    $has       = $diff || $cat || $recherche || $tri === 'asc';

    ob_start(); ?>
    <form class="ls-filters" method="get" action="<?php echo esc_url( $action ); ?>">
        <div class="ls-filters__row">
            <div class="ls-filters__field ls-filters__field--search">
                <input type="search" name="recherche" value="<?php echo esc_attr( $recherche ); ?>" placeholder="Rechercher un quiz…">
            </div>
            <div class="ls-filters__field">
                <select name="difficulte">
                    <option value="">Toutes les difficultés</option>
                    <option value="facile"    <?php selected( $diff, 'facile' ); ?>>Facile</option>
                    <option value="moyen"     <?php selected( $diff, 'moyen' ); ?>>Moyen</option>
                    <option value="difficile" <?php selected( $diff, 'difficile' ); ?>>Difficile</option>
                </select>
            </div>
            <div class="ls-filters__field">
                <select name="categorie">
                    <option value="">Toutes les catégories</option>
                    <option value="informatique" <?php selected( $cat, 'informatique' ); ?>>Informatique</option>
                    <option value="langue"       <?php selected( $cat, 'langue' ); ?>>Langue</option>
                    <option value="marketing"    <?php selected( $cat, 'marketing' ); ?>>Marketing</option>
                    <option value="design"       <?php selected( $cat, 'design' ); ?>>Design</option>
                    <option value="entreprise"   <?php selected( $cat, 'entreprise' ); ?>>Entreprise</option>
                </select>
            </div>
            <div class="ls-filters__field">
                <select name="tri">
                    <option value="desc" <?php selected( $tri, 'desc' ); ?>>Plus récents</option>
                    <option value="asc"  <?php selected( $tri, 'asc' ); ?>>Plus anciens</option>
                </select>
            </div>
            <button type="submit" class="ls-filters__btn">Filtrer</button>
            <?php if ( $has ) : ?>
                <a href="<?php echo esc_url( $action ); ?>" class="ls-filters__reset">Réinitialiser</a>
            <?php endif; ?>
        </div>
    </form>
    <?php return ob_get_clean();
} );

// ─── [ls_quiz_render] : affiche le quiz du post courant ──────────────────
add_shortcode( 'ls_quiz_render', function() {
    $post_id = get_the_ID();
    if ( ! $post_id || get_post_type( $post_id ) !== 'quiz' ) {
        return '<p class="ls-quiz-error">Quiz introuvable.</p>';
    }
    return do_shortcode( '[quiz id="' . intval( $post_id ) . '"]' );
} );
