<?php
/**
 * Template : page d'archive des cours.
 * Gère la recherche, les filtres difficulté/catégorie/tri et la pagination.
 */
get_header();

// ── Récupération et nettoyage des paramètres GET ──────────────────────────
$filtre_difficulte = isset( $_GET['difficulte'] ) ? sanitize_text_field( wp_unslash( $_GET['difficulte'] ) ) : '';
$filtre_categorie  = isset( $_GET['categorie'] )  ? sanitize_text_field( wp_unslash( $_GET['categorie'] ) )  : '';
$filtre_tri        = isset( $_GET['tri'] ) && $_GET['tri'] === 'asc' ? 'ASC' : 'DESC';
$filtre_recherche  = isset( $_GET['recherche'] )  ? sanitize_text_field( wp_unslash( $_GET['recherche'] ) )  : '';
$paged             = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;

// ── Construction de la WP_Query ───────────────────────────────────────────
$args = [
    'post_type'      => 'course',
    'posts_per_page' => 9,
    'paged'          => $paged,
    'orderby'        => 'date',
    'order'          => $filtre_tri,
];

// Filtres sur les champs custom (post meta)
$meta_query = [];
if ( $filtre_difficulte ) {
    $meta_query[] = [
        'key'     => 'course_difficulte',
        'value'   => $filtre_difficulte,
        'compare' => '=',
    ];
}
if ( $filtre_categorie ) {
    $meta_query[] = [
        'key'     => 'course_categorie',
        'value'   => $filtre_categorie,
        'compare' => '=',
    ];
}
if ( ! empty( $meta_query ) ) {
    $args['meta_query'] = $meta_query;
}

// Recherche par mot-clé (titre + contenu)
if ( $filtre_recherche ) {
    $args['s'] = $filtre_recherche;
}

$cours_query = new WP_Query( $args );

// Labels des options pour l'affichage des badges
$labels_difficulte = [
    'facile'    => 'Facile',
    'moyen'     => 'Moyen',
    'difficile' => 'Difficile',
];
$labels_categorie = [
    'informatique' => 'Informatique',
    'langue'       => 'Langue',
    'marketing'    => 'Marketing',
    'design'       => 'Design',
    'entreprise'   => 'Entreprise',
];
?>

