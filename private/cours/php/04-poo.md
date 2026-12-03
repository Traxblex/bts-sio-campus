---
title: Programmation orientée objet en PHP
summary: Classes, objets, encapsulation, constructeur, héritage, interfaces et namespaces pour structurer une application PHP (MVC).
level: intermediaire
---
## Classe et objet

Une **classe** est un plan, un **objet** est une instance construite à partir de ce plan.

```php
<?php
class Etudiant
{
    private string $nom;
    private array $notes = [];

    public function __construct(string $nom)
    {
        $this->nom = $nom;
    }

    public function ajouterNote(float $note): void
    {
        if ($note < 0 || $note > 20) {
            throw new InvalidArgumentException('Note invalide');
        }
        $this->notes[] = $note;
    }

    public function getMoyenne(): float
    {
        return $this->notes ? array_sum($this->notes) / count($this->notes) : 0;
    }

    public function getNom(): string
    {
        return $this->nom;
    }
}

$e = new Etudiant('Yanis');
$e->ajouterNote(14);
$e->ajouterNote(11);
echo $e->getNom() . ' : ' . $e->getMoyenne();   // Yanis : 12.5
```

## Encapsulation

| Visibilité | Accessible depuis |
|---|---|
| `public` | partout |
| `protected` | la classe et ses classes filles |
| `private` | uniquement la classe elle-même |

> **À retenir** : les attributs sont `private`, on y accède par des méthodes (**accesseurs** `get…` / **mutateurs** `set…`). Ainsi la classe contrôle ses données (ici : une note est toujours entre 0 et 20).

Depuis PHP 8, la **promotion de constructeur** raccourcit l'écriture :

```php
class Produit
{
    public function __construct(
        private string $libelle,
        private float $prixHT,
    ) {}

    public function prixTTC(float $tva = 0.2): float
    {
        return round($this->prixHT * (1 + $tva), 2);
    }
}
```

## Héritage

```php
abstract class Personnel
{
    public function __construct(protected string $nom, protected float $salaireBase) {}

    abstract public function salaire(): float;    // obligatoire dans les classes filles

    public function __toString(): string
    {
        return static::class . " {$this->nom} : " . $this->salaire() . ' €';
    }
}

class Technicien extends Personnel
{
    public function __construct(string $nom, float $salaireBase, private int $astreintes)
    {
        parent::__construct($nom, $salaireBase);
    }

    public function salaire(): float
    {
        return $this->salaireBase + $this->astreintes * 50;
    }
}

echo new Technicien('Lina', 1900, 3);   // Technicien Lina : 2050 €
```

## Interfaces

Une interface est un **contrat** : la liste des méthodes qu'une classe s'engage à fournir.

```php
interface Exportable
{
    public function toCsv(): string;
}

class Facture implements Exportable
{
    public function toCsv(): string { return "..."; }
}
```

## Membres statiques et constantes

```php
class Database
{
    public const VERSION = '1.0';
    private static ?PDO $pdo = null;

    public static function get(): PDO
    {
        return self::$pdo ??= new PDO('mysql:host=localhost;dbname=app', 'root', 'root');
    }
}
$pdo = Database::get();   // toujours la même connexion (pattern Singleton)
```

## Namespaces et autoload

Dans un projet professionnel (Symfony, Laravel), chaque classe est dans son fichier et dans un **namespace** :

```php
<?php
// src/Model/Etudiant.php
namespace App\Model;

class Etudiant { /* ... */ }

// index.php
require 'vendor/autoload.php';   // généré par Composer
use App\Model\Etudiant;
$e = new Etudiant('Sami');
```

## L'architecture MVC

| Couche | Rôle | Exemple |
|---|---|---|
| **Modèle** | accès aux données, règles métier | `EtudiantRepository::findAll()` |
| **Vue** | affichage HTML | `templates/etudiants.php` |
| **Contrôleur** | reçoit la requête, appelle le modèle, choisit la vue | `EtudiantController::liste()` |

## Exercice

Modélise une **médiathèque** : une classe abstraite `Document` (titre, année), des classes `Livre` (auteur, pages) et `DVD` (durée), une méthode `description()` redéfinie dans chaque classe, et une classe `Mediatheque` qui gère un tableau de documents (ajouter, rechercher par titre, lister).

## QCM

```qcm
? Quelle visibilité rend un attribut accessible uniquement depuis sa propre classe ?
- public
- protected
+ private
- static
> protected l'ouvre aussi aux classes filles ; public le rend accessible partout.

? Que désigne `$this` dans une méthode ?
- La classe parente
+ L'objet courant
- Une variable globale
- Le constructeur
> `$this->nom` désigne l'attribut nom de l'objet sur lequel la méthode est appelée.

? Que se passe-t-il si une classe fille n'implémente pas une méthode abstraite de sa classe mère (non abstraite elle-même) ?
- Rien
+ Une erreur fatale
- La méthode de la mère est utilisée
- PHP crée une méthode vide
> Une méthode abstraite DOIT être implémentée par toute classe concrète qui hérite.

? Quel mot-clé permet à une classe de respecter le contrat d'une interface ?
- extends
+ implements
- use
- include
> On hérite d'une classe avec extends, on implémente une interface avec implements.

? Dans l'architecture MVC, quelle couche contient les requêtes SQL ?
+ Le modèle
- La vue
- Le contrôleur
- Le routeur
> Le modèle gère les données ; la vue affiche ; le contrôleur orchestre.
```
