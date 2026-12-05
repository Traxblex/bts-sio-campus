---
title: La programmation objet en PHP
summary: Une classe par fichier, require_once, la méthode renseigner qui remplit un objet depuis un tableau, l'affichage en tableau HTML, et deux applications corrigées en composition, la gestion d'un CFA et la gestion d'un parc de bus.
level: intermediaire
---
## Organisation des fichiers

Les notions de classe, d'objet, de visibilité et de constructeur sont détaillées dans le cours de POO. Ici, on les met en pratique dans des pages PHP.

On place **une classe par fichier**, nommé d'après la classe, puis on charge ces fichiers dans la page avec `require_once` :

```text
CFA_POO/
├── etudiant.class.php
├── cfa.class.php
└── index.php
```

```php
<?php
require_once("etudiant.class.php");
require_once("cfa.class.php");
```

`require_once` arrête le script si le fichier est absent, et ne charge pas deux fois le même fichier.

## La classe Etudiant

```php
<?php
class Etudiant {
    private $idetudiant, $nom, $prenom, $montant, $statut;

    public function __construct() {
        $this->idetudiant = 0;
        $this->nom = "";
        $this->prenom = "";
        $this->montant = 0;
        $this->statut = "";
    }

    // remplit l'objet à partir d'un tableau associatif
    public function renseigner($tab) {
        $this->idetudiant = $tab['idetudiant'];
        $this->nom = $tab['nom'];
        $this->prenom = $tab['prenom'];
        $this->montant = $tab['montant'];
        $this->statut = $tab['statut'];
    }

    // renvoie une ligne de tableau HTML
    public function afficher() {
        return "<tr><td>" . $this->idetudiant . "</td><td>" . htmlspecialchars($this->nom)
             . "</td><td>" . htmlspecialchars($this->prenom) . "</td><td>" . $this->montant
             . "</td><td>" . $this->statut . "</td></tr>";
    }

    public function getMontant() { return $this->montant; }
    public function getStatut() { return $this->statut; }
}
```

> **Astuce** : la méthode `renseigner($tab)` prend un tableau associatif. C'est pratique, car une ligne lue en base de données avec PDO arrive justement sous cette forme : `$etudiant->renseigner($ligne)`.

## La classe CFA : une composition

Un CFA **contient** des étudiants. La classe `CFA` a un attribut tableau qui stocke des objets `Etudiant`.

```php
<?php
class CFA {
    private $lesEtudiants;

    public function __construct() {
        $this->lesEtudiants = array();
    }

    public function ajouterEtudiant($unEtudiant) {
        $this->lesEtudiants[] = $unEtudiant;
    }

    public function listerEtudiants() {
        $html = "<table border='1'>";
        foreach ($this->lesEtudiants as $unEtudiant) {
            $html .= $unEtudiant->afficher();
        }
        return $html . "</table>";
    }

    public function totalScolarite() {
        $total = 0;
        foreach ($this->lesEtudiants as $unEtudiant) {
            $total += $unEtudiant->getMontant();
        }
        return $total;
    }

    public function listerParStatut($statut) {
        $html = "<table border='1'>";
        foreach ($this->lesEtudiants as $unEtudiant) {
            if ($unEtudiant->getStatut() == $statut) {
                $html .= $unEtudiant->afficher();
            }
        }
        return $html . "</table>";
    }
}
```

## La page index.php

```php
<?php
require_once("etudiant.class.php");
require_once("cfa.class.php");

$e1 = new Etudiant();
$e1->renseigner(array("idetudiant" => 1, "nom" => "Dupont", "prenom" => "Paul",
                      "montant" => 5000, "statut" => "initial"));
$e2 = new Etudiant();
$e2->renseigner(array("idetudiant" => 2, "nom" => "Durand", "prenom" => "Olivier",
                      "montant" => 5500, "statut" => "alternant"));

$unCFA = new CFA();
$unCFA->ajouterEtudiant($e1);
$unCFA->ajouterEtudiant($e2);
?>
<h1>Gestion des étudiants</h1>
<?= $unCFA->listerEtudiants() ?>
<p>Total des scolarités : <?= $unCFA->totalScolarite() ?> euros</p>
<h2>Alternants</h2>
<?= $unCFA->listerParStatut("alternant") ?>
```

