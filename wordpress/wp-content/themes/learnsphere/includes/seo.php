<?php
/**
 * SEO : balises Open Graph, Twitter Card, JSON-LD (schema.org),
 * et nettoyage des métadonnées WordPress superflues.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ── Nettoyage du <head> WordPress ────────────────────────────────────────

// Supprime la balise <meta name="generator"> qui révèle la version WP
remove_action( 'wp_head', 'wp_generator' );

// Supprime les liens inutiles dans le <head>
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head' );

// Supprime l'en-tête HTTP X-Pingback (vecteur de DDoS)
add_filter( 'wp_headers', function( $headers ) {
    unset( $headers['X-Pingback'] );
    return $headers;
} );

// ── Balises Open Graph + Twitter Card ────────────────────────────────────
add_action( 'wp_head', 'learnsphere_og_tags', 5 );

function learnsphere_og_tags() {
    // Ne pas doubler les balises si Yoast SEO est actif
    if ( defined( 'WPSEO_VERSION' ) ) {
        return;
    }

    global $post;

    // Valeurs par défaut (page générique)
    $og_title       = get_bloginfo( 'name' );
    $og_description = get_bloginfo( 'description' );
    $og_url         = home_url( add_query_arg( [] ) );
    $og_image       = '';
    $og_type        = 'website';

    if ( is_singular( [ 'course', 'quiz', 'post', 'page' ] ) && isset( $post ) ) {
        $og_title = get_the_title( $post->ID ) . ' – ' . get_bloginfo( 'name' );
        $og_type  = 'article';
        $og_url   = get_permalink( $post->ID );

        // Description : extrait ou meta description personnalisée
        $og_description = wp_strip_all_tags( get_the_excerpt( $post->ID ) );
        if ( ! $og_description ) {
            $og_description = wp_trim_words( wp_strip_all_tags( $post->post_content ), 30 );
        }

        // Image : image mise en avant ou image ACF/Meta Box
        if ( has_post_thumbnail( $post->ID ) ) {
            $og_image = get_the_post_thumbnail_url( $post->ID, 'large' );
        } elseif ( get_post_meta( $post->ID, 'course_image', true ) ) {
            $img_data = get_post_meta( $post->ID, 'course_image', true );
            $og_image = is_array( $img_data ) ? ( $img_data['url'] ?? '' ) : $img_data;
        } elseif ( get_post_meta( $post->ID, 'quiz_image', true ) ) {
            $img_data = get_post_meta( $post->ID, 'quiz_image', true );
            $og_image = is_array( $img_data ) ? ( $img_data['url'] ?? '' ) : $img_data;
        }
    } elseif ( is_post_type_archive( 'course' ) ) {
        $og_title       = 'Tous les cours – ' . get_bloginfo( 'name' );
        $og_description = 'Explorez notre catalogue de cours e-learning.';
    } elseif ( is_post_type_archive( 'quiz' ) ) {
        $og_title       = 'Tous les quiz – ' . get_bloginfo( 'name' );
        $og_description = 'Testez vos connaissances avec nos quiz interactifs.';
    }

    $og_title       = esc_attr( $og_title );
    $og_description = esc_attr( wp_trim_words( $og_description, 30 ) );
    $og_url         = esc_url( $og_url );
    $og_image       = esc_url( $og_image );
    $site_name      = esc_attr( get_bloginfo( 'name' ) );
    ?>
    <!-- LearnSphere SEO : Open Graph -->
    <meta property="og:type"        content="<?php echo $og_type; ?>">
    <meta property="og:title"       content="<?php echo $og_title; ?>">
    <meta property="og:description" content="<?php echo $og_description; ?>">
    <meta property="og:url"         content="<?php echo $og_url; ?>">
    <meta property="og:site_name"   content="<?php echo $site_name; ?>">
    <?php if ( $og_image ) : ?>
    <meta property="og:image"       content="<?php echo $og_image; ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <?php endif; ?>
    <!-- Twitter Card -->
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="<?php echo $og_title; ?>">
    <meta name="twitter:description" content="<?php echo $og_description; ?>">
    <?php if ( $og_image ) : ?>
    <meta name="twitter:image"       content="<?php echo $og_image; ?>">
    <?php endif; ?>
    <?php
}

// ── JSON-LD Schema.org ────────────────────────────────────────────────────
add_action( 'wp_head', 'learnsphere_json_ld', 10 );

function learnsphere_json_ld() {
    if ( ! is_singular( [ 'course', 'quiz' ] ) ) {
        return;
    }

    global $post;

    $type        = get_post_type( $post->ID );
    $titre       = get_the_title( $post->ID );
    $url         = get_permalink( $post->ID );
    $date_pub    = get_the_date( 'c', $post->ID );
    $date_modif  = get_the_modified_date( 'c', $post->ID );
    $description = wp_trim_words( wp_strip_all_tags( $post->post_content ), 40 );
    $image       = get_the_post_thumbnail_url( $post->ID, 'large' );
    $diff        = get_post_meta( $post->ID, $type . '_difficulte', true );
    $cat         = get_post_meta( $post->ID, $type . '_categorie', true );

    if ( $type === 'course' ) {
        $schema = [
            '@context'         => 'https://schema.org',
            '@type'            => 'Course',
            'name'             => $titre,
            'description'      => $description,
            'url'              => $url,
            'datePublished'    => $date_pub,
            'dateModified'     => $date_modif,
            'provider'         => [
                '@type' => 'Organization',
                'name'  => get_bloginfo( 'name' ),
                'url'   => home_url(),
            ],
            'educationalLevel' => $diff ?: 'unspecified',
            'about'            => $cat ?: 'general',
        ];
    } else {
        // Quiz → schéma Quiz
        $schema = [
            '@context'      => 'https://schema.org',
            '@type'         => 'Quiz',
            'name'          => $titre,
            'description'   => $description,
            'url'           => $url,
            'datePublished' => $date_pub,
            'dateModified'  => $date_modif,
            'educationalLevel' => $diff ?: 'unspecified',
            'about'         => $cat ?: 'general',
        ];
    }

    if ( $image ) {
        $schema['image'] = $image;
    }

    echo '<script type="application/ld+json">'
        . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES )
        . '</script>' . "\n";
}

// ── Balise meta description de base (si Yoast absent) ───────────────────
add_action( 'wp_head', 'learnsphere_meta_description', 1 );

function learnsphere_meta_description() {
    if ( defined( 'WPSEO_VERSION' ) ) {
        return;
    }

    global $post;
    $desc = '';

    if ( is_singular() && isset( $post ) ) {
        $desc = wp_trim_words( wp_strip_all_tags( get_the_excerpt( $post->ID ) ?: $post->post_content ), 25 );
    } elseif ( is_post_type_archive( 'course' ) ) {
        $desc = 'Explorez tous nos cours e-learning sur LearnSphere.';
    } elseif ( is_post_type_archive( 'quiz' ) ) {
        $desc = 'Testez vos connaissances avec nos quiz interactifs sur LearnSphere.';
    } elseif ( is_home() || is_front_page() ) {
        $desc = get_bloginfo( 'description' );
    }

    if ( $desc ) {
        echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
    }
}
