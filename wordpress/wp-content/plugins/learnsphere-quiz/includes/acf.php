<?php
// Sécurité : empêcher l'accès direct
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// On attend qu'ACF soit prêt avant d'enregistrer les groupes de champs
add_action( 'acf/init', 'learnsphere_register_acf_fields' );

function learnsphere_register_acf_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return; // ACF non installé/activé
    }

    learnsphere_acf_course_fields();
    learnsphere_acf_quiz_fields();
}

// ─── Champs ACF – Cours ───────────────────────────────────────────────────
function learnsphere_acf_course_fields() {
    acf_add_local_field_group( [
        'key'      => 'group_learnsphere_course',
        'title'    => 'Détails du cours',
        'fields'   => [
            // Image de couverture
            [
                'key'           => 'field_course_image',
                'label'         => 'Image du cours',
                'name'          => 'course_image',
                'type'          => 'image',
                'return_format' => 'array',
                'preview_size'  => 'medium',
            ],
            // Niveau de difficulté
            [
                'key'     => 'field_course_difficulte',
                'label'   => 'Difficulté',
                'name'    => 'course_difficulte',
                'type'    => 'select',
                'choices' => [
                    'facile'   => 'Facile',
                    'moyen'    => 'Moyen',
                    'difficile' => 'Difficile',
                ],
                'default_value' => 'facile',
                'allow_null'    => 0,
            ],
            // Catégorie du cours
            [
                'key'     => 'field_course_categorie',
                'label'   => 'Catégorie',
                'name'    => 'course_categorie',
                'type'    => 'select',
                'choices' => [
                    'informatique' => 'Informatique',
                    'langue'       => 'Langue',
                    'marketing'    => 'Marketing',
                    'design'       => 'Design',
                    'entreprise'   => 'Entreprise',
                ],
                'default_value' => 'informatique',
                'allow_null'    => 0,
            ],
        ],
        'location' => [
            [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'course' ] ],
        ],
        'menu_order' => 0,
        'position'   => 'normal',
        'style'      => 'default',
    ] );
}

// ─── Champs ACF – Quiz ────────────────────────────────────────────────────
function learnsphere_acf_quiz_fields() {
    acf_add_local_field_group( [
        'key'    => 'group_learnsphere_quiz',
        'title'  => 'Détails du quiz',
        'fields' => [
            // Image de couverture
            [
                'key'           => 'field_quiz_image',
                'label'         => 'Image du quiz',
                'name'          => 'quiz_image',
                'type'          => 'image',
                'return_format' => 'array',
                'preview_size'  => 'medium',
            ],
            // Difficulté
            [
                'key'     => 'field_quiz_difficulte',
                'label'   => 'Difficulté',
                'name'    => 'quiz_difficulte',
                'type'    => 'select',
                'choices' => [
                    'facile'    => 'Facile',
                    'moyen'     => 'Moyen',
                    'difficile' => 'Difficile',
                ],
                'default_value' => 'facile',
                'allow_null'    => 0,
            ],
            // Catégorie
            [
                'key'     => 'field_quiz_categorie',
                'label'   => 'Catégorie',
                'name'    => 'quiz_categorie',
                'type'    => 'select',
                'choices' => [
                    'informatique' => 'Informatique',
                    'langue'       => 'Langue',
                    'marketing'    => 'Marketing',
                    'design'       => 'Design',
                    'entreprise'   => 'Entreprise',
                ],
                'default_value' => 'informatique',
                'allow_null'    => 0,
            ],
            // Repeater : Questions
            [
                'key'        => 'field_quiz_questions',
                'label'      => 'Questions',
                'name'       => 'quiz_questions',
                'type'       => 'repeater',
                'min'        => 1,
                'layout'     => 'block',
                'button_label' => 'Ajouter une question',
                'sub_fields' => [
                    // Texte de la question
                    [
                        'key'   => 'field_question_texte',
                        'label' => 'Texte de la question',
                        'name'  => 'question_texte',
                        'type'  => 'textarea',
                        'rows'  => 3,
                    ],
                    // Image optionnelle pour la question
                    [
                        'key'           => 'field_question_image',
                        'label'         => 'Image (optionnelle)',
                        'name'          => 'question_image',
                        'type'          => 'image',
                        'return_format' => 'array',
                        'preview_size'  => 'thumbnail',
                        'required'      => 0,
                    ],
                    // Repeater : Réponses possibles
                    [
                        'key'          => 'field_question_reponses',
                        'label'        => 'Réponses possibles',
                        'name'         => 'question_reponses',
                        'type'         => 'repeater',
                        'min'          => 2,
                        'layout'       => 'table',
                        'button_label' => 'Ajouter une réponse',
                        'sub_fields'   => [
                            [
                                'key'   => 'field_reponse_texte',
                                'label' => 'Texte de la réponse',
                                'name'  => 'reponse_texte',
                                'type'  => 'text',
                            ],
                        ],
                    ],
                    // Index (1-based) de la bonne réponse
                    [
                        'key'         => 'field_question_bonne_reponse',
                        'label'       => 'Numéro de la bonne réponse (1, 2, 3…)',
                        'name'        => 'bonne_reponse',
                        'type'        => 'number',
                        'min'         => 1,
                        'instructions' => 'Indiquez le numéro (position) de la bonne réponse dans la liste ci-dessus.',
                    ],
                ],
            ],
        ],
        'location' => [
            [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'quiz' ] ],
        ],
        'menu_order' => 0,
        'position'   => 'normal',
        'style'      => 'default',
    ] );
}
