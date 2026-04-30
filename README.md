# LearnSphere — Plateforme e-learning WordPress

> Projet Epitech — Développement d'une plateforme e-learning avec WordPress
> Auteurs : Maysa & Teddy | Promotion 2027

---

## Description du projet

LearnSphere est une plateforme e-learning développée avec WordPress, permettant à un organisme de formation de proposer ses contenus pédagogiques en ligne. La plateforme intègre :

- Une gestion de **cours** structurés (difficulté, catégorie, commentaires)
- Un système de **quiz interactifs** développé sous forme de plugin personnalisé
- Une **newsletter** avec envoi automatique à la publication
- Une **page de contact** avec carte interactive
- Un backoffice simple pour un client non-technique

---

## Stack technique

| Composant | Version |
|---|---|
| WordPress | 6.7+ |
| PHP | 8.5 |
| MySQL | 9.6 (Homebrew) |
| Thème parent | Online Courses FSE (ThemeGrill) |
| Thème enfant | LearnSphere (custom) |
| Plugin maison | learnsphere-quiz |

---

## Prérequis

- **PHP >= 8.0** installé (`php -v`)
- **MySQL >= 5.7** installé et démarré
- **Git** installé
- Pas besoin de XAMPP, MAMP ou Apache

---

## Installation locale — étapes détaillées

### 1. Cloner le dépôt

```bash
git clone https://github.com/EpitechWebAcademiePromo2027/W-CMS-200-PAR-2-1-learnsphere-2.git
cd W-CMS-200-PAR-2-1-learnsphere-2
```

### 2. Créer et importer la base de données

```bash
# Créer la base (adapter user/password si besoin)
mysql -u root -e "CREATE DATABASE IF NOT EXISTS WoRdPressmyt CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Importer la structure et les données
mysql -u root WoRdPressmyt < database/learnsphere.sql
```

> Si votre utilisateur MySQL n'est pas `root`, remplacez par votre utilisateur.
> Si un mot de passe est requis, ajoutez `-p` après le nom d'utilisateur.

### 3. Configurer WordPress

Copier le fichier d'exemple :

```bash
cp wordpress/wp-config-sample.php wordpress/wp-config.php
```

Ouvrir `wordpress/wp-config.php` et renseigner vos informations :

```php
define( 'DB_NAME',     'WoRdPressmyt' );   // nom de la base
define( 'DB_USER',     'root' );           // votre utilisateur MySQL
define( 'DB_PASSWORD', '' );               // votre mot de passe MySQL
define( 'DB_HOST',     'localhost' );
```

Remplacer également les clés de sécurité (lignes AUTH_KEY, etc.) en générant de nouvelles sur :
`https://api.wordpress.org/secret-key/1.1/salt/`

### 4. Corriger l'URL du site

Si votre site était sur un port différent, mettre à jour l'URL dans MySQL :

```bash
mysql -u root WoRdPressmyt -e "
UPDATE wp_options SET option_value='http://localhost:8000' WHERE option_name='siteurl';
UPDATE wp_options SET option_value='http://localhost:8000' WHERE option_name='home';
"
```

### 5. Lancer le serveur

```bash
cd wordpress
php -S localhost:8000
```

Ouvrir **http://localhost:8000** dans le navigateur.

### 6. Installer les plugins (premier lancement)

Se connecter sur **http://localhost:8000/wp-admin** puis installer dans cet ordre :

| Plugin | Source | Rôle |
|---|---|---|
| **Meta Box** | Extensions → Ajouter → "Meta Box" | Champs custom cours/quiz |
| **LearnSphere Quiz** | Déjà présent → Activer | Plugin maison |
| **Yoast SEO** | Extensions → Ajouter | SEO + sitemap |
| **WP Super Cache** | Extensions → Ajouter | Cache HTML |
| **Smush** | Extensions → Ajouter | Optimisation images |
| **WPS Hide Login** | Extensions → Ajouter | Sécurité URL connexion |
| **WP Mail SMTP** | Extensions → Ajouter | Envoi d'emails |

> **Important :** activer **Meta Box avant** LearnSphere Quiz.

### 7. Activer le thème enfant

Apparence → Thèmes → **LearnSphere** → Activer

### 8. Vérifier les permaliens

Réglages → Permaliens → sélectionner **"Nom de l'article"** → Enregistrer les modifications

---

## Identifiants admin de test

| Rôle | URL | Identifiant | Mot de passe |
|---|---|---|---|
| Administrateur | http://localhost:8000/wp-admin | `myt` | Voir export BDD |

> L'URL de connexion a été changée via WPS Hide Login pour des raisons de sécurité.
> Utiliser `/wp-admin` reste accessible pour l'import initial.

---

## Structure des dossiers

