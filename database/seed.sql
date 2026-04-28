-- ============================================================
-- LearnSphere — Données de test
-- 5 cours + 3 quiz avec meta (difficulté, catégorie)
-- À importer APRÈS learnsphere.sql
-- mysql -u root WoRdPressmyt < database/seed.sql
-- ============================================================

-- ─── COURS ────────────────────────────────────────────────────────────────

-- Cours 1 : Introduction à PHP
INSERT INTO wp_posts (post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_name, post_type, post_modified, post_modified_gmt)
VALUES (1, '2026-04-01 09:00:00', '2026-04-01 09:00:00',
'<h2>Qu\'est-ce que PHP ?</h2><p>PHP (Hypertext Preprocessor) est un langage de script côté serveur, largement utilisé pour le développement web dynamique. Il permet de générer du HTML à la volée, d\'interagir avec des bases de données et de gérer des sessions utilisateurs.</p><h2>Votre premier script</h2><p>Créez un fichier <code>index.php</code> et ajoutez :</p><pre>&lt;?php echo "Bonjour LearnSphere !"; ?&gt;</pre><h2>Les variables</h2><p>En PHP, les variables commencent par <code>$</code>. Elles sont typées dynamiquement.</p><p>Exemple : <code>$nom = "Maysa";</code></p>',
'Introduction à PHP', 'Découvrez les bases du langage PHP, le pilier du développement web côté serveur.',
'publish', 'open', 'closed', 'introduction-php', 'course', '2026-04-01 09:00:00', '2026-04-01 09:00:00');
SET @c1 = LAST_INSERT_ID();
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES (@c1, 'course_difficulte', 'facile');
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES (@c1, 'course_categorie', 'informatique');

-- Cours 2 : Design UI/UX avec Figma
INSERT INTO wp_posts (post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_name, post_type, post_modified, post_modified_gmt)
VALUES (1, '2026-04-05 10:00:00', '2026-04-05 10:00:00',
'<h2>Introduction au Design UI/UX</h2><p>Le design UI (Interface Utilisateur) concerne l\'aspect visuel d\'un produit numérique. Le design UX (Expérience Utilisateur) s\'intéresse à la façon dont l\'utilisateur interagit avec ce produit.</p><h2>Figma : l\'outil incontournable</h2><p>Figma est un outil de design collaboratif basé sur le cloud. Il permet de créer des maquettes, des prototypes interactifs et de travailler en équipe en temps réel.</p><h2>Les principes fondamentaux</h2><ul><li>Hiérarchie visuelle</li><li>Cohérence et répétition</li><li>Contraste et lisibilité</li><li>Espacement et alignement</li></ul>',
'Design UI/UX avec Figma', 'Apprenez à créer des interfaces modernes et intuitives avec Figma.',
'publish', 'open', 'closed', 'design-uiux-figma', 'course', '2026-04-05 10:00:00', '2026-04-05 10:00:00');
SET @c2 = LAST_INSERT_ID();
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES (@c2, 'course_difficulte', 'moyen');
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES (@c2, 'course_categorie', 'design');

-- Cours 3 : Marketing Digital
INSERT INTO wp_posts (post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_name, post_type, post_modified, post_modified_gmt)
VALUES (1, '2026-04-08 14:00:00', '2026-04-08 14:00:00',
'<h2>Qu\'est-ce que le Marketing Digital ?</h2><p>Le marketing digital regroupe l\'ensemble des techniques marketing utilisées sur les canaux numériques : réseaux sociaux, email, SEO, publicité en ligne, etc.</p><h2>Les piliers du Marketing Digital</h2><h3>1. SEO (Search Engine Optimization)</h3><p>Optimiser son site pour apparaître dans les premiers résultats de recherche naturels.</p><h3>2. Social Media Marketing</h3><p>Utiliser les réseaux sociaux (Instagram, LinkedIn, TikTok) pour toucher sa cible.</p><h3>3. Email Marketing</h3><p>Envoyer des campagnes emailings ciblées pour fidéliser ses clients.</p><h2>Mesurer ses performances</h2><p>Les KPIs clés : taux de conversion, ROI, taux d\'ouverture email, trafic organique.</p>',
'Marketing Digital : les fondamentaux', 'Maîtrisez les bases du marketing digital pour booster votre présence en ligne.',
'publish', 'open', 'closed', 'marketing-digital-fondamentaux', 'course', '2026-04-08 14:00:00', '2026-04-08 14:00:00');
SET @c3 = LAST_INSERT_ID();
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES (@c3, 'course_difficulte', 'moyen');
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES (@c3, 'course_categorie', 'marketing');

