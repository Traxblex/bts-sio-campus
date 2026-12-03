---
title: Maths BTS SIO — exercices corrigés
summary: Exercices corrigés de type examen sur la numération, la logique, les suites, les matrices, les graphes et les probabilités.
level: intermediaire
---
## Exercice 1 — Numération et réseau

**Énoncé** : une machine a l'adresse 10.12.200.77/21.

1. Écris le troisième octet en binaire.
2. Détermine l'adresse du réseau, l'adresse de diffusion et le nombre d'hôtes.

**Correction**

1. 200 = 128 + 64 + 8 = **1100 1000**.
2. /21 → masque 255.255.248.0 (248 = 1111 1000). Troisième octet : 1100 1000 ET 1111 1000 = 1100 1000 = 200.
   - Réseau : **10.12.200.0**
   - Le bloc fait 8 valeurs sur le 3ᵉ octet (256 − 248) : 200 à 207. Diffusion : **10.12.207.255**
   - Hôtes : 2¹¹ − 2 = **2 046**.

## Exercice 2 — Logique

**Énoncé** : un utilisateur peut accéder au serveur de fichiers s'il est administrateur (a), ou s'il est employé (e) connecté depuis le réseau interne (i) et que ce n'est pas la nuit (n). Les administrateurs sont aussi des employés.

1. Écris l'expression booléenne F.
2. Simplifie F sachant que a ⇒ e.

**Correction**

1. **F = a + e · i · n̄**
2. Le fait que a ⇒ e ne permet pas de supprimer de terme : F reste a + e · i · n̄. En revanche, si la règle devenait « administrateur, ou employé sur le réseau interne » (sans condition de nuit), on aurait F = a + e · i. Avec la table de vérité, on vérifie qu'aucun regroupement de Karnaugh supplémentaire n'est possible.

> **Méthode** : traduis phrase par phrase : « ou » → +, « et » → ·, « ne… pas » → barre.

## Exercice 3 — Suites

**Énoncé** : un hébergeur compte 2 000 clients en 2026. Chaque année, il perd 10 % de ses clients mais en gagne 400 nouveaux. On note u(n) le nombre de clients en 2026 + n.

1. Montre que u(n+1) = 0,9 u(n) + 400.
2. On pose v(n) = u(n) − 4000. Montre que v est géométrique.
3. Exprime u(n) en fonction de n et donne sa limite.

**Correction**

1. Il reste 90 % des clients, soit 0,9 u(n), plus 400 nouveaux.
2. v(n+1) = u(n+1) − 4000 = 0,9 u(n) + 400 − 4000 = 0,9 u(n) − 3600 = 0,9 (u(n) − 4000) = 0,9 v(n). La suite v est géométrique de raison **0,9** et de premier terme v(0) = 2000 − 4000 = −2000.
3. v(n) = −2000 × 0,9ⁿ donc **u(n) = 4000 − 2000 × 0,9ⁿ**. Comme 0,9ⁿ tend vers 0, u(n) tend vers **4 000 clients**.

## Exercice 4 — Matrices

**Énoncé** : A = [[2, 1], [1, 1]]. Calcule A² et vérifie que A² − 3A + I = 0. Déduis-en l'inverse de A.

**Correction**

A² = [[2×2+1×1, 2×1+1×1], [1×2+1×1, 1×1+1×1]] = **[[5, 3], [3, 2]]**.

A² − 3A + I = [[5−6+1, 3−3+0], [3−3+0, 2−3+1]] = [[0, 0], [0, 0]], ce qui vérifie l'égalité.

Donc A² − 3A = −I, soit A(3I − A) = I : **A⁻¹ = 3I − A = [[1, −1], [−1, 2]]**.

## Exercice 5 — Graphes et plus court chemin

**Énoncé** : cinq routeurs R1 à R5. Coûts des liaisons : R1–R2 : 4, R1–R3 : 1, R3–R2 : 2, R2–R4 : 5, R3–R4 : 8, R4–R5 : 3, R2–R5 : 10. Trouve le chemin de coût minimal de R1 à R5 (Dijkstra).

**Correction**

| Étape | Sommet choisi | R2 | R3 | R4 | R5 |
|---|---|---|---|---|---|
| init | R1 (0) | 4 (R1) | 1 (R1) | ∞ | ∞ |
| 1 | R3 (1) | **3 (R3)** | – | 9 (R3) | ∞ |
| 2 | R2 (3) | – | – | **8 (R2)** | 13 (R2) |
| 3 | R4 (8) | – | – | – | **11 (R4)** |
| 4 | R5 (11) | | | | |

Chemin minimal : **R1 → R3 → R2 → R4 → R5**, coût **11**.

## Exercice 6 — Probabilités

**Énoncé** : 4 % des disques durs d'un lot sont défectueux. On teste 20 disques (tirages assimilés à des tirages avec remise). X = nombre de disques défectueux.

1. Quelle est la loi de X ?
2. Calcule P(X = 0) et P(X ≥ 1).
3. Combien de défectueux en moyenne ?

**Correction**

1. 20 répétitions indépendantes, succès « défectueux » de probabilité 0,04 : **X ~ B(20 ; 0,04)**.
2. P(X = 0) = 0,96²⁰ ≈ **0,442**. P(X ≥ 1) = 1 − 0,442 = **0,558**.
3. E(X) = 20 × 0,04 = **0,8** disque en moyenne.

## Exercice 7 — Arithmétique

**Énoncé** : montre que pour tout entier n, n³ − n est divisible par 6.

**Correction**

n³ − n = n(n² − 1) = (n − 1) n (n + 1) : c'est le produit de **trois entiers consécutifs**. Parmi eux, il y a forcément un multiple de 2 et un multiple de 3. Comme 2 et 3 sont premiers entre eux, le produit est divisible par **6**.

## Conseils pour l'épreuve

- Lis tout le sujet avant de commencer : les parties sont souvent indépendantes.
- Rédige les justifications (« d'après… », « donc… ») : la démarche rapporte des points même si le résultat est faux.
- Vérifie les ordres de grandeur (une probabilité est entre 0 et 1, un nombre d'hôtes est positif).
- Maîtrise ta calculatrice : puissances, loi binomiale, calcul matriciel.

## QCM

```qcm
? Combien d'hôtes utilisables dans un réseau /21 ?
- 2 048
+ 2 046
- 510
- 1 022
> 2^(32 − 21) − 2 = 2 046.

? La suite v(n) = −2000 × 0,9ⁿ tend vers…
+ 0
- −2000
- −∞
- 2000
> 0,9ⁿ tend vers 0 car 0 < 0,9 < 1.

? Si A² − 3A + I = 0, quelle est l'inverse de A ?
- A − 3I
+ 3I − A
- A²
- I − 3A
> A(3I − A) = 3A − A² = I.

? Dans l'algorithme de Dijkstra, quel sommet choisit-on à chaque étape ?
+ Le sommet non traité de plus petite distance provisoire
- Le sommet de plus grand degré
- Le sommet d'arrivée directement
- Un sommet au hasard
> C'est ce qui garantit que la distance trouvée est définitive.

? Pourquoi n³ − n est-il toujours divisible par 6 ?
+ C'est le produit de trois entiers consécutifs, qui contient un multiple de 2 et un multiple de 3
- Parce que n³ est toujours pair
- Parce que n est toujours premier
- Ce n'est vrai que pour n pair
> n³ − n = (n − 1) n (n + 1).
```
