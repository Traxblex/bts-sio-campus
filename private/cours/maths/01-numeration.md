---
title: Numération : binaire, hexadécimal et calcul en base 2
summary: Passer d'une base à l'autre (10, 2, 16), additionner en binaire et comprendre les adresses IP et masques de sous-réseau.
level: debutant
---
## Le principe des bases

En base 10, `347 = 3 × 10² + 4 × 10¹ + 7 × 10⁰`. Chaque position est une puissance de la base.

- **Base 2 (binaire)** : chiffres 0 et 1. C'est le langage des circuits électroniques.
- **Base 16 (hexadécimal)** : chiffres 0 à 9 puis A (10), B (11), C (12), D (13), E (14), F (15).

| Puissance de 2 | 2⁷ | 2⁶ | 2⁵ | 2⁴ | 2³ | 2² | 2¹ | 2⁰ |
|---|---|---|---|---|---|---|---|---|
| Valeur | 128 | 64 | 32 | 16 | 8 | 4 | 2 | 1 |

## Binaire → décimal

On additionne les puissances de 2 là où il y a un 1.

`1011 0110₂ = 128 + 32 + 16 + 4 + 2 = 182`

## Décimal → binaire

**Méthode des divisions successives par 2** : on lit les restes de bas en haut.

```text
45 ÷ 2 = 22 reste 1
22 ÷ 2 = 11 reste 0
11 ÷ 2 =  5 reste 1
 5 ÷ 2 =  2 reste 1
 2 ÷ 2 =  1 reste 0
 1 ÷ 2 =  0 reste 1
→ 45 = 101101₂
```

> **Méthode** : ou bien on soustrait la plus grande puissance de 2 possible : 45 = 32 + 8 + 4 + 1 → 0010 1101.

## Hexadécimal

Un chiffre hexadécimal correspond exactement à **4 bits** (un quartet). On découpe donc le binaire par paquets de 4.

| Hex | Binaire | Hex | Binaire |
|---|---|---|---|
| 0 | 0000 | 8 | 1000 |
| 1 | 0001 | 9 | 1001 |
| 2 | 0010 | A | 1010 |
| 3 | 0011 | B | 1011 |
| 4 | 0100 | C | 1100 |
| 5 | 0101 | D | 1101 |
| 6 | 0110 | E | 1110 |
| 7 | 0111 | F | 1111 |

`1011 0110₂ = B6₁₆` et `2F₁₆ = 2 × 16 + 15 = 47`.

On le retrouve partout : couleurs CSS (`#FF8800`), adresses MAC (`00:1A:2B:3C:4D:5E`), IPv6.

## Addition binaire

```text
  1 1 1        (retenues)
  0 1 1 0 1   (13)
+ 0 0 1 1 1   ( 7)
-----------
  1 0 1 0 0   (20)
```

Règles : 0+0=0, 0+1=1, 1+1=10 (0 et je retiens 1), 1+1+1=11.

## Application réseau : adresse IP et masque

Une adresse IPv4 = 4 octets, soit 32 bits. Exemple : `192.168.10.37 /24`.

- Masque /24 = 24 bits à 1 = `255.255.255.0`.
- **Adresse réseau** = IP **ET logique** masque, bit à bit.

```text
IP      : 11000000.10101000.00001010.00100101   (192.168.10.37)
Masque  : 11111111.11111111.11111111.00000000   (255.255.255.0)
ET      : 11000000.10101000.00001010.00000000   (192.168.10.0)
```

- Nombre d'hôtes possibles : 2^(32 − 24) − 2 = 254 (on retire l'adresse réseau et le broadcast).
- Broadcast : 192.168.10.255.

> **Exemple** : avec /26, masque = 255.255.255.192 → 2⁶ − 2 = 62 hôtes par sous-réseau.

## Exercices

1. Convertis 200 et 99 en binaire puis en hexadécimal.
2. Convertis `0x3E8` en décimal.
3. Calcule `101101₂ + 11011₂`.
4. Pour `172.16.45.130 /27`, donne l'adresse réseau, le broadcast et le nombre d'hôtes.

## QCM

```qcm
? Quelle est l'écriture binaire de 45 ?
- 101011
+ 101101
- 110101
- 100111
> 45 = 32 + 8 + 4 + 1.

? Combien de bits représente un chiffre hexadécimal ?
- 2
+ 4
- 8
- 16
> Un quartet (4 bits) va de 0000 (0) à 1111 (F).

? Que vaut 2F en hexadécimal, en décimal ?
- 32
+ 47
- 215
- 29
> 2 × 16 + 15 = 47.

? Quel masque correspond à /26 ?
- 255.255.255.0
- 255.255.255.128
+ 255.255.255.192
- 255.255.255.224
> 26 bits à 1 : le dernier octet vaut 11000000 = 192.

? Quelle opération logique entre l'adresse IP et le masque donne l'adresse réseau ?
+ ET (AND) bit à bit
- OU (OR) bit à bit
- OU exclusif (XOR)
- Addition
> Les bits de la partie hôte sont mis à 0.
```
