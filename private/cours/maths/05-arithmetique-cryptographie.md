---
title: Arithmétique et cryptographie
summary: Divisibilité, division euclidienne, PGCD et algorithme d'Euclide, nombres premiers, congruences, puis chiffrement de César, affine et principe de RSA.
level: intermediaire
---
## Division euclidienne

Pour deux entiers a et b (b > 0), il existe un unique couple (q, r) tel que :

**a = b × q + r** avec **0 ≤ r < b**

q est le **quotient**, r le **reste**. En programmation : `intdiv(a, b)` / `a % b` en PHP, `a / b` et `a % b` en Java sur des `int`.

> **Exemple** : 47 = 5 × 9 + 2, donc 47 DIV 5 = 9 et 47 MOD 5 = 2.

> **Piège** : pour un nombre négatif, `-7 % 3` vaut `-1` en PHP, Java et JavaScript, alors qu'en mathématiques le reste est toujours positif (−7 = 3 × (−3) + 2, donc r = 2).

## Divisibilité et nombres premiers

- b **divise** a (noté b | a) si le reste de a par b est 0.
- Un entier p ≥ 2 est **premier** s'il n'a que deux diviseurs : 1 et lui-même. 2, 3, 5, 7, 11, 13, 17, 19, 23, 29…
- **Théorème fondamental** : tout entier ≥ 2 se décompose de façon unique en produit de nombres premiers. 360 = 2³ × 3² × 5.

Critères de divisibilité : par 2 (dernier chiffre pair), par 3 (somme des chiffres divisible par 3), par 5 (finit par 0 ou 5), par 9 (somme des chiffres divisible par 9).

## PGCD et algorithme d'Euclide

Le **PGCD** de a et b est le plus grand entier qui divise les deux.

Propriété : PGCD(a, b) = PGCD(b, r) où r est le reste de a par b. On répète jusqu'à un reste nul ; le PGCD est le **dernier reste non nul**.

```text
PGCD(252, 198) :
252 = 198 × 1 + 54
198 =  54 × 3 + 36
 54 =  36 × 1 + 18
 36 =  18 × 2 + 0     → PGCD = 18
```

```php
function pgcd(int $a, int $b): int
{
    while ($b !== 0) {
        [$a, $b] = [$b, $a % $b];
    }
    return $a;
}
```

- a et b sont **premiers entre eux** si PGCD(a, b) = 1.
- PPCM(a, b) = a × b / PGCD(a, b).

**Théorème de Bézout** : a et b sont premiers entre eux si et seulement s'il existe des entiers u et v tels que **a u + b v = 1**. L'algorithme d'Euclide « remonté » (étendu) permet de trouver u et v.

## Les congruences

a est **congru** à b modulo n, noté **a ≡ b [n]**, si a et b ont le même reste dans la division par n (autrement dit, n divise a − b).

> **Exemple** : 23 ≡ 2 [7] car 23 = 7 × 3 + 2. Les heures fonctionnent modulo 24 : 22 h + 5 h ≡ 3 h [24].

Propriétés : si a ≡ b [n] et c ≡ d [n], alors a + c ≡ b + d [n], a × c ≡ b × d [n] et aᵏ ≡ bᵏ [n].

Application : calculer le reste de 7¹⁰⁰ par 5. 7 ≡ 2 [5], 2⁴ = 16 ≡ 1 [5], donc 7¹⁰⁰ ≡ 2¹⁰⁰ = (2⁴)²⁵ ≡ 1 [5]. Le reste est 1.

## Les clés de contrôle

Les congruences servent à détecter les erreurs de saisie :

- **Clé RIB / IBAN** : le nombre formé doit être ≡ 1 [97].
- **Numéro de sécurité sociale** : clé = 97 − (numéro mod 97).
- **Code-barres EAN-13**, **numéro de carte bancaire** (algorithme de Luhn).

## Chiffrement de César

Chaque lettre (A = 0, …, Z = 25) est décalée de k positions : **y ≡ x + k [26]**. Déchiffrement : x ≡ y − k [26].

> **Exemple** : avec k = 3, « SIO » (18, 8, 14) devient (21, 11, 17) = « VLR ».

