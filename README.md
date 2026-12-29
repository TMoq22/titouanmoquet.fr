# My Portfolio / Mon Portfolio

[Version Française](#-version-française) | [English Version](#-english-version)

---

## Version Française

Portfolio personnel développé en **PHP natif** selon une architecture **MVC (Modèle-Vue-Contrôleur)** personnalisée, sans framework externe, accompagné d'une base de données **SQLite** et d'un environnement conteneurisé via **Docker**.

> Cette version du portfolio est une refonte de mon portfolio actuel : [https://titouanmoquet.fr](https://titouanmoquet.fr)

### Stack Technique

- **Backend :** PHP 8.3 (Architecture MVC sur mesure)
- **Base de données :** SQLite (via PDO)
- **Serveur Web (Dev) :** Apache (avec `mod_rewrite`)
- **Conteneurisation :** Docker & Docker Compose

### Architecture du projet

```text
my-portfolio/
├── app/                        # Code source de l'application
│   ├── config/                 # Configuration (connexion PDO SQLite)
│   ├── controllers/            # Contrôleurs (logique applicative)
│   ├── core/                   # Noyau MVC (Routeur personnalisé, moteur de vues)
│   ├── database/               # Schéma SQL, données de test (seed) et script d'init
│   ├── models/                 # Modèles (requêtes et accès aux données)
│   ├── public/                 # Point d'entrée public (index.php, assets CSS/JS)
│   ├── views/                  # Vues HTML/PHP (pages, partials header/footer, erreurs)
│   └── bootstrap.php           # Chargement des dépendances et initialisation
├── .env.example                # Modèle des variables d'environnement
├── .gitignore                  # Fichiers ignorés par Git (.env, *.sqlite...)
├── docker-compose.yml          # Orchestration du conteneur web
├── Dockerfile                  # Image PHP-Apache configurée pour le projet
└── README.md                   # Documentation
```

### Installation et lancement

#### 1. Cloner le dépôt et configurer l'environnement

```Bash
git clone https://github.com/TMoq22/my-portfolio.git
cd my-portfolio/
cp .env.example .env
```

#### 2. Premier lancement (build & démarrage)

```Bash
docker compose up -d --build
```

#### 3. Initialiser la base de données SQLite

Exécute le script d'initialisation pour créer les tables (schema.sql) et insérer les données de démonstration (seed.sql) :

```Bash
docker compose exec web php database/init.php
```

Le site est ensuite accessible à l'adresse : http://localhost:8080

### Commandes utiles

Démarrer le serveur :

```Bash
docker compose up -d
```

Arrêter le serveur :

```Bash
docker compose down
```

Réinitialiser la base de données :

```Bash
docker compose exec web php database/init.php
```

### Licence

Ce projet est sous licence GNU General Public License v3.0 uniquement (GPL-3.0-only).

Vous êtes libre d'utiliser, d'étudier, de modifier et de redistribuer le code source conformément aux termes de cette licence.

Consultez le fichier [LICENSE](./LICENSE) pour prendre connaissance du texte intégral de la licence.

### Dépendances tierces

Ce projet utilise des bibliothèques et des composants tiers qui peuvent être distribués sous des licences différentes, notamment la licence MIT.

Les avis de droit d'auteur et les textes de licence d'origine restent applicables.

Consultez le répertoire `THIRD_PARTY_LICENSES/` pour plus d'informations.
---

### Utilisation de l'IA

Des outils d'intelligence artificielle générative ont été utilisés dans le cadre du développement de ce projet.

Ils interviennent notamment dans la génération de documentation (dont ce README), l'aide au débogage ainsi que l'assistance à la rédaction de code.

Toute modification générée ou suggérée par une IA fait systématiquement l'objet d'une relecture et d'une vérification avant d'être intégrée au projet (commit).

Lorsqu'une intelligence artificielle a contribué à une modification, son utilisation est mentionnée dans le message de commit selon le format suivant :

`typecommit: message commit - assisted by <nom-modèle>`


## English Version

Personal portfolio built with vanilla PHP using a custom MVC (Model-View-Controller) architecture, zero external frameworks, an SQLite database, and a containerized Docker environment.

> This version of the portfolio is an overhaul of my current portfolio [https://titouanmoquet.fr](https://titouanmoquet.fr)

### Tech Stack

- **Backend**: PHP 8.3 (Custom MVC architecture)
- **Database**: SQLite (via PDO)
- **Web Server (Dev)**: Apache (with mod_rewrite)
- **Containerization**: Docker & Docker Compose

### Project Structure

```text
my-portfolio/
├── app/                        # Application source code
│   ├── config/                 # Configuration (SQLite PDO connection)
│   ├── controllers/            # Controllers (application logic)
│   ├── core/                   # MVC Core (custom Router, View renderer)
│   ├── database/               # SQL schema, seed data, and initialization script
│   ├── models/                 # Models (database queries and data access)
│   ├── public/                 # Public entry point (index.php, CSS/JS assets)
│   ├── views/                  # HTML/PHP views (pages, header/footer partials, errors)
│   └── bootstrap.php           # Dependency loading and app bootstrap
├── .env.example                # Environment variables template
├── .gitignore                  # Git ignored files (.env, *.sqlite...)
├── docker-compose.yml          # Web container orchestration
├── Dockerfile                  # Custom PHP-Apache image
└── README.md                   # Documentation
```

### Getting Started

#### 1. Clone the repository and set up environment variables

```Bash
git clone https://github.com/TMoq22/my-portfolio.git
cd my-portfolio/
cp .env.example .env
```

#### 2. First launch (build & start)

```Bash
docker compose up -d --build
```

#### 3. Initialize the SQLite database

Run the initialization script to create the tables (schema.sql) and populate sample data (seed.sql):

```Bash
docker compose exec web php database/init.php
```

The application is now running at: http://localhost:8080

### Usage

Start the server:

```Bash
docker compose up -d
```

Stop the server:

```Bash
docker compose down
```

Reset / Seed the database:

```Bash
docker compose exec web php database/init.php
```

### License

This project is licensed under the GNU General Public License v3.0 only (GPL-3.0-only).

You are free to use, study, modify, and redistribute the source code under the terms of this license.

See the [LICENSE](./LICENSE) file for the full license text.

### Third-party dependencies

This project uses third-party libraries and components that may be distributed under different licenses, including MIT.

Their original copyright notices and license texts remain applicable.

See the `THIRD_PARTY_LICENSES/` directory for more information.

### Use of AI

Generative artificial intelligence tools have been used in the development of this project.

They have been employed for tasks such as generating documentation (including this README), assisting with debugging, and helping to write code.

Any modification generated or suggested by an AI is systematically reviewed and verified before being integrated into the project (committed).

When an artificial intelligence has contributed to a change, its use is noted in the commit message using the following format:

`commit-type: commit-message - assisted by <model-name>`