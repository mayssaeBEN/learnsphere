# Ce que j'ai fait — Projet LearnSphere
> Maysa — Epitech 2026
> Binôme : Teddy
> Deadline : dimanche 3 mai 2026

---

## 1. Mise en place de l'environnement

- Installé WordPress en local avec PHP built-in server (`php -S localhost:8000`)
- Créé la base de données MySQL `WoRdPressmyt`
- Configuré `wp-config.php` avec les identifiants locaux (DB_USER: maysa)
- Créé `.gitignore` pour exclure `wp-config.php`, core WordPress, uploads, plugins/thèmes tiers
- Créé `wp-config-sample.php` commité pour que Teddy puisse configurer sa propre instance
- Corrigé les permaliens WordPress (structure `/%postname%/`) pour que les URLs propres fonctionnent

---

## 2. Plugin maison `learnsphere-quiz`

Créé from scratch dans `wp-content/plugins/learnsphere-quiz/` — sans utiliser de plugin existant.

### Fichier principal
- `learnsphere-quiz.php` : header WordPress, constantes (`LEARNSPHERE_VERSION`, `LEARNSPHERE_PLUGIN_DIR`, etc.), activation (création table BDD), désactivation (flush rewrite rules), inclusion de tous les sous-fichiers

### CPT — `includes/cpt.php`
- CPT `course` : slug `/cours/`, public, has_archive, supports title/editor/thumbnail/comments, icône `dashicons-book`
- CPT `quiz` : slug `/quiz/`, public, has_archive, supports title/editor/thumbnail, icône `dashicons-forms`

### Champs custom — `includes/acf.php`
- Champs Meta Box (plugin gratuit) pour les **cours** : image, difficulté (facile/moyen/difficile), catégorie (Informatique/Langue/Marketing/Design/Entreprise) avec descriptions françaises
- Champs Meta Box pour les **quiz** : image, difficulté, catégorie (mêmes options)
- Labels en français avec descriptions d'aide pour guider le client non-technique

### Metabox native quiz — `includes/quiz-metabox.php`
- Créé une metabox 100% native WordPress (zéro plugin externe) pour remplacer Meta Box Group (payant)
- Interface JavaScript vanilla : bouton "+ Ajouter une question", bouton "+ Ajouter une réponse" (max 5), case à cocher "✓ Bonne réponse", bouton Supprimer sur chaque ligne
- Une seule bonne réponse par question (les autres cases se déchochent automatiquement)
- Sauvegarde en JSON dans le meta `_ls_quiz_questions`
- Sanitization complète à la sauvegarde (sanitize_text_field, sanitize_textarea_field)

### Shortcodes — `includes/shortcodes.php`
- `[quiz id="X"]` : affiche toutes les questions du quiz, radios pour les réponses, bouton valider, nonce WordPress
- `[newsletter_form]` : formulaire email avec nonce + honeypot anti-spam
- `[contact_form]` : formulaire Nom/Email/Message avec nonce + honeypot

