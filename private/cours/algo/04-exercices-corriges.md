---
title: Algorithmique — exercices corrigés
summary: Dix exercices classiques avec leur correction en pseudo-code et en PHP / JavaScript : chaînes, tableaux, recherche, tri, récursivité.
level: intermediaire
---
## Comment s'entraîner ?

1. Lis l'énoncé et écris **un exemple** à la main (entrée → sortie attendue).
2. Écris l'algorithme en pseudo-code.
3. Fais une **trace** avec ton exemple.
4. Seulement ensuite, regarde la correction.

## Exercice 1 — Maximum et position

**Énoncé** : trouver la plus grande valeur d'un tableau et sa position.

```php
function maximum(array $t): array
{
    $pos = 0;
    for ($i = 1; $i < count($t); $i++) {
        if ($t[$i] > $t[$pos]) {
            $pos = $i;
        }
    }
    return ['max' => $t[$pos], 'position' => $pos];
}
// maximum([4, 9, 2, 9]) → max 9, position 1
```

## Exercice 2 — Compter les voyelles

```javascript
function compterVoyelles(mot) {
  let n = 0;
  for (const c of mot.toLowerCase()) {
    if ("aeiouy".includes(c)) n++;
  }
  return n;
}
// compterVoyelles("Algorithme") → 4
```

## Exercice 3 — Palindrome

**Énoncé** : un mot se lit-il de la même façon dans les deux sens ?

```text
FONCTION palindrome(m : chaîne) : booléen
    i ← 0
    j ← longueur(m) - 1
    TANT QUE i < j FAIRE
        SI m[i] <> m[j] ALORS RETOURNER FAUX
        i ← i + 1
        j ← j - 1
    FIN TANT QUE
    RETOURNER VRAI
FIN
```

Complexité : O(n), on ne parcourt que la moitié du mot.

## Exercice 4 — Nombre premier

```php
function estPremier(int $n): bool
{
    if ($n < 2) return false;
    for ($d = 2; $d * $d <= $n; $d++) {    // inutile d'aller au-delà de √n
        if ($n % $d === 0) return false;
    }
    return true;
}
```

> **Astuce** : si n a un diviseur supérieur à √n, il en a forcément un inférieur. Tester jusqu'à √n suffit.

## Exercice 5 — Supprimer les doublons d'un tableau trié

```javascript
function dedoublonner(t) {
  const res = [];
  for (let i = 0; i < t.length; i++) {
    if (i === 0 || t[i] !== t[i - 1]) res.push(t[i]);
  }
  return res;
}
// dedoublonner([1, 1, 2, 3, 3, 3, 5]) → [1, 2, 3, 5]
```

## Exercice 6 — Fusion de deux tableaux triés

**Énoncé** : fusionner deux tableaux triés en un seul tableau trié, en O(n).

```php
function fusion(array $a, array $b): array
{
    $res = [];
    $i = $j = 0;
    while ($i < count($a) && $j < count($b)) {
        $res[] = $a[$i] <= $b[$j] ? $a[$i++] : $b[$j++];
    }
    while ($i < count($a)) $res[] = $a[$i++];
    while ($j < count($b)) $res[] = $b[$j++];
    return $res;
}
// fusion([1, 4, 7], [2, 3, 9]) → [1, 2, 3, 4, 7, 9]
```

C'est le cœur du **tri fusion** (O(n log n)).

## Exercice 7 — Conversion décimal → binaire

```text
FONCTION versBinaire(n : entier) : chaîne
    SI n = 0 ALORS RETOURNER "0"
    res ← ""
    TANT QUE n > 0 FAIRE
        res ← (n MOD 2) & res      // & = concaténation
        n ← n DIV 2
    FIN TANT QUE
    RETOURNER res
FIN
```

## Exercice 8 — Puissance rapide (récursivité)

```javascript
function puissance(x, n) {
  if (n === 0) return 1;
  const moitie = puissance(x, Math.floor(n / 2));
  return n % 2 === 0 ? moitie * moitie : moitie * moitie * x;
}
// puissance(2, 10) → 1024, en 4 appels au lieu de 10 multiplications
```

## Exercice 9 — Mot de passe robuste

**Énoncé** : un mot de passe est valide s'il fait au moins 12 caractères et contient une minuscule, une majuscule, un chiffre et un caractère spécial.

```php
function motDePasseValide(string $mdp): bool
{
    $min = $maj = $chiffre = $special = false;
    foreach (str_split($mdp) as $c) {
        if (ctype_lower($c)) $min = true;
        elseif (ctype_upper($c)) $maj = true;
        elseif (ctype_digit($c)) $chiffre = true;
        else $special = true;
    }
    return strlen($mdp) >= 12 && $min && $maj && $chiffre && $special;
}
```

## Exercice 10 — Rendu de monnaie (algorithme glouton)

**Énoncé** : rendre une somme avec le moins de pièces et billets possible (500, 200, 100, 50, 20, 10, 5, 2, 1).

```javascript
function rendreMonnaie(somme) {
  const valeurs = [500, 200, 100, 50, 20, 10, 5, 2, 1];
  const rendu = {};
  for (const v of valeurs) {
    const nb = Math.floor(somme / v);
    if (nb > 0) {
      rendu[v] = nb;
      somme -= nb * v;
    }
  }
  return rendu;
}
// rendreMonnaie(378) → {200: 1, 100: 1, 50: 1, 20: 1, 5: 1, 2: 1, 1: 1}
```

> **À retenir** : un algorithme **glouton** fait à chaque étape le choix qui paraît le meilleur. Il est optimal pour le système de pièces européen, mais pas pour n'importe quel système.

## Pour s'entraîner davantage

- Écrire le tri par insertion et le tester sur un tableau déjà trié, puis inversé : que remarques-tu sur le nombre d'opérations ?
- Calculer le PGCD de deux nombres (algorithme d'Euclide, voir le cours de maths d'arithmétique).
- Chercher un mot dans un texte sans utiliser de fonction toute faite.

## QCM

```qcm
? Pourquoi suffit-il de tester les diviseurs jusqu'à √n pour savoir si n est premier ?
+ Si n a un diviseur supérieur à √n, il en a forcément un inférieur
- Parce que les grands nombres ne sont jamais premiers
- Parce que √n est toujours premier
- C'est faux, il faut aller jusqu'à n
> Si n = a × b avec a > √n, alors b < √n.

? Quelle est la complexité de la fusion de deux tableaux triés de tailles n et m ?
- O(n × m)
+ O(n + m)
- O(log n)
- O(1)
> Chaque élément n'est examiné qu'une fois.

? Qu'est-ce qu'un algorithme glouton ?
- Un algorithme qui utilise beaucoup de mémoire
+ Un algorithme qui fait à chaque étape le choix qui semble le meilleur sur le moment
- Un algorithme récursif
- Un algorithme de tri
> Exemple : rendre d'abord le plus gros billet possible pour le rendu de monnaie.

? Combien d'appels fait la puissance rapide pour calculer 2¹⁰ (environ) ?
- 10
+ 4 à 5
- 100
- 1
> On divise l'exposant par 2 à chaque appel : 10 → 5 → 2 → 1 → 0.

? Comment vérifier qu'un mot est un palindrome de façon efficace ?
+ Comparer les caractères deux à deux depuis les extrémités jusqu'au milieu
- Trier les lettres du mot
- Compter les voyelles
- Le convertir en binaire
> On s'arrête dès qu'une différence est trouvée : au plus n/2 comparaisons.
```
