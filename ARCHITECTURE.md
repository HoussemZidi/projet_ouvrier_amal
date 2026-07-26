# Architecture du projet TT Smart Choice

## 1. Présentation générale

TT Smart Choice est une application web qui aide un client à choisir une offre Internet selon son budget, le nombre d'utilisateurs, ses appareils et ses habitudes de consommation.

Le projet utilise les technologies suivantes :

- HTML généré par PHP pour la structure des pages ;
- CSS pour le design et l'adaptation aux différentes tailles d'écran ;
- JavaScript pour les interactions et les appels aux API ;
- PHP pour le traitement du questionnaire et du formulaire de contact ;
- MySQL pour conserver les offres et les demandes des clients ;
- des données PHP locales lorsque MySQL n'est pas disponible.

## 2. Arborescence

```text
Stage Ouvrier/
│
├── index.php
├── README.md
├── ARCHITECTURE.md
├── database.sql
├── .env.example
│
├── api/
│   ├── recommend.php
│   └── contact.php
│
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── app.js
│
├── config/
│   └── bootstrap.php
│
├── data/
│   └── offers.php
│
└── storage/
    └── contacts.jsonl    (créé automatiquement si nécessaire)
```

## 3. Rôle de chaque fichier

### `index.php`

Il s'agit de la page principale et du point d'entrée de l'application.

Ce fichier contient :

- l'en-tête et la navigation ;
- la bannière d'accueil ;
- la section « Comment ça fonctionne ? » ;
- le questionnaire interactif ;
- l'emplacement du résultat personnalisé ;
- les cartes des offres Internet ;
- le tableau de comparaison ;
- la FAQ ;
- le formulaire de contact ;
- le pied de page.

Le fichier récupère aussi la liste des offres grâce à la fonction `offers()` afin de générer automatiquement les cartes des offres.

Lors de l'intégration du design Figma, ce fichier doit être modifié pour adapter la structure visuelle des sections.

### `assets/css/style.css`

Ce fichier contient toute la présentation graphique de l'application :

- couleurs et variables graphiques ;
- typographie ;
- navigation ;
- bannière principale ;
- cartes et boutons ;
- questionnaire ;
- page de résultat ;
- catalogue et tableau comparatif ;
- FAQ et formulaire de contact ;
- animations ;
- règles responsive pour mobile et tablette.

Ce sera le fichier principal à modifier pour appliquer les couleurs, dimensions, espacements et composants du design Figma.

### `assets/js/app.js`

Ce fichier gère les interactions dans le navigateur :

- ouverture et fermeture du menu mobile ;
- animations d'apparition des sections ;
- navigation entre les six questions ;
- validation des réponses ;
- envoi du questionnaire à l'API PHP ;
- affichage dynamique de la recommandation ;
- sélection de deux ou trois offres ;
- construction du tableau comparatif ;
- envoi du formulaire de contact.

Il communique avec le serveur grâce à la fonction JavaScript `fetch()`.

### `api/recommend.php`

Cette API reçoit les réponses au questionnaire au format JSON.

Son rôle est de :

1. vérifier que toutes les réponses obligatoires sont présentes ;
2. estimer le débit nécessaire ;
3. estimer la consommation mensuelle en Go ;
4. attribuer un score à chaque offre ;
5. choisir la meilleure offre ;
6. retourner deux offres alternatives ;
7. expliquer la recommandation.

La réponse est envoyée à `app.js` au format JSON.

### `api/contact.php`

Cette API traite le formulaire de contact.

Elle :

- vérifie le nom, l'adresse email, le téléphone et le message ;
- enregistre la demande dans MySQL lorsque la base est disponible ;
- utilise `storage/contacts.jsonl` comme solution de secours sans MySQL ;
- retourne un message de réussite ou d'erreur à l'interface.

### `config/bootstrap.php`

Ce fichier centralise la configuration et les fonctions communes du backend.

Il contient :

- le chargement des variables du fichier `.env` ;
- la connexion à MySQL avec PDO ;
- la fonction `offers()` qui récupère les offres ;
- le passage automatique aux données locales si MySQL est indisponible ;
- la fonction `jsonResponse()` utilisée par les API.

Les autres fichiers PHP l'importent pour éviter de répéter le même code.

### `data/offers.php`

Ce fichier contient les offres de démonstration sous forme de tableau PHP.

Il permet à l'application de fonctionner sans serveur MySQL. Il est utilisé automatiquement lorsque la connexion à la base échoue.

