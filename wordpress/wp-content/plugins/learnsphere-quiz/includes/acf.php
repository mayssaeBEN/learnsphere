<?php
/**
 * Enregistrement des champs custom via Meta Box (gratuit).
 * Remplace ACF Pro — les noms de champs (id) restent identiques
 * pour rester compatibles avec les templates et shortcodes.
 *
 * Nécessite le plugin "Meta Box" (MetaBox.io) activé.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_filter( 'rwmb_meta_boxes', 'learnsphere_register_meta_boxes' );

function learnsphere_register_meta_boxes( $meta_boxes ) {
    if ( ! function_exists( 'rwmb_meta' ) ) {
        return $meta_boxes; // Meta Box non installé/activé
    }

    $meta_boxes[] = learnsphere_metabox_course();
    $meta_boxes[] = learnsphere_metabox_quiz();

    return $meta_boxes;
}

// ─── Meta Box – Cours ─────────────────────────────────────────────────────
function learnsphere_metabox_course() {
    return [
        'id'          => 'learnsphere_course_details',
        'title'       => 'Détails du cours',
        'post_types'  => [ 'course' ],
        'context'     => 'normal',
        'priority'    => 'high',
        'fields'      => [

            // Image de couverture
            [
                'id'               => 'course_image',
                'name'             => 'Image du cours',
                'type'             => 'image_advanced',
                'max_file_uploads' => 1,
                'max_status'       => false,
            ],

            // Niveau de difficulté
            [
                'id'      => 'course_difficulte',
                'name'    => 'Difficulté',
                'type'    => 'select',
                'options' => [
                    'facile'    => 'Facile',
                    'moyen'     => 'Moyen',
                    'difficile' => 'Difficile',
                ],
                'std'        => 'facile',
                'required'   => true,
            ],

            // Catégorie
            [
                'id'      => 'course_categorie',
                'name'    => 'Catégorie',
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

            // Image de couverture
            [
                'id'               => 'quiz_image',
                'name'             => 'Image du quiz',
                'type'             => 'image_advanced',
                'max_file_uploads' => 1,
                'max_status'       => false,
            ],

            // Difficulté
            [
                'id'      => 'quiz_difficulte',
                'name'    => 'Difficulté',
                'type'    => 'select',
                'options' => [
                    'facile'    => 'Facile',
                    'moyen'     => 'Moyen',
                    'difficile' => 'Difficile',
                ],
                'std'      => 'facile',
                'required' => true,
            ],

            // Catégorie
            [
                'id'      => 'quiz_categorie',
                'name'    => 'Catégorie',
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

            // Repeater de questions (group clonable = repeater gratuit Meta Box)
            [
                'id'         => 'quiz_questions',
                'name'       => 'Questions',
                'type'       => 'group',
                'clone'      => true,
                'min_clone'  => 1,
                'sort_clone' => true,
                'add_button' => 'Ajouter une question',
                'fields'     => [

                    // Texte de la question
                    [
                        'id'   => 'question_texte',
                        'name' => 'Texte de la question',
                        'type' => 'textarea',
                        'rows' => 3,
                    ],

                    // Image optionnelle de la question
                    [
                        'id'               => 'question_image',
                        'name'             => 'Image (optionnelle)',
                        'type'             => 'image_advanced',
                        'max_file_uploads' => 1,
                        'max_status'       => false,
                    ],

                    // Réponses possibles (group clonable imbriqué)
                    [
                        'id'         => 'question_reponses',
                        'name'       => 'Réponses possibles',
                        'type'       => 'group',
                        'clone'      => true,
                        'min_clone'  => 2,
                        'add_button' => 'Ajouter une réponse',
                        'fields'     => [
                            [
                                'id'   => 'reponse_texte',
                                'name' => 'Texte de la réponse',
                                'type' => 'text',
                            ],
                        ],
                    ],

                    // Numéro de la bonne réponse (1-based)
                    [
                        'id'   => 'bonne_reponse',
                        'name' => 'Numéro de la bonne réponse (1, 2, 3…)',
                        'type' => 'number',
                        'min'  => 1,
                        'desc' => 'Indiquez le numéro (position) de la bonne réponse dans la liste ci-dessus.',
                    ],

                ],
            ],

        ],
    ];
}
