---
title: Les concepts de base de la POO, en Java et en PHP
summary: Pourquoi passer à l'objet, classe et objet, état et comportement, instanciation, visibilité et encapsulation, getters et setters, la référence this, constructeurs et destructeurs, avec chaque notion écrite en Java et en PHP.
level: intermediaire
---
## De la programmation structurée à l'objet

En programmation structurée, un programme sépare les **données** (les déclarations) et les **traitements** (les procédures et les fonctions). Quand le programme grandit, cette séparation pose trois problèmes :

- le code devient difficile à lire : on ne sait plus quelle fonction agit sur quelles données ;
- il est difficile de réutiliser une partie du code dans un autre programme ;
- la maintenance est coûteuse : modifier une donnée oblige à revoir toutes les fonctions qui l'utilisent.

La **programmation orientée objet** (POO) regroupe les données et les traitements qui les concernent dans une même unité : l'**objet**. Un programme devient un ensemble d'objets qui communiquent entre eux.

## État et comportement

Un objet du monde réel est décrit par :

- son **état** : ses attributs, ses caractéristiques ;
- son **comportement** : ses méthodes, les actions qui agissent sur l'état et le font évoluer.

| Objet | État (attributs) | Comportement (méthodes) |
|---|---|---|
| Compte bancaire | numéro, titulaire, solde | ouvrir, consulter, déposer, retirer |
| Étudiant | nom, prénom, numéro de carte | saisir, afficher |
| Bus | matricule, marque, capacité, énergie | afficher, renseigner |

## Classe et objet

- Une **classe** est un modèle : elle décrit les attributs et les méthodes communs à une catégorie d'objets.
- Un **objet** est une **instance** de la classe : un exemplaire concret, avec ses propres valeurs.

La classe `Etudiant` décrit tous les étudiants ; l'objet `e1` représente un étudiant précis.

| | Java | PHP |
|---|---|---|
| Déclarer une classe | `class Etudiant { … }` | `class Etudiant { … }` |
| Créer un objet | `Etudiant e1 = new Etudiant();` | `$e1 = new Etudiant();` |
| Accéder à un attribut | `e1.nom` | `$e1->nom` |
| Appeler une méthode | `e1.afficher();` | `$e1->afficher();` |

## La visibilité

Chaque attribut et chaque méthode a une visibilité :

| Visibilité | Accessible depuis |
|---|---|
| `private` | la classe elle-même uniquement |
| `protected` | la classe et ses classes filles (héritage) |
| `public` | partout |

### Le principe d'encapsulation

En règle générale, **les attributs sont privés** et **les méthodes sont publiques**. On protège ainsi l'état de l'objet : on ne peut le modifier qu'en passant par ses méthodes, qui peuvent vérifier les valeurs.

Pour lire ou modifier un attribut privé depuis l'extérieur, on écrit deux méthodes publiques :

- un **getter** `getJour()` qui renvoie la valeur ;
- un **setter** `setJour(j)` qui la modifie, en la contrôlant si besoin.

## La référence this

Dans une méthode, `this` désigne l'objet sur lequel la méthode est appelée. Elle lève l'ambiguïté quand un paramètre porte le même nom qu'un attribut.

```java
class Date {
    private int jour, mois, annee;

    public int getJour() {
        return this.jour;
    }

    public void setJour(int jour) {
        if (jour >= 1 && jour <= 31) {
            this.jour = jour;      // attribut = paramètre
        }
    }
}
```

```php
<?php
class Date {
    private $jour, $mois, $annee;

    public function getJour() {
        return $this->jour;
    }

    public function setJour($jour) {
        if ($jour >= 1 && $jour <= 31) {
            $this->jour = $jour;
        }
    }
}
```

> **Piège** : en PHP, un attribut s'écrit toujours `$this->jour`. Écrire `$jour` seul dans une méthode désigne une variable locale, qui n'existe pas : le getter renverrait `null`.

## Constructeurs et destructeurs

Le **constructeur** s'exécute automatiquement à la création de l'objet. Il initialise les attributs. Il peut recevoir des paramètres.