Chaque offre comporte notamment :

- un identifiant ;
- un nom ;
- une technologie ;
- un débit ;
- un prix ;
- une durée d'engagement ;
- des informations d'installation ;
- un profil d'utilisateur ;
- une description ;
- une liste d'avantages.

### `database.sql`

Ce script prépare la base MySQL du projet.

Il :

- crée la base `tt_smart_choice` ;
- crée la table `offres` ;
- crée la table `contacts` ;
- ajoute les offres de démonstration.

Il doit être importé dans MySQL avant d'utiliser la base de données réelle.

### `.env.example`

Ce fichier est un modèle de configuration pour MySQL.

Il contient les paramètres attendus :

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=tt_smart_choice
DB_USER=root
DB_PASS=
```

Pour activer MySQL, il faut copier ce fichier sous le nom `.env`, puis renseigner les véritables identifiants. Le fichier `.env` ne doit pas être publié lorsqu'il contient un mot de passe.

### `storage/contacts.jsonl`

Ce fichier est créé automatiquement après le premier envoi du formulaire si MySQL n'est pas disponible.

Chaque ligne contient une demande de contact au format JSON. Il s'agit d'une solution locale de secours, et non du stockage conseillé pour la production.

### `README.md`

Ce document explique rapidement comment installer, configurer et lancer le projet.

### `ARCHITECTURE.md`

Le présent document décrit l'organisation générale du projet et le rôle de ses composants.

## 4. Circulation des données

### Recommandation d'une offre

```text
Utilisateur
    ↓ répond au questionnaire
index.php + app.js
    ↓ requête JSON avec fetch()
api/recommend.php
    ↓ charge les offres
config/bootstrap.php
    ↓
MySQL ou data/offers.php
    ↓ calcul et classement
api/recommend.php
    ↓ réponse JSON
app.js
    ↓
Affichage de la recommandation dans index.php
```

### Envoi du formulaire de contact

```text
Utilisateur
    ↓ remplit le formulaire
app.js
    ↓ requête JSON
api/contact.php
    ↓
MySQL ou storage/contacts.jsonl
    ↓
Message de confirmation dans la page
```

## 5. Organisation des responsabilités

| Partie | Responsabilité principale |
|---|---|
| `index.php` | Structure et contenu visible |
| `style.css` | Design, animations et responsive |
| `app.js` | Interactions côté utilisateur |
| `api/recommend.php` | Calcul de la recommandation |
| `api/contact.php` | Traitement des demandes de contact |
| `bootstrap.php` | Configuration et accès aux données |
| `offers.php` | Données locales de démonstration |
| `database.sql` | Structure de la base MySQL |

Cette séparation facilite la maintenance : une modification graphique ne doit normalement pas changer le moteur de recommandation, et une modification de l'algorithme ne doit pas casser le design.

## 6. Intégration du design Figma

Pour appliquer un design Figma au projet :

1. exporter les logos, icônes et illustrations en SVG, PNG ou WebP ;
2. les placer dans un nouveau dossier `assets/images/` ;
3. adapter la structure des composants dans `index.php` ;
4. reproduire les couleurs, polices, espacements et dimensions dans `style.css` ;
5. conserver les noms et attributs utilisés par `app.js`, ou les mettre à jour avec précaution ;
6. vérifier les versions ordinateur, tablette et mobile ;
7. tester à nouveau le questionnaire, la comparaison et le formulaire.

Les identifiants suivants sont liés au JavaScript et ne doivent pas être supprimés sans modifier également `app.js` :

- `quizForm`, `prevBtn`, `nextBtn` et `quizError` ;
- `analyzing`, `resultats` et `resultContent` ;
- `compareBar`, `compareCount`, `showCompare` et `compareTable` ;
- `contactForm` et `contactStatus`.

## 7. Lancement du projet

Depuis le dossier du projet :

```powershell
php -S localhost:8000
```

L'application est ensuite accessible à l'adresse :

```text
http://localhost:8000
```

## 8. Améliorations possibles

- ajouter un espace d'administration pour gérer les offres ;
- récupérer les offres officielles depuis une base actualisée ;
- vérifier l'éligibilité Fibre selon l'adresse du client ;
- envoyer les demandes de contact par email ;
- ajouter des tests automatisés ;
- protéger les formulaires avec un jeton CSRF et un système anti-spam ;
- séparer les sections en composants PHP lorsque le projet grandira.