`<?= … ?>` est un raccourci pour `<?php echo …; ?>`.

## Exercice corrigé : un parc de bus avec un tableau associatif

Ici, chaque bus est rangé sous la clé de son matricule. La recherche d'un bus se fait alors directement par sa clé, sans parcourir le tableau.

```php
<?php
class RATP {
    private $lesBus = array();

    public function ajouterBus($unBus) {
        $this->lesBus[$unBus->getMatricule()] = $unBus;
    }

    public function rechercherBus($matricule) {
        if (isset($this->lesBus[$matricule])) {
            return "<table border='1'>" . $this->lesBus[$matricule]->afficher() . "</table>";
        }
        return "Aucun bus avec ce matricule.";
    }

    public function capaciteMoyenne() {
        if (count($this->lesBus) == 0) {
            return 0;
        }
        $somme = 0;
        foreach ($this->lesBus as $unBus) {
            $somme += $unBus->getCapacite();
        }
        return $somme / count($this->lesBus);
    }

    public function busParEnergie($energie) {
        $html = "<table border='1'>";
        foreach ($this->lesBus as $unBus) {
            if ($unBus->getEnergie() == $energie) {
                $html .= $unBus->afficher();
            }
        }
        return $html . "</table>";
    }
}
```

La classe `Bus` a les attributs privés `matricule`, `marque`, `capacite` et `energie`, une méthode `renseigner($tab)`, une méthode `afficher()` et les getters correspondants, sur le modèle de la classe `Etudiant`.

## Exercices

1. Écris la classe `Bus` et la page `index.php` qui crée deux bus, les ajoute à la RATP et affiche la liste, la capacité moyenne et les bus roulant au gazole.
2. Écris la classe `Produit` (référence, désignation, prix, quantité) et une classe `Panier` qui contient des produits et calcule le total.
3. Ajoute à `CFA` une méthode `supprimerEtudiant($id)` qui retire un étudiant du tableau avec `unset`.
4. Ajoute un formulaire à la page `index.php` du CFA pour ajouter un étudiant. Comme le script repart de zéro à chaque requête, stocke le tableau dans la session (`$_SESSION`).

## QCM

```qcm
? Que fait require_once("cfa.class.php") ?
+ Il charge le fichier une seule fois et arrête le script si le fichier manque
- Il crée un objet CFA
- Il charge le fichier à chaque appel
- Il n'affiche qu'un avertissement si le fichier manque
> include n'affiche qu'un avertissement ; require arrête le script.

? Comment ajoute-t-on un objet à la fin d'un tableau en PHP ?
- $this->lesEtudiants.add($e)
+ $this->lesEtudiants[] = $e
- push($e)
- $this->lesEtudiants + $e
> Les crochets vides ajoutent un élément à la fin.

? Que fait $this->lesBus[$unBus->getMatricule()] = $unBus ?
- Il trie les bus par matricule
+ Il range le bus sous la clé de son matricule
- Il compare deux matricules
- Il supprime le bus
> C'est un tableau associatif : la clé est le matricule.

? Quel est l'avantage du tableau associatif pour rechercher un bus ?
+ On accède directement au bus par sa clé, sans parcourir tout le tableau
- Il prend moins de mémoire
- Il trie automatiquement les bus
- Il empêche les doublons de marque
> isset($this->lesBus[$matricule]) suffit.

? Que signifie <?= $total ?> ?
- Un commentaire
+ Un raccourci pour <?php echo $total; ?>
- Une comparaison
- Une affectation
> C'est la balise d'affichage courte.

? Pourquoi teste-t-on count($this->lesBus) == 0 dans capaciteMoyenne() ?
- Pour aller plus vite
+ Pour éviter une division par zéro
- Pour trier les bus
- Ce test est inutile
> Sans bus, on diviserait par 0.
```
