<?php
/**
 * Template : page d'un cours individuel.
 * Affiche image, titre, difficulté, catégorie, date, contenu + commentaires.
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
    $diff  = get_post_meta( get_the_ID(), 'course_difficulte', true );
    $cat   = get_post_meta( get_the_ID(), 'course_categorie', true );
    $thumb = get_the_post_thumbnail_url( get_the_ID(), 'full' );
    ?>

    <article class="ls-course" id="course-<?php the_ID(); ?>">

        <!-- Image d'illustration -->
        <?php if ( $thumb ) : ?>
            <div class="ls-course__cover">
                <img src="<?php echo esc_url( $thumb ); ?>"
                     alt="<?php the_title_attribute(); ?>"
                     class="ls-course__img">
            </div>
        <?php endif; ?>

        <div class="ls-course__inner">

            <!-- En-tête : badges + titre + méta -->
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

            <!-- Contenu du cours -->
            <div class="ls-course__content entry-content">
                <?php the_content(); ?>
            </div>

            <!-- Lien retour -->
            <div class="ls-course__back">
                <a href="<?php echo esc_url( get_post_type_archive_link( 'course' ) ); ?>" class="ls-btn ls-btn--outline">
                    ← Retour aux cours
                </a>
            </div>

        </div><!-- /.ls-course__inner -->

    </article>

    <!-- ── Section commentaires ───────────────────────────── -->
    <?php if ( comments_open() || get_comments_number() ) : ?>
        <div class="ls-course__comments">
            <div class="ls-course__inner">
                <?php comments_template(); ?>
            </div>
        </div>
    <?php endif; ?>

<?php endwhile; ?>
</main>

<?php get_footer(); ?>