### Contact — `includes/contact.php`
- Handler POST du formulaire contact dans le plugin (logique séparée de l'affichage)
- Honeypot anti-spam : champ caché `ls_hp_contact`, bot détecté → redirection silencieuse
- `wp_mail()` vers `admin_email` avec Reply-To de l'expéditeur
- Sanitization : `sanitize_text_field`, `sanitize_email`, `sanitize_textarea_field`

### Newsletter — `includes/newsletter.php`
- Table `wp_learnsphere_newsletter` créée via `dbDelta()` au `register_activation_hook`
- Handler POST sécurisé (nonce + sanitize_email) avec vérification doublon
- Hook `publish_course` et `publish_quiz` : email automatique à tous les inscrits quand un cours ou quiz est publié
- Marqueur `_learnsphere_notif_sent` pour éviter les envois multiples

### Page admin newsletter — `admin/newsletter-page.php`
- Tableau des inscrits avec email et date d'inscription
- Compteur total en haut
- Bouton **"Exporter CSV"** (avec BOM UTF-8 pour Excel)
- Bouton **"Supprimer"** par ligne avec confirmation + nonce
- Menu principal admin (pas caché dans Réglages)

### Dashboard widget — `includes/dashboard.php`
- Widget sur la page d'accueil de l'admin WP
- Affiche : nombre de cours publiés, nombre de quiz publiés, nombre d'inscrits newsletter
- Lien direct vers la page Newsletter

### Assets quiz
- `assets/js/quiz.js` : logique vanilla JS — évalue chaque réponse via `data-correcte`, surligne en vert (bonne) et rouge (mauvaise), calcule le score, affiche la mention (Parfait / Très bien / Bien / Passable / À retravailler), désactive les radios après submit
- `assets/css/quiz.css` : styles quiz (feedback, score, bouton) + styles formulaire newsletter

### Enqueue — `includes/enqueue.php`
- Charge CSS/JS uniquement sur les pages qui contiennent le shortcode `[quiz]` ou sur le single quiz (chargement conditionnel, pas sur toutes les pages)

---

## 3. Thème enfant `learnsphere`

Créé comme thème enfant du thème parent `online-courses-fse` (ThemeGrill, FSE).

### style.css
- Déclaration thème enfant (`Template: online-courses-fse`)
- Variables CSS : `--ls-primary`, `--ls-accent`, `--ls-dark`, `--ls-radius`, etc.
- Styles complets : header, hero (gradient dark→bleu), cards cours/quiz (grid, hover shadow), badges difficulté (vert/jaune/rouge), archive (filtres, pagination), single cours, page contact (formulaire, carte), footer dark, honeypot caché, responsive mobile

### functions.php
- Enqueue CSS parent + CSS enfant
- Commentaires ouverts sur le CPT `course` sans connexion requise
- `pre_get_posts` : filtre les archives cours et quiz selon difficulté, catégorie, tri, recherche (paramètres GET)
- Enqueue Leaflet.js + CSS uniquement sur la page Contact
- Inclusion des modules SEO et performance

### Header — `parts/header.html`
- Logo (`wp:site-logo`)
- Menu de navigation : Accueil / Cours / Quiz / Contact
- Icônes sociales Facebook + Instagram (style logos-only)
- Menu hamburger mobile automatique

### Footer — `parts/footer.html`
- Colonne gauche : logo + description + icônes Facebook/Instagram
- Colonne droite : titre "Restez informé" + shortcode `[newsletter_form]`
- Barre de copyright "© 2026 LearnSphere — Projet Epitech"

### Page d'accueil — `templates/front-page.html`
- Section Hero : fond dégradé, H1 "Apprenez à votre rythme avec LearnSphere", texte d'accroche, 2 boutons (Voir les cours + Explorer les quiz)
- Section "Nos derniers cours" : `wp:query` postType=course, 4 résultats, grille 4 colonnes, cards image+titre+date, bouton "Voir tous les cours →"
- Section "Nos derniers quiz" : même logique, fond alterné, bouton "Voir tous les quiz →"

### Archive cours — `archive-course.php`
- Barre de filtres : recherche, difficulté, catégorie, tri (récents/anciens), bouton Filtrer, lien Réinitialiser
- Grille de cards avec image, badges, titre, date
- Pagination qui conserve les filtres actifs
- Message "Aucun cours trouvé" avec lien de réinitialisation

### Détail cours — `single-course.php`
- Image hero full-width (420px)
- Badges difficulté + catégorie
- Titre, date de publication
- Contenu du cours
- Retour vers l'archive
- Section commentaires WordPress (`comments_template()`) sans compte requis

### Archive quiz — `archive-quiz.php`
- Même structure qu'archive-course.php
- Filtres difficulté/catégorie/tri/recherche
- Pagination qui conserve les filtres

### Détail quiz — `single-quiz.php`
- Image, badges, titre, date
- `do_shortcode('[quiz id="X"]')` pour afficher le quiz complet

### Page Contact — `page-contact.php`
- Template WordPress assignable depuis l'admin
- Shortcode `[contact_form]` intégré
- Carte interactive Leaflet.js + OpenStreetMap (gratuit, sans clé API)
- Marqueur avec popup sur Levallois-Perret
- Infos pratiques : adresse, email, horaires

### SEO — `includes/seo.php`
- Balises Open Graph (og:title, og:description, og:image, og:type) sur toutes les pages
- Twitter Card (summary_large_image)
- JSON-LD schema.org : `Course` pour les cours, `Quiz` pour les quiz (reconnu par Google)
- Meta description automatique
- Nettoyage du `<head>` WordPress : suppression generator, pingback, rsd, wlwmanifest
- Désactivation automatique si Yoast SEO est actif (pas de doublon)

### Performance — `includes/performance.php`
- Désactivation des emojis WordPress (~20 KB économisés par page)
- Désactivation XML-RPC (sécurité + performance)
- Suppression des query strings sur CSS/JS (meilleur cache CDN)
- Preconnect pour OpenStreetMap et unpkg (page contact)
- Lazy loading natif activé
- Headers HTTP cache 1h pour les pages front
- Tailles d'images personnalisées : `learnsphere-card` (480×270) et `learnsphere-cover` (1200×500)
- Déqueue du CSS Gutenberg inutile sur les pages sans blocs

### Carte Leaflet — `assets/js/contact-map.js`
- Initialisation Leaflet sur `#ls-contact-map`
- Marqueur sur Levallois-Perret avec popup "LearnSphere"
- Zoom molette désactivé (meilleure UX)

---

## 4. Plugins WordPress installés

| Plugin | Rôle |
|---|---|
| **Meta Box** | Champs custom image/difficulté/catégorie (gratuit) |
| **Yoast SEO** | SEO + sitemap XML automatique |
| **WP Super Cache** | Cache HTML des pages |
| **Smush** | Compression et optimisation des images uploadées |
| **WPS Hide Login** | Change l'URL de connexion `/wp-admin` |
| **WP Mail SMTP** | Envoi d'emails fonctionnel en local |
| Wordfence | ❌ Incompatible avec `php -S` (timeout DNS) — noté "production only" dans README |

---

## 5. Sécurité

- Nonces WordPress sur tous les formulaires (contact, newsletter, quiz)
- Sanitization systématique : `sanitize_text_field`, `sanitize_email`, `sanitize_textarea_field`, `esc_html`, `esc_attr`, `esc_url`
- Honeypot anti-spam sur le formulaire contact ET le formulaire newsletter
- XML-RPC désactivé
- Header `X-Pingback` supprimé
- Generator WordPress masqué (pas de révélation de version)
- URL `/wp-admin` changée via WPS Hide Login

---

## 6. Données de test

- `database/seed.sql` : 5 cours + 3 quiz réalistes avec difficulté et catégorie variées
  - Cours : Introduction à PHP, Design UI/UX avec Figma, Marketing Digital, Anglais des affaires, Gestion de projet Agile
  - Quiz : Quiz PHP débutant, Quiz Marketing Digital, Quiz Anglais Business

---

## 7. Livrables

- `README.md` : description, stack technique, prérequis, installation locale, import BDD, utilisation, shortcodes, note Wordfence
- `database/learnsphere.sql` : export MySQL complet
- `database/seed.sql` : données de test
- `wordpress/wp-config-sample.php` : fichier exemple pour configurer l'instance locale
- `.gitignore` : wp-config.php, core WP, uploads (sauf test-images), plugins/thèmes tiers, fichiers OS

---

## 8. Git

- 10+ branches feature mergées sur `dev`
- Commits atomiques avec messages en français
- Branche `dev` : version de travail intégrée
- Branche `main` : version finale à livrer (merge final à faire)

---

## 9. Bugs résolus en cours de projet

| Bug | Cause | Fix |
|---|---|---|
| Fatal error `Cannot redeclare learnsphere_newsletter_admin_page()` | Double include `admin-newsletter.php` + `admin/newsletter-page.php` | Supprimé le double include |
| Fatal error `Cannot redeclare learnsphere_handle_contact_form()` | Fonction en doublon dans le thème ET le plugin | Supprimé la version du thème |
| Wordfence crash `dns_get_record('localhost:8000')` | Wordfence incompatible avec PHP built-in server | Supprimé du dossier plugins + retiré de la BDD |
| Champs quiz absents dans l'admin | `type: 'group'` + `clone: true` = Meta Box Group (premium) | Remplacé par metabox native WP avec repeater JS |
| Menu /cours et /quiz ne fonctionnaient pas | Permaliens vides dans la BDD | Mis `/%postname%/` + flush des rewrite rules |
| Page "Cours" conflictait avec l'archive CPT | Page avec slug `cours` = même URL que l'archive | Renommé la page en `page-cours` |

---

## 10. Ce qu'il reste à faire

- [ ] Tester toutes les pages (checklist 12 points)
- [ ] Merger `dev` → `main` (livraison finale)
- [ ] Ré-exporter la BDD après les tests
- [ ] (Bonus optionnel) Minuteur sur les quiz