```java
class Date {
    private int jour, mois, annee;

    public Date() {                      // même nom que la classe
        this.jour = 1;
        this.mois = 1;
        this.annee = 2000;
    }

    public Date(int jour, int mois, int annee) {   // deuxième constructeur
        this.jour = jour;
        this.mois = mois;
        this.annee = annee;
    }
}

Date d1 = new Date();
Date d2 = new Date(14, 7, 2026);
```

```php
<?php
class Date {
    private $jour, $mois, $annee;

    public function __construct($jour = 1, $mois = 1, $annee = 2000) {
        $this->jour = $jour;
        $this->mois = $mois;
        $this->annee = $annee;
    }

    public function __destruct() {
        // appelé quand l'objet est détruit
    }
}

$d1 = new Date();
$d2 = new Date(14, 7, 2026);
```

- En Java, une classe peut avoir **plusieurs constructeurs** avec des paramètres différents (surcharge). Il n'y a pas de destructeur : le **ramasse-miettes** (garbage collector) libère la mémoire des objets qui ne sont plus utilisés.
- En PHP, il n'y a qu'un seul constructeur, `__construct()`, mais ses paramètres peuvent avoir des valeurs par défaut. Le destructeur s'appelle `__destruct()`. Il s'exécute quand plus rien ne référence l'objet, par exemple après `unset($d1)` ou à la fin du script.

## Exemple complet : un compte bancaire

```java
public class Compte {
    private int numero;
    private String titulaire;
    private float solde;

    public Compte(int numero, String titulaire) {
        this.numero = numero;
        this.titulaire = titulaire;
        this.solde = 0;
    }

    public void deposer(float somme) {
        if (somme > 0) {
            this.solde = this.solde + somme;
        }
    }

    public boolean retirer(float somme) {
        if (somme > 0 && somme <= this.solde) {
            this.solde = this.solde - somme;
            return true;
        }
        return false;      // solde insuffisant
    }

    public float getSolde() {
        return this.solde;
    }
}
```

Le solde est privé : impossible d'écrire `compte.solde = 1000000` depuis l'extérieur. Il ne change qu'avec `deposer` et `retirer`, qui refusent les montants incohérents.

## Exercices

1. Écris la classe `Rectangle` (longueur, largeur) avec un constructeur, les getters et setters, et les méthodes `surface()` et `perimetre()`, en Java puis en PHP.
2. Écris la classe `Produit` (référence, désignation, prix, quantité) avec une méthode `prixTotal()`. Le setter du prix refuse un prix négatif.
3. Ajoute à la classe `Compte` une autorisation de découvert passée au constructeur.

## QCM

```qcm
? Qu'est-ce qu'un objet ?
- Un modèle qui décrit une catégorie
+ Une instance d'une classe
- Une méthode publique
- Une variable globale
> La classe est le modèle, l'objet est un exemplaire créé avec new.

? Selon le principe d'encapsulation, comment déclare-t-on en général les attributs ?
+ private
- public
- static
- protected obligatoirement
> L'état est protégé et modifié seulement à travers les méthodes.

? Comment accède-t-on à l'attribut nom de l'objet courant en PHP ?
- $nom
- this.nom
+ $this->nom
- $this.nom
> En PHP, on utilise $this et la flèche ->.

? Quand le constructeur est-il exécuté ?
- Quand on appelle afficher()
+ Automatiquement à la création de l'objet avec new
- À la fin du programme
- Jamais, il faut l'appeler à la main
> Il sert à initialiser les attributs.

? Comment s'appelle le constructeur en PHP ?
- Le nom de la classe
+ __construct
- __init
- constructor
> En Java, le constructeur porte le nom de la classe.

? Pourquoi n'y a-t-il pas de destructeur en Java ?
- Parce que les objets ne sont jamais détruits
+ Parce que le ramasse-miettes libère automatiquement la mémoire
- Parce qu'il s'appelle finalize et qu'il est obligatoire
- Parce que Java n'a pas de mémoire
> Le garbage collector récupère les objets qui ne sont plus référencés.

? Quelle visibilité rend un membre accessible dans la classe et ses classes filles seulement ?
- private
- public
+ protected
- static
> protected sert surtout avec l'héritage.
```
