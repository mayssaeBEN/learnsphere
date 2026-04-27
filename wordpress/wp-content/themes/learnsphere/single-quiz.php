<?php
/**
 * Template : page d'un quiz individuel.
 * Affiche image, titre, difficulté, catégorie, date + shortcode [quiz id="X"].
 */
get_header();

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

<main class="ls-single-course">
<?php while ( have_posts() ) : the_post(); ?>

    <?php
    $diff  = get_post_meta( get_the_ID(), 'quiz_difficulte', true );
    $cat   = get_post_meta( get_the_ID(), 'quiz_categorie', true );
    $thumb = get_the_post_thumbnail_url( get_the_ID(), 'full' );
    ?>

    <article class="ls-course" id="quiz-<?php the_ID(); ?>">

        <?php if ( $thumb ) : ?>
            <div class="ls-course__cover">
                <img src="<?php echo esc_url( $thumb ); ?>"
                     alt="<?php the_title_attribute(); ?>"
                     class="ls-course__img">
            </div>
        <?php endif; ?>

        <div class="ls-course__inner">

            <header class="ls-course__header">

                <div class="ls-course__badges">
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

                <h1 class="ls-course__title"><?php the_title(); ?></h1>

                <div class="ls-course__meta">
                    <span class="ls-course__date">
                        Publié le <?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?>
                    </span>
                </div>

            </header>

            <!-- Description éventuelle du quiz (contenu de l'éditeur) -->
            <?php if ( get_the_content() ) : ?>
                <div class="ls-course__content entry-content">
                    <?php the_content(); ?>
                </div>
            <?php endif; ?>

            <!-- Quiz interactif via shortcode -->
            <div class="ls-quiz-wrapper">
                <?php echo do_shortcode( '[quiz id="' . get_the_ID() . '"]' ); ?>
            </div>

            <div class="ls-course__back">
                <a href="<?php echo esc_url( get_post_type_archive_link( 'quiz' ) ); ?>" class="ls-btn ls-btn--outline">
                    ← Retour aux quiz
                </a>
            </div>

        </div>

    </article>

<?php endwhile; ?>
</main>

<?php get_footer(); ?>
