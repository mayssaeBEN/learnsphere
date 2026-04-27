<?php
/**
 * Template : page d'archive des quiz.
 * Gère la recherche, les filtres difficulté/catégorie/tri et la pagination.
 */
get_header();

$filtre_difficulte = isset( $_GET['difficulte'] ) ? sanitize_text_field( wp_unslash( $_GET['difficulte'] ) ) : '';
$filtre_categorie  = isset( $_GET['categorie'] )  ? sanitize_text_field( wp_unslash( $_GET['categorie'] ) )  : '';
$filtre_tri        = isset( $_GET['tri'] ) && $_GET['tri'] === 'asc' ? 'ASC' : 'DESC';
$filtre_recherche  = isset( $_GET['recherche'] )  ? sanitize_text_field( wp_unslash( $_GET['recherche'] ) )  : '';
$paged             = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;

$args = [
    'post_type'      => 'quiz',
    'posts_per_page' => 9,
    'paged'          => $paged,
    'orderby'        => 'date',
    'order'          => $filtre_tri,
];

$meta_query = [];
if ( $filtre_difficulte ) {
    $meta_query[] = [
        'key'     => 'quiz_difficulte',
        'value'   => $filtre_difficulte,
        'compare' => '=',
    ];
}
if ( $filtre_categorie ) {
    $meta_query[] = [
        'key'     => 'quiz_categorie',
        'value'   => $filtre_categorie,
        'compare' => '=',
    ];
}
if ( ! empty( $meta_query ) ) {
    $args['meta_query'] = $meta_query;
}

if ( $filtre_recherche ) {
    $args['s'] = $filtre_recherche;
}

$quiz_query = new WP_Query( $args );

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

    <div class="ls-archive__hero">
        <div class="ls-archive__hero-inner">
            <h1 class="ls-archive__title">Tous les quiz</h1>
            <p class="ls-archive__desc">Testez vos connaissances et obtenez votre score en temps réel.</p>
        </div>
    </div>

    <div class="ls-archive__container">

        <form class="ls-filters" method="get" action="">
            <div class="ls-filters__row">

                <div class="ls-filters__field ls-filters__field--search">
                    <label for="ls-recherche" class="screen-reader-text">Rechercher</label>
                    <input
                        type="search"
                        id="ls-recherche"
                        name="recherche"
                        value="<?php echo esc_attr( $filtre_recherche ); ?>"
                        placeholder="Rechercher un quiz…"
                    >
                </div>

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

                <div class="ls-filters__field">
                    <label for="ls-tri" class="screen-reader-text">Trier par</label>
                    <select id="ls-tri" name="tri">
                        <option value="desc" <?php selected( $filtre_tri, 'DESC' ); ?>>Plus récents</option>
                        <option value="asc"  <?php selected( $filtre_tri, 'ASC' ); ?>>Plus anciens</option>
                    </select>
                </div>

                <button type="submit" class="ls-filters__btn">Filtrer</button>

                <?php if ( $filtre_difficulte || $filtre_categorie || $filtre_recherche || $filtre_tri === 'ASC' ) : ?>
                    <a href="<?php echo esc_url( get_post_type_archive_link( 'quiz' ) ); ?>" class="ls-filters__reset">
                        Réinitialiser
                    </a>
                <?php endif; ?>

            </div>
        </form>

        <?php if ( $quiz_query->have_posts() ) : ?>

            <p class="ls-archive__count">
                <?php
                $total = $quiz_query->found_posts;
                printf( '%d quiz trouvé%s', $total, $total > 1 ? 's' : '' );
                ?>
            </p>

            <div class="ls-cards">
                <?php while ( $quiz_query->have_posts() ) : $quiz_query->the_post(); ?>
                    <?php
                    $diff  = get_post_meta( get_the_ID(), 'quiz_difficulte', true );
                    $cat   = get_post_meta( get_the_ID(), 'quiz_categorie', true );
                    $thumb = get_the_post_thumbnail_url( get_the_ID(), 'medium_large' );
                    ?>
                    <a href="<?php the_permalink(); ?>" class="ls-card">

                        <?php if ( $thumb ) : ?>
                            <img class="ls-card__img"
                                 src="<?php echo esc_url( $thumb ); ?>"
                                 alt="<?php the_title_attribute(); ?>"
                                 loading="lazy">
                        <?php else : ?>
                            <div class="ls-card__img--placeholder">🧩</div>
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

            <nav class="ls-pagination" aria-label="Pagination des quiz">
                <?php
                echo paginate_links( [
                    'total'     => $quiz_query->max_num_pages,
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
                <p>Aucun quiz trouvé pour ces critères.</p>
                <a href="<?php echo esc_url( get_post_type_archive_link( 'quiz' ) ); ?>" class="ls-btn">
                    Voir tous les quiz
                </a>
            </div>

        <?php endif; ?>

        <?php wp_reset_postdata(); ?>

    </div>

</main>

<?php get_footer(); ?>
