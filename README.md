# Portfolio — Thomas Justin

Portfolio personnel conçu pour présenter mon parcours, mes compétences techniques et les projets réalisés au cours de mon BUT Informatique.

Développé avec Symfony, ce site propose une interface interactive permettant de découvrir mes réalisations, de consulter mon CV et de me contacter.

## Fonctionnalités

- Présentation personnelle et professionnelle.
- Présentation des compétences techniques et personnelles.
- Environnement de bureau interactif.
- Catalogue de projets avec des pages détaillées.
- Consultation du CV.
- Formulaire de contact.
- Traduction dynamique du site en français et en anglais.

## Architecture du projet

Le projet repose sur l'architecture MVC (Modèle-Vue-Contrôleur) de Symfony.

```mermaid
flowchart LR
    A[Navigateur] --> B[Symfony]
    B --> C[Contrôleurs]
    C --> D[Templates Twig]
    D --> A
    C --> E[API MyMemory]
    A --> F[Web3Forms]
```

### Arborescence

```text
Portfolio/
├── assets/                 # Ressources JavaScript et CSS
├── bin/                    # Commandes Symfony et PHPUnit
├── config/                 # Configuration de l'application
├── public/
│   ├── css/                # Feuilles de style
│   ├── documents/          # CV
│   ├── images/             # Illustrations et visuels
│   ├── js/                 # Scripts JavaScript
│   └── index.php           # Point d'entrée
├── src/
│   ├── Controller/         # Contrôleurs Symfony
│   ├── Entity/             # Entités Doctrine
│   ├── Migrations/         # Migrations de base de données
│   └── Repository/         # Repositories Doctrine
├── templates/              # Templates Twig
│   ├── contact/
│   ├── cv/
│   ├── home/
│   ├── projet/
│   └── base.html.twig
├── tests/                  # Environnement de tests
├── translations/           # Ressources de traduction
├── compose.yaml            # Configuration Docker
├── composer.json           # Dépendances PHP
├── composer.lock           # Versions des dépendances
└── README.md
```

## Stack technique

| Technologie | Version | Utilisation |
| --- | --- | --- |
| PHP | ≥ 8.4.1 | Développement back-end |
| Symfony | 7.4 | Framework web |
| Twig | 3.30 | Moteur de templates |
| HTML5 | — | Structure des pages |
| CSS3 | — | Design et animations |
| JavaScript | — | Interactions et traduction dynamique |
| Doctrine ORM | 3.7 | Gestion de la persistance |
| PostgreSQL | 16 | Base de données configurée |
| Composer | 2 | Gestion des dépendances PHP |
| Docker Compose | — | Gestion des services locaux |
| PHPUnit | 13.4 | Tests automatisés |
| MyMemory | API REST | Traduction dynamique |
| Web3Forms | API | Gestion du formulaire de contact |
| Git / GitHub | — | Gestion de versions |

## Temps consacré au projet

| Indicateur | Valeur |
| --- | --- |
| Début du développement | 3 novembre 2026 |
| Dernière activité analysée | 17 décembre 2026 |
| Période de développement | Environ 6 semaines |
| Nombre de commits à cette date | 11 |
| Type de projet | Projet personnel |

La période de développement est déterminée à partir de l'historique Git. Le nombre d'heures de travail effectives reste à renseigner.

## Prérequis

Avant de lancer le projet, installer les outils suivants.

- [PHP 8.4.1 ou supérieur](https://www.php.net/downloads)
- [Composer](https://getcomposer.org/download/)
- [Symfony CLI](https://symfony.com/download)
- [Git](https://git-scm.com/downloads)
- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (facultatif, pour les services locaux)

PHP 8.4.1 ou supérieur est recommandé pour respecter les contraintes des dépendances verrouillées dans `composer.lock`, notamment PHPUnit.

## Installation

### 1. Cloner le dépôt

```bash
git clone https://github.com/justinthomas22/Portfolio.git
cd Portfolio
```

### 2. Installer les dépendances

```bash
composer install
```

### 3. Vérifier la compatibilité de l'environnement

```bash
composer check-platform-reqs
```

### 4. Configurer l'environnement

Le fichier `.env` contient la configuration par défaut de Symfony.

Les paramètres propres à l'environnement local peuvent être définis dans un fichier `.env.local`, notamment les paramètres de connexion à la base de données.

### 5. Démarrer les services Docker (facultatif)

```bash
docker compose up -d
```

Docker Compose permet de démarrer PostgreSQL et Mailpit lorsque ces services sont nécessaires.

## Lancement du projet

Démarrer le serveur de développement Symfony.

```bash
symfony server:start
```

Le portfolio est accessible à l'adresse suivante.

**http://localhost:8000/home**

### Routes principales

| Route | Description |
| --- | --- |
| `/home` | Page d'accueil |
| `/projet/{id}` | Présentation détaillée d'un projet |
| `/contact` | Page de contact |
| `/cv` | Consultation du CV |
| `/api/translate` | API de traduction (POST) |

Pour arrêter le serveur :

```bash
symfony server:stop
```

## Tests

Le projet dispose d'un environnement PHPUnit configuré dans le fichier `phpunit.dist.xml`.

```bash
php bin/phpunit
```

À ce stade, le dossier `tests/` contient le fichier d'initialisation de PHPUnit. Les cas de tests automatisés restent à développer.

### Vérification du code

Vérifier la syntaxe des templates Twig.

```bash
php bin/console lint:twig templates
```

Vérifier les fichiers de configuration YAML.

```bash
php bin/console lint:yaml config
```

### Tests fonctionnels manuels

- Vérifier l'affichage sur ordinateur et sur mobile.
- Tester la navigation entre les différentes pages.
- Vérifier les interactions de l'environnement de bureau.
- Consulter les fiches détaillées des projets.
- Vérifier le chargement du CV.
- Tester le changement de langue entre le français et l'anglais.
- Vérifier le fonctionnement du formulaire de contact.

## Pipeline de traduction

La traduction du portfolio repose sur une communication entre JavaScript, Symfony et l'API MyMemory.

```mermaid
flowchart TD
    A[Sélection de la langue] --> B[Collecte des textes en JavaScript]
    B --> C[Requête POST vers /api/translate]
    C --> D[Validation et regroupement des textes]
    D --> E[API MyMemory]
    E --> F[Récupération des traductions]
    F --> G[Mise à jour de la page]
    G --> H[Mémorisation de la langue]
```

Le serveur valide les textes reçus et les regroupe en lots avant de transmettre les demandes à MyMemory. Les traductions sont ensuite renvoyées au navigateur pour mettre à jour l'interface.

## Participant au projet

| Participant | Rôle |
| --- | --- |
| [Thomas Justin](https://github.com/justinthomas22) | Conception et développement du portfolio |
