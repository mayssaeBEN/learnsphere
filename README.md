# LearnSphere — Plateforme e-learning WordPress

Projet Epitech — Maysa & Teddy

---

## Prérequis

- PHP >= 8.0
- MySQL >= 5.7
- Git

---

## Installation locale

### 1. Cloner le dépôt

```bash
git clone https://github.com/EpitechWebAcademiePromo2027/W-CMS-200-PAR-2-1-learnsphere-2.git
cd W-CMS-200-PAR-2-1-learnsphere-2
```

### 2. Créer la base de données

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS WoRdPressmyt CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root WoRdPressmyt < database/learnsphere.sql
```

### 3. Configurer WordPress

Copier le fichier d'exemple et l'adapter :

```bash
cp wordpress/wp-config-sample.php wordpress/wp-config.php
```

Modifier `wordpress/wp-config.php` avec vos informations locales :

```php
define( 'DB_NAME',     'WoRdPressmyt' );
define( 'DB_USER',     'root' );        // votre utilisateur MySQL
define( 'DB_PASSWORD', '' );            // votre mot de passe MySQL
define( 'DB_HOST',     'localhost' );
```

> Générer des clés de sécurité uniques sur https://api.wordpress.org/secret-key/1.1/salt/

### 4. Lancer le serveur local

```bash
cd wordpress
php -S localhost:8000
```

Ouvrir : **http://localhost:8000**

---

## Configuration WordPress (WP Admin)

Se connecter sur **http://localhost:8000/wp-admin**

### Plugins à installer (dans cet ordre)

| Plugin | Source | Rôle |
|---|---|---|
| **Meta Box** | Rechercher dans Extensions | Champs custom cours et quiz |
| **LearnSphere Quiz** | Déjà présent — activer | Plugin maison : CPT, shortcodes, newsletter |
| **WP Mail SMTP** | Rechercher dans Extensions | Envoi d'emails en local |
| **Yoast SEO** | Rechercher dans Extensions | SEO + sitemap XML |
| **WP Super Cache** | Rechercher dans Extensions | Cache HTML |
| **Smush** | Rechercher dans Extensions | Optimisation images |
| **WPS Hide Login** | Rechercher dans Extensions | Sécurité : changer URL connexion |

> **Important :** activer Meta Box **avant** LearnSphere Quiz.

### Note sur la sécurité (Wordfence)

**Wordfence n'est pas compatible avec un environnement local** (`php -S localhost`). Il tente de contacter en permanence des serveurs externes (vérification d'IP, threat intelligence, scan de fichiers) ce qui provoque des timeouts fatals sur le serveur built-in PHP.

**En local**, la sécurité est assurée par :
- **WPS Hide Login** — masque l'URL `/wp-admin`
- Le plugin **LearnSphere Quiz** — nonces sur tous les formulaires, sanitization des données, XML-RPC désactivé, header `X-Pingback` supprimé

**En production** (déploiement sur un vrai serveur), installer en plus :
- **Wordfence** — pare-feu applicatif + scan malware
- **iThemes Security** — alternative si Wordfence pose problème

### Activer le thème

Apparence → Thèmes → activer **LearnSphere**

### Associer le template Contact

Pages → modifier la page "Contact" → Attributs de page → Template → **Contact** → Mettre à jour

---

## Structure du projet

```
wordpress/
├── wp-content/
│   ├── plugins/
│   │   └── learnsphere-quiz/          ← plugin maison (versionné)
│   │       ├── learnsphere-quiz.php
│   │       ├── includes/
│   │       │   ├── cpt.php            ← CPT course + quiz
│   │       │   ├── acf.php            ← champs Meta Box
│   │       │   ├── shortcodes.php     ← [quiz] + [newsletter_form]
│   │       │   ├── newsletter.php     ← table BDD + emails
│   │       │   ├── admin-newsletter.php
│   │       │   └── enqueue.php
│   │       └── assets/
│   │           ├── js/quiz.js         ← logique quiz JS
│   │           └── css/quiz.css
│   └── themes/
│       └── learnsphere/               ← thème enfant (versionné)
│           ├── style.css
│           ├── functions.php
│           ├── archive-course.php     ← liste des cours
│           ├── single-course.php      ← détail d'un cours
│           ├── archive-quiz.php       ← liste des quiz
│           ├── single-quiz.php        ← détail d'un quiz
│           ├── page-contact.php       ← page contact
│           ├── parts/
│           │   ├── header.html
│           │   └── footer.html
│           ├── templates/
│           │   └── front-page.html
│           ├── includes/
│           │   ├── seo.php
│           │   └── performance.php
│           └── assets/
│               └── js/contact-map.js
└── wp-config.php                      ← NON versionné — à créer localement
```

---

## Utilisation

### Créer un cours

1. WP Admin → Cours → Ajouter
2. Renseigner : titre, contenu (éditeur), image à la une
3. Dans le bloc **Détails du cours** : image, difficulté, catégorie
4. Publier → email envoyé automatiquement aux inscrits newsletter

### Créer un quiz

1. WP Admin → Quiz → Ajouter
2. Renseigner : titre, image à la une
3. Dans le bloc **Détails du quiz** : image, difficulté, catégorie
4. Ajouter les **questions** : texte, image (optionnelle), réponses, numéro de la bonne réponse
5. Publier

### Afficher un quiz dans une page

Utiliser le shortcode :

```
[quiz id="123"]
```

Remplacer `123` par l'ID du quiz (visible dans l'URL lors de l'édition).

### Formulaire newsletter

Le shortcode `[newsletter_form]` est intégré dans le footer du thème. Il peut aussi être placé dans n'importe quelle page ou widget.

### Consulter les inscrits newsletter

WP Admin → **Newsletter** (menu latéral)

---

## Shortcodes disponibles

| Shortcode | Description |
|---|---|
| `[quiz id="X"]` | Affiche le quiz avec correction et score |
| `[newsletter_form]` | Formulaire d'inscription newsletter |

---

## Comptes

| Rôle | URL | Identifiants |
|---|---|---|
| Admin WordPress | http://localhost:8000/wp-admin | Voir export BDD |

---

## Export base de données

L'export SQL se trouve dans `database/learnsphere.sql`.

Pour ré-exporter manuellement :

```bash
mysqldump -u root WoRdPressmyt > database/learnsphere.sql
```