```
W-CMS-200-PAR-2-1-learnsphere-2/
│
├── wordpress/
│   └── wp-content/
│       ├── plugins/
│       │   └── learnsphere-quiz/          ← plugin maison (versionné)
│       │       ├── learnsphere-quiz.php   ← point d'entrée
│       │       ├── includes/
│       │       │   ├── cpt.php            ← CPT course + quiz
│       │       │   ├── acf.php            ← champs Meta Box + sync image
│       │       │   ├── quiz-metabox.php   ← interface questions native WP
│       │       │   ├── shortcodes.php     ← [quiz] [newsletter_form]
│       │       │   ├── contact.php        ← [contact_form] + honeypot
│       │       │   ├── fse-shortcodes.php ← shortcodes pour templates FSE
│       │       │   ├── newsletter.php     ← table BDD + email publication
│       │       │   ├── admin-newsletter.php
│       │       │   ├── dashboard.php      ← widget admin stats
│       │       │   └── enqueue.php
│       │       ├── admin/
│       │       │   └── newsletter-page.php ← page admin inscrits + CSV
│       │       └── assets/
│       │           ├── js/quiz.js         ← logique quiz vanilla JS
│       │           └── css/quiz.css
│       │
│       └── themes/
│           └── learnsphere/               ← thème enfant (versionné)
│               ├── style.css              ← déclaration + CSS complet
│               ├── functions.php          ← hooks, filtres, enqueue
│               ├── parts/
│               │   ├── header.html        ← logo + menu + FB/IG
│               │   └── footer.html        ← newsletter + copyright
│               ├── templates/
│               │   ├── front-page.html    ← page d'accueil
│               │   ├── archive-course.html
│               │   ├── archive-quiz.html
│               │   ├── single-course.html
│               │   └── single-quiz.html
│               ├── includes/
│               │   ├── seo.php            ← Open Graph, JSON-LD
│               │   └── performance.php    ← optimisations
│               └── assets/
│                   └── js/contact-map.js  ← Leaflet OpenStreetMap
│
├── database/
│   ├── learnsphere.sql    ← export complet (structure + données)
│   └── seed.sql           ← données de test (5 cours + 3 quiz)
│
├── wordpress/wp-config-sample.php  ← modèle de configuration
├── README.md
└── .gitignore
```

---

## Comment ajouter un cours (guide client)

1. **WP Admin → Cours → Ajouter**
2. Saisir le **titre** du cours
3. Dans l'éditeur, rédiger le **contenu** du cours
4. Panneau droit → **"Image mise en avant"** → uploader une image
5. Bloc **"Détails du cours"** (en bas) :
   - Choisir la **difficulté** (Facile / Moyen / Difficile)
   - Choisir la **catégorie** (Informatique / Langue / Marketing / Design / Entreprise)
6. Cliquer **"Publier"**

→ Un email est automatiquement envoyé à tous les inscrits newsletter.

---

## Comment ajouter un quiz (guide client)

1. **WP Admin → Quiz → Ajouter**
2. Saisir le **titre** du quiz
3. Bloc **"Détails du quiz"** :
   - Choisir la **difficulté** et la **catégorie**
4. Bloc **"Questions du quiz"** :
   - Cliquer **"+ Ajouter une question"**
   - Saisir le texte de la question
   - Cliquer **"+ Ajouter une réponse"** (2 à 5 réponses)
   - Cocher **"✓ Bonne réponse"** sur la réponse correcte
   - Répéter pour chaque question
5. Panneau droit → **"Image mise en avant"** → uploader une image
6. Cliquer **"Publier"**

---

## Fonctionnalités implémentées

### Pages
| Page | URL | Description |
|---|---|---|
| Accueil | `/` | Hero + 4 derniers cours + 4 derniers quiz |
| Liste cours | `/cours/` | Filtres difficulté/catégorie/tri + pagination |
| Détail cours | `/cours/[slug]/` | Image, badges, contenu, commentaires |
| Liste quiz | `/quiz/` | Filtres + pagination |
| Détail quiz | `/quiz/[slug]/` | Image, badges, quiz interactif |
| Contact | `/contact/` | Formulaire + carte Leaflet/OpenStreetMap |

### Shortcodes disponibles
| Shortcode | Description |
|---|---|
| `[quiz id="X"]` | Affiche le quiz avec correction et score |
| `[newsletter_form]` | Formulaire d'inscription newsletter |
| `[contact_form]` | Formulaire de contact |

---

## Sécurité

| Mesure | Implémentation |
|---|---|
| URL `/wp-admin` masquée | Plugin **WPS Hide Login** |
| Anti-spam formulaires | Honeypot sur contact + newsletter |
| Validation données | `sanitize_text_field`, `sanitize_email`, `wp_verify_nonce` sur tous les formulaires |
| XML-RPC désactivé | `functions.php` → `add_filter('xmlrpc_enabled', '__return_false')` |
| Header generator masqué | `seo.php` → `remove_action('wp_head', 'wp_generator')` |
| Pingback supprimé | Header X-Pingback supprimé |
| Plugin sécurité | **Wordfence** recommandé en production (incompatible serveur PHP built-in) |

---

## SEO

| Mesure | Implémentation |
|---|---|
| Plugin SEO | **Yoast SEO** installé et configuré |
| Balises Open Graph | `seo.php` → og:title, og:description, og:image |
| Données structurées | JSON-LD schema.org `Course` et `Quiz` |
| Meta description | Générée automatiquement depuis l'extrait |
| Sitemap XML | Yoast SEO → généré automatiquement |

---

## Performance

| Mesure | Implémentation |
|---|---|
| Cache HTML | **WP Super Cache** |
| Optimisation images | **Smush** |
| Lazy loading | Natif WordPress 5.5+ |
| Emojis désactivés | `performance.php` (-20KB/page) |
| CSS/JS conditionnels | Chargés uniquement sur les pages qui en ont besoin |

---

## Export base de données

Le fichier `database/learnsphere.sql` contient l'export complet.

Pour ré-exporter après modifications :

```bash
mysqldump -u root WoRdPressmyt > database/learnsphere.sql
```

Pour importer sur une nouvelle machine :

```bash
mysql -u root WoRdPressmyt < database/learnsphere.sql
```

Pour importer les données de test (cours et quiz d'exemple) :

```bash
mysql -u root WoRdPressmyt < database/seed.sql
```
