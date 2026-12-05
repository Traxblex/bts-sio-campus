---
title: Les bases de PHP et les formulaires
summary: Syntaxe de PHP, variables sans type déclaré, affichage, récupération d'un formulaire avec $_POST, conditions, boucles, fonctions et tableaux, avec les exercices du rectangle, du temps, du cinéma et des nombres parfaits.
level: debutant
---
## Un langage côté serveur

PHP s'exécute **sur le serveur** (Apache dans MAMP, XAMPP ou WAMP). Le navigateur ne reçoit que le HTML produit par le script : il ne voit jamais le code PHP.

Le code PHP s'écrit entre les balises `<?php` et `?>`, au milieu du HTML :

```php
<!DOCTYPE html>
<html>
<body>
    <h1>Bonjour</h1>
    <?php
        echo "Nous sommes le " . date("d/m/Y");
    ?>
</body>
</html>
```

## Les variables

- Une variable commence par `$` : `$prix`, `$nom`.
- Elle n'a **pas de type déclaré** : son type dépend de la valeur qu'on lui affecte.
- `gettype($x)` ou `var_dump($x)` affichent son type.

```php
<?php
$age = 19;              // int
$prix = 12.5;           // float
$ville = "Paris";       // string
$admis = true;          // bool
var_dump($prix);        // float(12.5)
```

| Opération | PHP |
|---|---|
| Concaténer deux chaînes | `"Bonjour " . $nom` |
| Afficher | `echo`, `print` ou `printf("%.2f", $prix)` |
| Affecter | `$x = 5;` |
| Comparer | `==` (valeur), `===` (valeur et type), `!=`, `<`, `>=` |
| Logique | `&&` pour ET, `!` pour NON |

Le OU logique s'écrit `||`.

Dans une chaîne entre guillemets doubles, les variables sont remplacées par leur valeur : `"Tu as $age ans"`. Entre apostrophes, non.

## Récupérer un formulaire

En PHP, la **saisie** passe par un formulaire HTML. Avec `method="post"`, les valeurs arrivent dans le tableau `$_POST`, indexé par l'attribut `name` des champs.

```php
<form method="post">
    Longueur : <input type="number" step="any" name="lg" required><br>
    Largeur : <input type="number" step="any" name="lr" required><br>
    <input type="submit" name="valider" value="Calculer">
</form>

<?php
if (isset($_POST['valider'])) {
    $lg = floatval($_POST['lg']);
    $lr = floatval($_POST['lr']);
    $s = $lg * $lr;
    $p = 2 * ($lg + $lr);
    printf("Surface : %.2f<br>Périmètre : %.2f", $s, $p);
}
?>
```

- `isset($_POST['valider'])` vérifie que le formulaire a été envoyé. Sans ce test, le calcul s'exécuterait au premier affichage de la page, avec des champs vides.
- Tout ce qui vient de `$_POST` est une **chaîne**. `intval()` et `floatval()` la convertissent en nombre.

> **Attention** : ne jamais réafficher une saisie sans la protéger. `echo $_POST['nom'];` permet à un utilisateur d'injecter du HTML ou du JavaScript dans la page (faille XSS). On écrit `echo htmlspecialchars($_POST['nom']);`.

## Conditions et boucles

La syntaxe est celle du C :

```php
<?php
if ($moyenne >= 10) {
    echo "Admis";
} elseif ($moyenne >= 8) {
    echo "Oral de rattrapage";
} else {
    echo "Recalé";
}

switch ($jour) {
    case 6: case 7: echo "Week-end"; break;
    default: echo "Semaine"; break;
}

for ($i = 1; $i <= 10; $i++) {
    echo "$nb x $i = " . ($nb * $i) . "<br>";
}
```

## Exercice corrigé : convertir un temps en secondes

```php
<?php
if (isset($_POST['valider'])) {
    $h = intval($_POST['h']);
    $m = intval($_POST['m']);
    $s = intval($_POST['s']);
    $total = $h * 3600 + $m * 60 + $s;
    echo "Total : $total secondes";
}
```

## Les fonctions

```php
<?php
function sommeDiviseurs($nb) {
    $somme = 0;
    for ($div = 1; $div < $nb; $div++) {
        if ($nb % $div == 0) {
            $somme += $div;
        }
    }
    return $somme;
}

function listerParfaits($b1, $b2) {
    for ($nb = max(2, $b1); $nb <= $b2; $nb++) {
        if (sommeDiviseurs($nb) == $nb) {
            echo "$nb est un nombre parfait<br>";
        }
    }
}

if (isset($_POST['rechercher'])) {
    listerParfaits(intval($_POST['a']), intval($_POST['b']));
}
```

> **Piège** : en PHP, chaque variable s'écrit avec `$`. L'appel `listerParfaits(a, b)` sans les `$` ne passe pas les valeurs des variables : PHP cherche des constantes `a` et `b` et lève une erreur.

## Les tableaux

```php
<?php
$notes = array(12, 15, 9);          // ou [12, 15, 9]
$notes[] = 17;                      // ajout à la fin
echo count($notes);                 // 4

foreach ($notes as $note) {
    echo $note . " ";
}

// tableau associatif : des clés au lieu d'indices
$etudiant = array("nom" => "Martin", "prenom" => "Léa", "montant" => 6500);
echo $etudiant["nom"];

foreach ($etudiant as $cle => $valeur) {
    echo "$cle : $valeur<br>";
}
```

## Exercices

1. Écris la page du prix TTC : prix HT, quantité et taux de TVA saisis dans un formulaire.
2. Écris la page du prix de cinéma (tarif de base, âge, numéro du jour) avec un `switch`.
3. Écris la page de l'équation du second degré. Utilise `sqrt()` pour la racine carrée.
4. Saisis une liste de notes séparées par des virgules dans un seul champ, découpe-la avec `explode(",", $texte)` et affiche la moyenne, la plus petite et la plus grande note.

## QCM

```qcm
? Où le code PHP est-il exécuté ?
- Dans le navigateur
+ Sur le serveur
- Dans la base de données
- Sur le serveur DNS
> Le navigateur ne reçoit que le HTML produit par le script.

? Comment récupère-t-on le champ name="email" d'un formulaire envoyé en POST ?
- $email
- $_GET['email']
+ $_POST['email']
- $POST.email
> $_POST est un tableau associatif indexé par les attributs name.

? À quoi sert isset($_POST['valider']) ?
+ À vérifier que le formulaire a été envoyé
- À valider le format des champs
- À vider le formulaire
- À créer la variable valider
> Sans ce test, le traitement s'exécuterait au premier affichage de la page.

? Quel opérateur concatène deux chaînes en PHP ?
- +
+ .
- &
- ,
> "Bonjour " . $nom.

? Quel est le type des valeurs reçues dans $_POST ?
- int
- float
+ string
- Cela dépend du champ
> Il faut les convertir avec intval() ou floatval().

? Quelle fonction protège l'affichage d'une saisie contre l'injection de HTML ?
- strip()
- trim()
+ htmlspecialchars()
- intval()
> Elle transforme < et > en entités HTML.

? Comment parcourt-on toutes les valeurs d'un tableau en PHP ?
- for each $t in $note
+ foreach ($t as $note)
- while ($t)
- loop ($t)
> foreach ($tableau as $cle => $valeur) donne aussi les clés.
```