<main class="ls-archive-page">

    <!-- En-tête de la page archive -->
    <div class="ls-archive__hero">
        <div class="ls-archive__hero-inner">
            <h1 class="ls-archive__title">Tous les cours</h1>
            <p class="ls-archive__desc">Explorez notre catalogue et développez vos compétences à votre rythme.</p>
        </div>
    </div>

    <div class="ls-archive__container">

        <!-- ── Barre de filtres ─────────────────────────────────────── -->
        <form class="ls-filters" method="get" action="">
            <div class="ls-filters__row">

                <!-- Recherche -->
                <div class="ls-filters__field ls-filters__field--search">
                    <label for="ls-recherche" class="screen-reader-text">Rechercher</label>
                    <input
                        type="search"
                        id="ls-recherche"
                        name="recherche"
                        value="<?php echo esc_attr( $filtre_recherche ); ?>"
                        placeholder="Rechercher un cours…"
                    >
                </div>

                <!-- Filtre difficulté -->
                <div class="ls-filters__field">
                    <label for="ls-difficulte" class="screen-reader-text">Difficulté</label>
                    <select id="ls-difficulte" name="difficulte">
                        <option value="">Toutes les difficultés</option>
                        <?php foreach ( $labels_difficulte as $val => $label ) : ?>
                            <option value="<?php echo esc_attr( $val ); ?>" <?php selected( $filtre_difficulte, $val ); ?>>
                                <?php echo esc_html( $label ); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Filtre catégorie -->
                <div class="ls-filters__field">
                    <label for="ls-categorie" class="screen-reader-text">Catégorie</label>
                    <select id="ls-categorie" name="categorie">
                        <option value="">Toutes les catégories</option>
                        <?php foreach ( $labels_categorie as $val => $label ) : ?>
                            <option value="<?php echo esc_attr( $val ); ?>" <?php selected( $filtre_categorie, $val ); ?>>
                                <?php echo esc_html( $label ); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Tri -->
                <div class="ls-filters__field">
                    <label for="ls-tri" class="screen-reader-text">Trier par</label>
                    <select id="ls-tri" name="tri">
                        <option value="desc" <?php selected( $filtre_tri, 'DESC' ); ?>>Plus récents</option>
                        <option value="asc"  <?php selected( $filtre_tri, 'ASC' ); ?>>Plus anciens</option>
                    </select>
                </div>

                <button type="submit" class="ls-filters__btn">Filtrer</button>

                <?php if ( $filtre_difficulte || $filtre_categorie || $filtre_recherche || $filtre_tri === 'ASC' ) : ?>
                    <a href="<?php echo esc_url( get_post_type_archive_link( 'course' ) ); ?>" class="ls-filters__reset">
                        Réinitialiser
                    </a>
                <?php endif; ?>

            </div>
        </form>

        <!-- ── Résultats ──────────────────────────────────────────── -->
        <?php if ( $cours_query->have_posts() ) : ?>

            <p class="ls-archive__count">
                <?php
                $total = $cours_query->found_posts;
                printf(
                    '%d cours trouvé%s',
                    $total,
                    $total > 1 ? 's' : ''
                );
                ?>
            </p>

            <div class="ls-cards">
                <?php while ( $cours_query->have_posts() ) : $cours_query->the_post(); ?>
                    <?php
                    $diff  = get_post_meta( get_the_ID(), 'course_difficulte', true );
                    $cat   = get_post_meta( get_the_ID(), 'course_categorie', true );
                    $thumb = get_the_post_thumbnail_url( get_the_ID(), 'medium_large' );
                    ?>
                    <a href="<?php the_permalink(); ?>" class="ls-card">

                        <?php if ( $thumb ) : ?>
                            <img class="ls-card__img"
                                 src="<?php echo esc_url( $thumb ); ?>"
                                 alt="<?php the_title_attribute(); ?>"
                                 loading="lazy">
                        <?php else : ?>
                            <div class="ls-card__img--placeholder">📚</div>
                        <?php endif; ?>

                        <div class="ls-card__body">
                            <div class="ls-card__meta">
                                <?php if ( $diff && isset( $labels_difficulte[ $diff ] ) ) : ?>
                                    <span class="ls-badge ls-badge--<?php echo esc_attr( $diff ); ?>">
                                        <?php echo esc_html( $labels_difficulte[ $diff ] ); ?>
                                    </span>
                                <?php endif; ?>
                                <?php if ( $cat && isset( $labels_categorie[ $cat ] ) ) : ?>
                                    <span class="ls-badge ls-badge--cat">
                                        <?php echo esc_html( $labels_categorie[ $cat ] ); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <h2 class="ls-card__title"><?php the_title(); ?></h2>
                            <p class="ls-card__date"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></p>
                        </div>

                    </a>
                <?php endwhile; ?>
            </div>

            <!-- Pagination -->
            <nav class="ls-pagination" aria-label="Pagination des cours">
                <?php
                echo paginate_links( [
                    'total'     => $cours_query->max_num_pages,
                    'current'   => $paged,
                    'prev_text' => '← Précédent',
                    'next_text' => 'Suivant →',
                    'add_args'  => array_filter( [
                        'difficulte' => $filtre_difficulte,
                        'categorie'  => $filtre_categorie,
                        'tri'        => $filtre_tri === 'ASC' ? 'asc' : '',
                        'recherche'  => $filtre_recherche,
                    ] ),
                ] );
                ?>
            </nav>

        <?php else : ?>

            <div class="ls-no-results">
                <p>Aucun cours trouvé pour ces critères.</p>
                <a href="<?php echo esc_url( get_post_type_archive_link( 'course' ) ); ?>" class="ls-btn">
                    Voir tous les cours
                </a>
            </div>

        <?php endif; ?>

        <?php wp_reset_postdata(); ?>

    </div><!-- /.ls-archive__container -->

</main>

<?php get_footer(); ?>
