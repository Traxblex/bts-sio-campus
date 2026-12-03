---
title: Probabilités et statistiques
summary: Dénombrement, probabilités conditionnelles, loi binomiale, espérance et statistiques descriptives.
level: intermediaire
---
## Vocabulaire

- **Univers** Ω : ensemble des issues possibles.
- **Événement** : partie de Ω.
- En cas d'**équiprobabilité** : P(A) = nombre d'issues favorables / nombre d'issues possibles.

Propriétés : 0 ≤ P(A) ≤ 1, P(Ā) = 1 − P(A), P(A ∪ B) = P(A) + P(B) − P(A ∩ B).

## Dénombrement

| Situation | Formule | Exemple |
|---|---|---|
| Liste ordonnée avec répétition | nᵏ | mots de passe de 4 chiffres : 10⁴ = 10 000 |
| Arrangement (ordre, sans répétition) | n! / (n − k)! | podium de 3 parmi 10 : 720 |
| Combinaison (sans ordre) | C(n, k) = n! / (k! (n − k)!) | 3 délégués parmi 30 : 4 060 |

> **Exemple** : un mot de passe de 8 caractères parmi 62 (a-z, A-Z, 0-9) offre 62⁸ ≈ 2,2 × 10¹⁴ combinaisons. D'où l'intérêt des mots de passe longs !

## Probabilités conditionnelles

P(B sachant A) = P(A ∩ B) / P(A).

On utilise souvent un **arbre pondéré** : la somme des branches issues d'un même nœud vaut 1, et on multiplie le long d'un chemin.

> **Exemple** : 2 % des mails reçus sont des virus. Un antivirus détecte 95 % des virus, et signale à tort 3 % des mails sains.
> P(alerte) = 0,02 × 0,95 + 0,98 × 0,03 = 0,0484.
> P(virus sachant alerte) = 0,019 / 0,0484 ≈ 0,39. Seulement 39 % des alertes correspondent à un virus.

**Indépendance** : A et B sont indépendants si P(A ∩ B) = P(A) × P(B).

## Variable aléatoire et loi binomiale

On répète **n fois de façon indépendante** une épreuve à deux issues (succès de probabilité p). X = nombre de succès suit la loi **B(n, p)** :

- P(X = k) = C(n, k) × pᵏ × (1 − p)^(n − k)
- Espérance E(X) = n × p
- Écart-type σ = √(n × p × (1 − p))

> **Exemple** : un serveur tombe en panne avec une probabilité 0,01 par jour. Sur 30 jours, X ~ B(30 ; 0,01). P(aucune panne) = 0,99³⁰ ≈ 0,74.

## Statistiques descriptives

| Indicateur | Définition |
|---|---|
| Moyenne | somme des valeurs / effectif |
| Médiane | valeur qui partage la série ordonnée en deux moitiés |
| Quartiles Q1, Q3 | 25 % / 75 % des valeurs sont en dessous |
| Étendue | max − min |
| Écart-type | dispersion autour de la moyenne |

> **Astuce** : la médiane est moins sensible aux valeurs extrêmes que la moyenne (ex. : salaires).

## Exercices

1. Combien de codes PIN à 4 chiffres tous différents existe-t-il ?
2. Dans une promo de 24 étudiants (15 SLAM, 9 SISR), on tire 2 étudiants au hasard. Probabilité qu'ils soient tous les deux SISR ?
3. Un QCM a 10 questions à 4 choix. On répond au hasard. Probabilité d'avoir au moins 5 bonnes réponses ?

## QCM

```qcm
? Combien de mots de passe de 4 chiffres (répétitions autorisées) existe-t-il ?
- 40
- 5 040
+ 10 000
- 24
> 10 possibilités pour chacun des 4 chiffres : 10⁴.

? Comment calcule-t-on P(B sachant A) ?
+ P(A ∩ B) / P(A)
- P(A) × P(B)
- P(A) + P(B)
- P(A ∪ B) / P(B)
> C'est la définition de la probabilité conditionnelle.

? Quelle est l'espérance d'une variable X qui suit la loi binomiale B(20 ; 0,1) ?
- 0,1
+ 2
- 20
- 10
> E(X) = n × p = 20 × 0,1.

? Quel indicateur est le moins sensible aux valeurs extrêmes ?
- La moyenne
+ La médiane
- L'étendue
- Le maximum
> Un salaire très élevé fait monter la moyenne mais pas la médiane.

? Combien de façons de choisir 3 délégués (sans ordre) parmi 30 étudiants ?
- 90
- 24 360
+ 4 060
- 27 000
> C(30, 3) = 30 × 29 × 28 / 6 = 4 060.
```
