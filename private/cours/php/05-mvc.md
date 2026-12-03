---
title: Construire une application MVC en PHP
summary: Organiser un projet PHP en Modèle-Vue-Contrôleur avec un routeur, des classes d'accès aux données et des vues séparées, comme dans les projets GSB.
level: avance
---
## Pourquoi MVC ?

Quand tout est mélangé dans un fichier (SQL, HTML, traitement des formulaires), le code devient vite impossible à maintenir. Le patron **MVC** sépare les responsabilités :

| Couche | Rôle | Ne doit pas… |
|---|---|---|
| **Modèle** | accès aux données, règles métier | produire du HTML |
| **Vue** | afficher les données (HTML) | faire des requêtes SQL |
| **Contrôleur** | recevoir la requête, appeler le modèle, choisir la vue | contenir du SQL ou beaucoup de HTML |

## L'arborescence

```text
mon-projet/
├── public/
│   ├── index.php          ← point d'entrée unique (front controller)
│   └── css/style.css
├── src/
│   ├── Controller/
│   │   └── VisiteurController.php
│   ├── Model/
│   │   ├── Database.php
│   │   └── VisiteurModel.php
│   └── View/
│       ├── layout.php
│       └── visiteur/
│           ├── liste.php
│           └── fiche.php
└── config.php
```

> **Astuce** : seul le dossier `public/` doit être accessible depuis le web. Le code source et la configuration restent hors de portée.

## Le front controller et le routeur

Toutes les requêtes passent par `index.php`, qui décide quel contrôleur appeler.

```php
<?php
// public/index.php
declare(strict_types=1);
session_start();

require __DIR__ . '/../config.php';
spl_autoload_register(function (string $classe) {
    // App\Model\VisiteurModel → src/Model/VisiteurModel.php
    $fichier = __DIR__ . '/../src/' . str_replace(['App\\', '\\'], ['', '/'], $classe) . '.php';
    if (is_file($fichier)) {
        require $fichier;
    }
});

use App\Controller\VisiteurController;

$route = $_GET['route'] ?? 'visiteurs';

$controleur = new VisiteurController();
match ($route) {
    'visiteurs' => $controleur->liste(),
    'visiteur'  => $controleur->fiche((int) ($_GET['id'] ?? 0)),
    'ajouter'   => $controleur->ajouter(),
    default     => http_response_code(404) && print('Page introuvable'),
};
```

## Le modèle

```php
<?php
// src/Model/Database.php
namespace App\Model;

use PDO;

class Database
{
    private static ?PDO $pdo = null;

    public static function get(): PDO
    {
        return self::$pdo ??= new PDO(DB_DSN, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
}
```

```php
<?php
// src/Model/VisiteurModel.php
namespace App\Model;

class VisiteurModel
{
    public function findAll(): array
    {
        return Database::get()->query('SELECT id, nom, prenom, ville FROM visiteur ORDER BY nom')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = Database::get()->prepare('SELECT * FROM visiteur WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(string $nom, string $prenom, string $ville): int
    {
        $stmt = Database::get()->prepare('INSERT INTO visiteur (nom, prenom, ville) VALUES (?, ?, ?)');
        $stmt->execute([$nom, $prenom, $ville]);
        return (int) Database::get()->lastInsertId();
    }
}
```

## Le contrôleur

```php
<?php
// src/Controller/VisiteurController.php
namespace App\Controller;

use App\Model\VisiteurModel;

class VisiteurController
{
    private VisiteurModel $model;

    public function __construct()
    {
        $this->model = new VisiteurModel();
    }

    private function render(string $vue, array $donnees = []): void
    {
        extract($donnees);                 // ['visiteurs' => …] devient $visiteurs
        ob_start();
        require __DIR__ . "/../View/$vue.php";
        $contenu = ob_get_clean();
        require __DIR__ . '/../View/layout.php';
    }

    public function liste(): void
    {
        $this->render('visiteur/liste', ['visiteurs' => $this->model->findAll()]);
    }

    public function fiche(int $id): void
    {
        $visiteur = $this->model->find($id);
        if (!$visiteur) {
            http_response_code(404);
            exit('Visiteur introuvable');
        }
        $this->render('visiteur/fiche', ['visiteur' => $visiteur]);
    }

    public function ajouter(): void
    {
        $erreurs = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $ville = trim($_POST['ville'] ?? '');
            if ($nom === '' || $prenom === '') {
                $erreurs[] = 'Nom et prénom obligatoires.';
            }
            if (!$erreurs) {
                $id = $this->model->create($nom, $prenom, $ville);
                header("Location: index.php?route=visiteur&id=$id");
                exit;
            }
        }
        $this->render('visiteur/ajouter', ['erreurs' => $erreurs]);
    }
}
```