Faiblesse : seulement 25 clés possibles, on les essaie toutes (attaque par **force brute**).

## Chiffrement affine

**y ≡ a x + b [26]**, avec a premier avec 26 (sinon deux lettres auraient le même chiffré et on ne pourrait pas déchiffrer).

Pour déchiffrer, on cherche l'**inverse** de a modulo 26 : un entier a′ tel que a × a′ ≡ 1 [26]. Alors x ≡ a′ (y − b) [26].

> **Exemple** : a = 5, b = 8. Inverse de 5 modulo 26 : 5 × 21 = 105 = 4 × 26 + 1, donc a′ = 21. Chiffrer « E » (4) : 5 × 4 + 8 = 28 ≡ 2 → « C ».

Faiblesse : chaque lettre est toujours chiffrée de la même façon → **analyse des fréquences** (le E est la lettre la plus fréquente en français).

## Le principe de RSA (chiffrement asymétrique)

RSA repose sur une difficulté : multiplier deux grands nombres premiers est facile, mais retrouver ces facteurs à partir du produit est extrêmement long.

1. Choisir deux nombres premiers p et q ; calculer **n = p × q** et φ = (p − 1)(q − 1).
2. Choisir e premier avec φ : la **clé publique** est (n, e).
3. Calculer d, inverse de e modulo φ : la **clé privée** est (n, d).
4. Chiffrer un message m : **c ≡ mᵉ [n]**. Déchiffrer : **m ≡ cᵈ [n]**.

> **Exemple** (petits nombres) : p = 5, q = 11 → n = 55, φ = 40. e = 3 (premier avec 40). d = 27 car 3 × 27 = 81 ≡ 1 [40]. Chiffrer m = 2 : 2³ = 8 → c = 8. Déchiffrer : 8²⁷ mod 55 = 2, on retrouve bien le message.

En pratique, n fait au moins 2048 bits (plus de 600 chiffres). RSA est utilisé dans HTTPS (certificats), SSH, les signatures électroniques.

> **À retenir** : chiffrement **symétrique** (une même clé pour chiffrer et déchiffrer : AES) — rapide ; chiffrement **asymétrique** (clé publique / clé privée : RSA) — permet d'échanger une clé sans canal sûr. HTTPS combine les deux.

## Exercices

1. Calcule PGCD(1071, 462) avec l'algorithme d'Euclide.
2. Quel est le reste de 3²⁰²⁶ dans la division par 7 ?
3. Chiffre « BTS » avec le chiffrement affine a = 3, b = 5, puis déchiffre le résultat.
4. Pourquoi a = 13 n'est-il pas une clé valable pour un chiffrement affine ?
5. Avec p = 3, q = 11 et e = 7, calcule n, φ et d, puis chiffre m = 4.

## QCM

```qcm
? Quel est le PGCD de 252 et 198 ?
- 6
+ 18
- 36
- 54
> 252 = 198 + 54 ; 198 = 3 × 54 + 36 ; 54 = 36 + 18 ; 36 = 2 × 18 + 0.

? Que signifie 23 ≡ 2 [7] ?
+ 23 et 2 ont le même reste dans la division par 7
- 23 × 2 = 7
- 7 divise 23
- 23 est premier
> 23 = 7 × 3 + 2.

? Pourquoi, dans un chiffrement affine y ≡ ax + b [26], a doit-il être premier avec 26 ?
- Pour que le chiffrement soit plus rapide
+ Pour que a ait un inverse modulo 26 et que le déchiffrement soit possible
- Pour que le message soit plus long
- C'est seulement une convention
> Sinon, deux lettres différentes auraient le même chiffré.

? Sur quelle difficulté repose la sécurité de RSA ?
- Calculer un PGCD
+ Factoriser un très grand nombre en produit de deux nombres premiers
- Additionner de grands nombres
- Trouver un nombre pair
> Multiplier p et q est facile ; retrouver p et q à partir de n est extrêmement long.

? Quelle est la faiblesse principale du chiffrement de César ?
+ Il n'y a que 25 clés possibles : on peut toutes les essayer
- Il est trop lent
- Il nécessite un ordinateur quantique
- Il ne fonctionne qu'avec des chiffres
> C'est une attaque par force brute triviale.
```
