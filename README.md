# SIO Campus : cours et entraide pour le BTS SIO

Application PHP 8 et MySQL sans framework, organisée comme le projet Graille (MVC avec un point d'entrée unique `index.php?page=...`). Elle propose des cours officiels et des cours partagés par les étudiants, avec commentaires, mentions « utile », QCM, un forum par matière, des profils et une recherche.

## Lancer

1. Démarrer MAMP (Apache et MySQL).
2. Ouvrir http://localhost:8888/promo321/info/personnel/bts-sio-campus/

Au premier chargement, la base `bts_sio_campus` est créée automatiquement avec les matières, le compte admin et les cours officiels de `private/cours/<matiere>/*.md`.

Les identifiants MySQL et ceux du compte admin sont dans `private/config.php` (MAMP : port 8889, root/root). Change le mot de passe admin depuis la page profil après la première connexion.

## Architecture

```text
index.php                 routeur : index.php?page=... appelle un contrôleur puis affiche sa vue
controller/               un contrôleur par partie du site
  accueilController.php     page d'accueil
  coursController.php       liste, matière, lecture d'un cours, publication, PDF, aperçu Markdown
  forumController.php       liste des sujets, un sujet, nouveau sujet
  utilisateurController.php connexion, inscription, déconnexion, profil
  rechercheController.php   recherche dans les cours et le forum
  qcmController.php         enregistrement des scores (JSON), aide sur la syntaxe
model/                    accès à la base (une classe par table principale)
  CoursModel.php, ForumModel.php, UtilisateurModel.php, MatiereModel.php, QcmModel.php
  Installation.php          création des tables et import des cours officiels
view/                     pages HTML
  layout/                   header.php, footer.php, composants.php (lignes de liste, éditeur)
  accueil/ cours/ forum/ login/ profil/ recherche/ qcm/ erreur/
private/                  fermé au navigateur
  config.php                identifiants
  bdd.php                   connexion PDO ($bdd) et installation automatique
  fonctions.php             session, CSRF, utilisateur connecté, petites fonctions d'affichage
  markdown.php              moteur Markdown et rendu des QCM
  script.sql                tables de la base
  cours/                    cours officiels au format Markdown
public/
  asset/css/style.css, asset/js/app.js
  upload/                   PDF joints aux cours (servis par index.php?page=telecharger)
```

Une page suit toujours le même chemin : `index.php` lit `page`, appelle la méthode du contrôleur indiquée dans `$routes`, et le contrôleur traite le formulaire éventuel (POST, puis redirection) ou renvoie `vue('dossier/fichier', 'Titre', [variables])`. `index.php` affiche alors `view/layout/header.php`, la vue, puis `view/layout/footer.php`.

Pour ajouter une page : une ligne dans `$routes`, une méthode dans le contrôleur, un fichier dans `view/`.

Les dossiers `controller/`, `model/`, `view/`, `private/` et `public/upload/` contiennent un `.htaccess` qui bloque l'accès direct : tout passe par `index.php`.

## Ajouter ou modifier un cours officiel

Dépose ou modifie un fichier `.md` dans `private/cours/<matiere>/` (en-tête `title`, `summary`, `level`). Au chargement suivant d'une page, les nouveaux cours sont importés et les cours officiels modifiés sont mis à jour, sans toucher aux cours des membres.

## Les QCM

Un bloc ` ```qcm ` dans le Markdown d'un cours (officiel ou partagé par un membre) devient un quiz corrigé dans la page :

```text
? Texte de la question
+ bonne réponse          (plusieurs « + » = plusieurs bonnes réponses)
- mauvaise réponse
> explication affichée après la correction
```

Le meilleur score de chaque membre connecté est enregistré (table `quiz_scores`, via `index.php?page=qcm_score`) et affiché sur le cours et sur son profil. La correction se fait dans le navigateur : c'est un outil d'auto-évaluation, pas un examen. L'aide est sur `index.php?page=aide_qcm`.

## Réinstaller la base

Supprime la base dans phpMyAdmin (`DROP DATABASE bts_sio_campus;`) puis recharge le site.

## Sécurité

Requêtes préparées (PDO), `password_hash`, jetons CSRF sur tous les formulaires POST, échappement HTML systématique (le Markdown est rendu après échappement), session régénérée à la connexion, redirection après connexion limitée aux pages du site, PDF vérifiés par type MIME et servis par PHP.
