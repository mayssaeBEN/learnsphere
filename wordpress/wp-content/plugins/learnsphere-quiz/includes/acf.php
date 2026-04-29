<?php
/**
 * Champs custom via Meta Box (gratuit).
 * Les noms de champs restent identiques pour la compatibilité avec les templates.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_filter( 'rwmb_meta_boxes', 'learnsphere_register_meta_boxes' );

// Auto-sync image Meta Box → image mise en avant WordPress
add_action( 'updated_post_meta', 'learnsphere_sync_image_to_thumbnail', 10, 4 );
add_action( 'added_post_meta',   'learnsphere_sync_image_to_thumbnail', 10, 4 );

function learnsphere_sync_image_to_thumbnail( $meta_id, $post_id, $meta_key, $meta_value ) {
    if ( ! in_array( $meta_key, [ 'course_image', 'quiz_image' ], true ) ) {
        return;
    }
    // Meta Box image_advanced stocke un tableau d'IDs
    $ids = maybe_unserialize( $meta_value );
    if ( is_array( $ids ) ) {
        $img_id = reset( $ids );
    } else {
        $img_id = (int) $ids;
    }
    if ( $img_id ) {
        set_post_thumbnail( $post_id, $img_id );
    }
}

function learnsphere_register_meta_boxes( $meta_boxes ) {
    if ( ! function_exists( 'rwmb_meta' ) ) {
        return $meta_boxes;
    }
    $meta_boxes[] = learnsphere_metabox_course();
    $meta_boxes[] = learnsphere_metabox_quiz();
    return $meta_boxes;
}

// ─── Meta Box – Cours ─────────────────────────────────────────────────────
function learnsphere_metabox_course() {
    return [
        'id'         => 'learnsphere_course_details',
        'title'      => 'Détails du cours',
        'post_types' => [ 'course' ],
        'context'    => 'normal',
        'priority'   => 'high',
        'fields'     => [
            [
                'id'               => 'course_image',
                'name'             => 'Image du cours',
                'desc'             => 'Choisissez une image représentative pour illustrer ce cours.',
                'type'             => 'image_advanced',
                'max_file_uploads' => 1,
                'max_status'       => false,
            ],
            [
                'id'      => 'course_difficulte',
                'name'    => 'Difficulté',
                'desc'    => 'Choisissez le niveau de difficulté pour aider l\'apprenant à se situer.',
                'type'    => 'select',
                'options' => [
                    'facile'    => 'Facile',
                    'moyen'     => 'Moyen',
                    'difficile' => 'Difficile',
                ],
                'std'      => 'facile',
                'required' => true,
            ],
            [
                'id'      => 'course_categorie',
                'name'    => 'Catégorie',
                'desc'    => 'Domaine principal de ce cours.',
                'type'    => 'select',
                'options' => [
                    'informatique' => 'Informatique',
                    'langue'       => 'Langue',
                    'marketing'    => 'Marketing',
                    'design'       => 'Design',
                    'entreprise'   => 'Entreprise',
                ],
                'std'      => 'informatique',
                'required' => true,
            ],
        ],
    ];
}

// ─── Meta Box – Quiz ──────────────────────────────────────────────────────
function learnsphere_metabox_quiz() {
    return [
        'id'         => 'learnsphere_quiz_details',
        'title'      => 'Détails du quiz',
        'post_types' => [ 'quiz' ],
        'context'    => 'normal',
        'priority'   => 'high',
        'fields'     => [
            [
                'id'               => 'quiz_image',
                'name'             => 'Image du quiz',
                'desc'             => 'Image d\'illustration pour ce quiz.',
                'type'             => 'image_advanced',
                'max_file_uploads' => 1,
                'max_status'       => false,
            ],
            [
                'id'      => 'quiz_difficulte',
                'name'    => 'Difficulté',
                'desc'    => 'Niveau de difficulté du quiz.',
                'type'    => 'select',
                'options' => [
                    'facile'    => 'Facile',
                    'moyen'     => 'Moyen',
                    'difficile' => 'Difficile',
                ],
                'std'      => 'facile',
                'required' => true,
            ],
            [
                'id'      => 'quiz_categorie',
                'name'    => 'Catégorie',
                'desc'    => 'Domaine de ce quiz.',
                'type'    => 'select',
                'options' => [
                    'informatique' => 'Informatique',
                    'langue'       => 'Langue',
                    'marketing'    => 'Marketing',
                    'design'       => 'Design',
                    'entreprise'   => 'Entreprise',
                ],
                'std'      => 'informatique',
                'required' => true,
            ],
            // Repeater questions — chaque réponse a son propre champ "Bonne réponse ?"
            [
                'id'         => 'quiz_questions',
                'name'       => 'Questions',
                'desc'       => 'Ajoutez autant de questions que nécessaire. Cochez "Bonne réponse" sur la réponse correcte.',
                'type'       => 'group',
                'clone'      => true,
                'min_clone'  => 1,
                'sort_clone' => true,
                'add_button' => '+ Ajouter une question',
                'fields'     => [
                    [
                        'id'   => 'question_texte',
                        'name' => 'Texte de la question',
                        'desc' => 'Saisissez la question posée à l\'apprenant.',
                        'type' => 'textarea',
                        'rows' => 3,
                    ],
                    [
                        'id'               => 'question_image',
                        'name'             => 'Image (optionnelle)',
                        'desc'             => 'Ajoutez une image si la question nécessite un visuel.',
                        'type'             => 'image_advanced',
                        'max_file_uploads' => 1,
                        'max_status'       => false,
                    ],
                    // Réponses : texte + case "bonne réponse"
                    [
                        'id'         => 'question_reponses',
                        'name'       => 'Réponses possibles',
                        'desc'       => 'Ajoutez entre 2 et 5 réponses. Cochez "Bonne réponse ?" sur la réponse correcte.',
                        'type'       => 'group',
                        'clone'      => true,
                        'min_clone'  => 2,
                        'max_clone'  => 5,
                        'add_button' => '+ Ajouter une réponse',
                        'fields'     => [
                            [
                                'id'   => 'reponse_texte',
                                'name' => 'Texte de la réponse',
                                'type' => 'text',
                            ],
                            [
                                'id'   => 'est_correcte',
                                'name' => 'Bonne réponse ?',
                                'desc' => 'Cochez cette case si c\'est la bonne réponse.',
                                'type' => 'checkbox',
                                'std'  => 0,
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ];
}