-- Cours 4 : Anglais des affaires
INSERT INTO wp_posts (post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_name, post_type, post_modified, post_modified_gmt)
VALUES (1, '2026-04-10 11:00:00', '2026-04-10 11:00:00',
'<h2>Business English : pourquoi l\'apprendre ?</h2><p>L\'anglais des affaires est indispensable dans un contexte professionnel international. Il vous permettra de rédiger des emails professionnels, de participer à des réunions et de négocier efficacement.</p><h2>Vocabulaire essentiel</h2><ul><li><strong>Meeting</strong> : réunion</li><li><strong>Agenda</strong> : ordre du jour</li><li><strong>Follow-up</strong> : suivi</li><li><strong>Deadline</strong> : date limite</li><li><strong>Stakeholder</strong> : partie prenante</li></ul><h2>Emails professionnels</h2><p>Structure type : Opening → Body → Closing. Exemple d\'ouverture : "I hope this email finds you well."</p>',
'Anglais des affaires', 'Développez vos compétences en anglais professionnel pour exceller dans un contexte international.',
'publish', 'open', 'closed', 'anglais-affaires', 'course', '2026-04-10 11:00:00', '2026-04-10 11:00:00');
SET @c4 = LAST_INSERT_ID();
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES (@c4, 'course_difficulte', 'facile');
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES (@c4, 'course_categorie', 'langue');

-- Cours 5 : Gestion de projet Agile
INSERT INTO wp_posts (post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_name, post_type, post_modified, post_modified_gmt)
VALUES (1, '2026-04-15 09:30:00', '2026-04-15 09:30:00',
'<h2>Qu\'est-ce que l\'Agilité ?</h2><p>Les méthodes agiles sont des approches itératives de gestion de projet, basées sur la collaboration, l\'adaptation au changement et la livraison continue de valeur.</p><h2>Le framework Scrum</h2><p>Scrum est le framework agile le plus répandu. Il s\'articule autour de :</p><ul><li><strong>Sprints</strong> : cycles de 2 à 4 semaines</li><li><strong>Product Backlog</strong> : liste priorisée des fonctionnalités</li><li><strong>Daily Standup</strong> : réunion quotidienne de 15 min</li><li><strong>Rétrospective</strong> : bilan de fin de sprint</li></ul><h2>Les rôles Scrum</h2><p><strong>Product Owner</strong> : représente le client. <strong>Scrum Master</strong> : facilite l\'équipe. <strong>Équipe de développement</strong> : réalise les fonctionnalités.</p>',
'Gestion de projet Agile / Scrum', 'Découvrez les méthodes agiles et le framework Scrum pour gérer vos projets efficacement.',
'publish', 'open', 'closed', 'gestion-projet-agile-scrum', 'course', '2026-04-15 09:30:00', '2026-04-15 09:30:00');
SET @c5 = LAST_INSERT_ID();
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES (@c5, 'course_difficulte', 'difficile');
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES (@c5, 'course_categorie', 'entreprise');

-- ─── QUIZ ─────────────────────────────────────────────────────────────────
-- Note : les questions/réponses sont gérées via Meta Box dans WP Admin.
-- Ces entrées créent les quiz avec leurs méta de base.
-- Ajoutez les questions depuis WP Admin → Quiz → modifier.

-- Quiz 1 : PHP débutant
INSERT INTO wp_posts (post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_name, post_type, post_modified, post_modified_gmt)
VALUES (1, '2026-04-02 10:00:00', '2026-04-02 10:00:00',
'Testez vos connaissances sur les bases de PHP.',
'Quiz PHP débutant', 'Évaluez vos connaissances sur les bases du langage PHP.',
'publish', 'closed', 'closed', 'quiz-php-debutant', 'quiz', '2026-04-02 10:00:00', '2026-04-02 10:00:00');
SET @q1 = LAST_INSERT_ID();
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES (@q1, 'quiz_difficulte', 'facile');
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES (@q1, 'quiz_categorie', 'informatique');

-- Quiz 2 : Marketing Digital
INSERT INTO wp_posts (post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_name, post_type, post_modified, post_modified_gmt)
VALUES (1, '2026-04-09 15:00:00', '2026-04-09 15:00:00',
'Testez vos connaissances sur le marketing digital.',
'Quiz Marketing Digital', 'Évaluez vos connaissances sur les fondamentaux du marketing digital.',
'publish', 'closed', 'closed', 'quiz-marketing-digital', 'quiz', '2026-04-09 15:00:00', '2026-04-09 15:00:00');
SET @q2 = LAST_INSERT_ID();
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES (@q2, 'quiz_difficulte', 'moyen');
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES (@q2, 'quiz_categorie', 'marketing');

-- Quiz 3 : Anglais Business
INSERT INTO wp_posts (post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_name, post_type, post_modified, post_modified_gmt)
VALUES (1, '2026-04-11 11:00:00', '2026-04-11 11:00:00',
'Testez votre vocabulaire en anglais des affaires.',
'Quiz Anglais Business', 'Évaluez votre niveau en anglais professionnel.',
'publish', 'closed', 'closed', 'quiz-anglais-business', 'quiz', '2026-04-11 11:00:00', '2026-04-11 11:00:00');
SET @q3 = LAST_INSERT_ID();
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES (@q3, 'quiz_difficulte', 'moyen');
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES (@q3, 'quiz_categorie', 'langue');
