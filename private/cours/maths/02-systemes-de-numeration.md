---
title: Chapitre II : les systèmes de numération
summary: Bases 10, 2 et 16, conversions par divisions successives et par puissances, passage direct entre binaire et hexadécimal par paquets de 4 bits.
level: debutant
---
## Définition

Un système de numération se définit par deux éléments :

1. la **base** du système ;
2. les **symboles** utilisés pour écrire les nombres.

| Système | Base | Symboles | Nombre de symboles |
|---|---|---|---|
| Décimal | 10 | 0, 1, 2, 3, 4, 5, 6, 7, 8, 9 | 10 |
| Binaire | 2 | 0, 1 | 2 |
| Hexadécimal | 16 | 0 à 9, puis A, B, C, D, E, F | 16 |

En hexadécimal, les lettres valent : **A = 10, B = 11, C = 12, D = 13, E = 14, F = 15**.

On écrit la base en indice pour éviter toute confusion : 230₁₀, 11100110₂, 2D3₁₆.

## Décimal vers binaire

**Méthode** : on divise successivement par 2 jusqu'à obtenir un quotient nul, puis on lit les restes **de bas en haut**.

Exemple : convertir 230₁₀ en base 2.

```text
230 ÷ 2 = 115   reste 0
115 ÷ 2 =  57   reste 1
 57 ÷ 2 =  28   reste 1
 28 ÷ 2 =  14   reste 0
 14 ÷ 2 =   7   reste 0
  7 ÷ 2 =   3   reste 1
  3 ÷ 2 =   1   reste 1
  1 ÷ 2 =   0   reste 1

Lecture de bas en haut : 230₁₀ = 11100110₂
```

## Binaire vers décimal

**Méthode** : on multiplie chaque chiffre par la puissance de 2 de sa position (la position 0 est à droite), puis on additionne.

| Position | 7 | 6 | 5 | 4 | 3 | 2 | 1 | 0 |
|---|---|---|---|---|---|---|---|---|
| Puissance | 2⁷ | 2⁶ | 2⁵ | 2⁴ | 2³ | 2² | 2¹ | 2⁰ |
| Valeur | 128 | 64 | 32 | 16 | 8 | 4 | 2 | 1 |

Exemple : `110011₂ = 1×2⁵ + 1×2⁴ + 0×2³ + 0×2² + 1×2¹ + 1×2⁰ = 32 + 16 + 2 + 1 = 51₁₀`

## Décimal vers hexadécimal

**Méthode** : divisions successives par 16, lecture des restes de bas en haut. Un reste entre 10 et 15 s'écrit avec sa lettre.

Exemple : convertir 723₁₀ en base 16.

```text
723 ÷ 16 = 45   reste 3
 45 ÷ 16 =  2   reste 13  (D)
  2 ÷ 16 =  0   reste 2

Lecture de bas en haut : 723₁₀ = 2D3₁₆
```

## Hexadécimal vers décimal

**Méthode** : on multiplie chaque chiffre par la puissance de 16 de sa position.

Exemple : `13D₁₆ = 1×16² + 3×16¹ + 13×16⁰ = 256 + 48 + 13 = 317₁₀`

> **Astuce** : vérifie une conversion en faisant le chemin inverse. 2D3₁₆ = 2×256 + 13×16 + 3 = 512 + 208 + 3 = 723.

## Binaire et hexadécimal

Un chiffre hexadécimal correspond exactement à **4 bits**. La table suivante est à connaître.

| Binaire | Hexadécimal | Décimal |
|---|---|---|
| 0000 | 0 | 0 |
| 0001 | 1 | 1 |
| 0010 | 2 | 2 |
| 0011 | 3 | 3 |
| 0100 | 4 | 4 |
| 0101 | 5 | 5 |
| 0110 | 6 | 6 |
| 0111 | 7 | 7 |
| 1000 | 8 | 8 |
| 1001 | 9 | 9 |
| 1010 | A | 10 |
| 1011 | B | 11 |
| 1100 | C | 12 |
| 1101 | D | 13 |
| 1110 | E | 14 |
| 1111 | F | 15 |

### Binaire vers hexadécimal

On découpe le nombre binaire en paquets de 4 bits **en partant de la droite**, on complète à gauche avec des 0, puis on remplace chaque paquet par son chiffre hexadécimal.

```text
1011100₂     = 0101 1100           = 5C₁₆
10101011110₂ = 0101 0101 1110      = 55E₁₆
```

### Hexadécimal vers binaire

On remplace chaque chiffre hexadécimal par ses 4 bits.

```text
70EC₁₆ = 0111 0000 1110 1100₂
8BA₁₆  = 1000 1011 1010₂
```

## Récapitulatif des méthodes

| Conversion | Méthode |
|---|---|
| Décimal vers binaire | Divisions successives par 2 |
| Binaire vers décimal | Somme des puissances de 2 |
| Décimal vers hexadécimal | Divisions successives par 16 |
| Hexadécimal vers décimal | Somme des puissances de 16 |
| Binaire et hexadécimal | Table de correspondance, paquets de 4 bits |

> **À retenir** : pour passer du décimal à une autre base on **divise**, pour revenir au décimal on **multiplie** par les puissances de la base.

## Exercices

1. Convertis 156₁₀ en binaire, puis en hexadécimal.
2. Convertis 1101101₂ en décimal.
3. Convertis 3AF₁₆ en décimal.
4. Convertis 11110010101₂ en hexadécimal sans passer par le décimal.
5. Convertis C4₁₆ en binaire.

## QCM

```qcm
? Quels symboles utilise la base 16 ?
- 0 à 16
- 0 à 9 seulement
+ 0 à 9, puis A à F
- A à P
> Il faut 16 symboles : les 10 chiffres et 6 lettres.

? Quelle est l'écriture binaire de 230₁₀ ?
- 11100111
+ 11100110
- 11011110
- 10100110
> Divisions successives par 2 : 128 + 64 + 32 + 4 + 2 = 230.

? Combien vaut 110011₂ en décimal ?
- 49
+ 51
- 57
- 35
> 32 + 16 + 2 + 1 = 51.

? Combien vaut 13D₁₆ en décimal ?
- 313
+ 317
- 213
- 1313
> 1×256 + 3×16 + 13 = 317.

? Quelle est l'écriture hexadécimale de 723₁₀ ?
+ 2D3
- 2C3
- 3D2
- 723
> 723 = 45 × 16 + 3 et 45 = 2 × 16 + 13 (D).

? Combien de bits représente un chiffre hexadécimal ?
- 2
+ 4
- 8
- 16
> De 0000 (0) à 1111 (F).

? Que vaut 1011100₂ en hexadécimal ?
- B8
- 5E
+ 5C
- 9C
> On découpe depuis la droite : 0101 1100, soit 5 et C.

? Pour convertir un nombre décimal en binaire, on utilise :
+ des divisions successives par 2
- des multiplications par 2
- des divisions successives par 10
- la table des puissances de 16
> On lit ensuite les restes de bas en haut.
```
