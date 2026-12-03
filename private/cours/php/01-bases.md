---
title: Les bases de PHP
summary: Variables, types, conditions, boucles, tableaux et fonctions : tout ce qu'il faut pour écrire ses premiers scripts PHP.
level: debutant
---
## Qu'est-ce que PHP ?

PHP (*PHP: Hypertext Preprocessor*) est un langage **exécuté côté serveur**. Le navigateur ne voit jamais le code PHP : il reçoit uniquement le HTML produit par le script.

1. Le navigateur demande `index.php` au serveur (Apache dans MAMP/XAMPP).
2. Le serveur exécute le code PHP (avec accès à la base de données, aux fichiers…).
3. Le résultat (du HTML) est renvoyé au navigateur.

```php
<!DOCTYPE html>
<html>
<body>
  <h1>Bonjour <?php echo "le monde"; ?> !</h1>
  <p>Nous sommes le <?= date('d/m/Y') ?></p>
</body>
</html>
```

> **À retenir** : `<?= ... ?>` est un raccourci pour `<?php echo ...; ?>`. Chaque instruction PHP se termine par un point-virgule.

## Variables et types

Une variable commence toujours par `$`. PHP est **faiblement typé** : le type est déduit de la valeur.

```php
<?php
$prenom = "Inès";        // string
$age = 19;               // int
$moyenne = 14.5;         // float
$estInscrit = true;      // bool
$rien = null;            // null

echo "Je m'appelle $prenom et j'ai $age ans.";   // interpolation (guillemets doubles)
echo 'Je m\'appelle ' . $prenom;                  // concaténation avec le point
var_dump($moyenne);                               // float(14.5) — utile pour déboguer
```

| Opérateur | Rôle | Exemple |
|---|---|---|
| `.` | concaténation | `"a" . "b"` → `"ab"` |
| `==` | égalité de valeur | `"5" == 5` → `true` |
| `===` | égalité de valeur **et** de type | `"5" === 5` → `false` |
| `%` | modulo (reste) | `10 % 3` → `1` |
| `??` | valeur par défaut si null | `$_GET['p'] ?? 1` |

> **Piège** : utilise `===` par défaut. `==` fait des conversions surprenantes (`0 == "a"` était vrai avant PHP 8).

## Conditions

```php
<?php
$note = 12;

if ($note >= 16) {
    echo "Très bien";
} elseif ($note >= 10) {
    echo "Admis";
} else {
    echo "Ajourné";
}

// match (PHP 8) : plus strict et plus lisible que switch
$mention = match (true) {
    $note >= 16 => 'TB',
    $note >= 14 => 'B',
    $note >= 12 => 'AB',
    default => 'Aucune',
};
```

## Boucles

```php
<?php
for ($i = 1; $i <= 5; $i++) {
    echo "Ligne $i<br>";
}

$n = 10;
while ($n > 0) {
    $n -= 3;
}

$langages = ['PHP', 'Java', 'JavaScript'];
foreach ($langages as $index => $langage) {
    echo "$index : $langage<br>";
}
```

## Tableaux

PHP possède deux sortes de tableaux : **indexés** (clés numériques) et **associatifs** (clés texte).

```php
<?php
$notes = [12, 15, 9];                 // indexé
$notes[] = 17;                        // ajout en fin
echo count($notes);                   // 4

$etudiant = [                         // associatif
    'nom' => 'Martin',
    'option' => 'SLAM',
    'notes' => [12, 15, 9],
];
echo $etudiant['nom'];
echo array_sum($etudiant['notes']) / count($etudiant['notes']); // moyenne
```

Fonctions utiles : `count`, `in_array`, `array_key_exists`, `sort`, `array_map`, `array_filter`, `implode`, `explode`.

## Fonctions

```php
<?php
function moyenne(array $notes): float
{
    if (count($notes) === 0) {
        return 0;
    }
    return array_sum($notes) / count($notes);
}

echo round(moyenne([12, 15, 9]), 2); // 12
```

> **Astuce** : typer les paramètres (`array $notes`) et le retour (`: float`) évite beaucoup de bugs. Ajoute `declare(strict_types=1);` en haut du fichier pour un typage strict.

## Inclure des fichiers

```php
<?php
require 'config.php';       // erreur fatale si absent
require_once 'functions.php'; // n'inclut qu'une seule fois
include 'header.php';       // seulement un avertissement si absent
```

## Exercice

1. Écris une fonction `mention(float $moyenne): string` qui retourne la mention au BTS.
2. Crée un tableau associatif de 5 étudiants (nom ⇒ moyenne) et affiche-les dans un tableau HTML trié par moyenne décroissante (`arsort`).
3. Affiche le nombre d'étudiants admis (moyenne ≥ 10).

## QCM

```qcm
? Où s'exécute le code PHP ?
- Dans le navigateur du visiteur
+ Sur le serveur web
- Dans la base de données
- Dans le pare-feu
> Le navigateur ne reçoit que le HTML produit par le script PHP.

? Que vaut `"5" === 5` en PHP ?
- true
+ false
- null
- Une erreur
> `===` compare la valeur ET le type : une chaîne n'est pas un entier.

? Quel opérateur concatène deux chaînes en PHP ?
- +
+ . (le point)
- &
- ,
> En PHP, `"Bonjour " . $prenom` assemble les deux chaînes.

? Que renvoie `$_GET['page'] ?? 1` si le paramètre page est absent ?
- null
- Une erreur « Undefined index »
+ 1
- false
> L'opérateur `??` renvoie la valeur de droite si celle de gauche n'existe pas ou vaut null.

? Quelle boucle est la plus adaptée pour parcourir un tableau associatif ?
- while
+ foreach
- do…while
- switch
> `foreach ($tableau as $cle => $valeur)` donne directement chaque clé et chaque valeur.
```