## Les vues

```php
<!-- src/View/layout.php -->
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><title>GSB</title><link rel="stylesheet" href="css/style.css"></head>
<body>
  <nav><a href="index.php?route=visiteurs">Visiteurs</a> | <a href="index.php?route=ajouter">Ajouter</a></nav>
  <main><?= $contenu ?></main>
</body>
</html>
```

```php
<!-- src/View/visiteur/liste.php -->
<h1>Visiteurs (<?= count($visiteurs) ?>)</h1>
<table>
  <tr><th>Nom</th><th>Prénom</th><th>Ville</th></tr>
  <?php foreach ($visiteurs as $v): ?>
    <tr>
      <td><a href="index.php?route=visiteur&id=<?= $v['id'] ?>"><?= htmlspecialchars($v['nom']) ?></a></td>
      <td><?= htmlspecialchars($v['prenom']) ?></td>
      <td><?= htmlspecialchars($v['ville']) ?></td>
    </tr>
  <?php endforeach; ?>
</table>
```

> **À retenir** : la vue ne fait qu'**afficher** des variables préparées par le contrôleur, et elle échappe tout avec `htmlspecialchars`.

## Pour aller plus loin

- **Gestion des droits** : une méthode `exigerConnexion()` appelée au début des actions protégées.
- **Entités** : remplacer les tableaux par des objets `Visiteur` (`PDO::FETCH_CLASS`).
- **Frameworks** : Symfony et Laravel reposent exactement sur ces principes (routeur, contrôleurs, ORM pour le modèle, moteur de templates Twig/Blade pour les vues).

## Exercice

Ajoute au projet la gestion des **fiches de frais** : liste des fiches d'un visiteur (`route=fiches&visiteur=3`), formulaire d'ajout, et contrôle qu'un visiteur ne peut voir que ses propres fiches (session).

## QCM

```qcm
? Quel est le rôle du front controller (index.php unique) ?
- Afficher toutes les vues en même temps
+ Recevoir toutes les requêtes et appeler le bon contrôleur
- Se connecter à la base de données uniquement
- Remplacer le serveur web
> Toutes les URL passent par lui, ce qui centralise le routage, les sessions et la sécurité.

? Dans quelle couche doit-on écrire `htmlspecialchars` pour afficher une donnée ?
- Le modèle
+ La vue
- La base de données
- Le fichier .htaccess
> L'échappement se fait au moment de l'affichage, donc dans la vue.

? Pourquoi ne rendre accessible que le dossier public/ du projet ?
+ Pour que le code source et la configuration ne soient pas téléchargeables
- Pour accélérer le site
- Parce que PHP l'exige
- Pour que les images s'affichent
> config.php ou les classes ne doivent jamais être servis directement par le serveur web.

? Que fait la fonction spl_autoload_register ?
- Elle enregistre l'utilisateur
+ Elle charge automatiquement le fichier d'une classe lors de sa première utilisation
- Elle crée la base de données
- Elle démarre la session
> Plus besoin d'un require par classe ; Composer génère un autoloader du même principe.

? Quels sont les rôles du contrôleur ?
+ Lire la requête (paramètres, formulaire)
+ Appeler le modèle
+ Choisir la vue à afficher
- Contenir le HTML de la page
> Le contrôleur orchestre ; le HTML reste dans les vues.
```
