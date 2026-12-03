---
title: CSS : sélecteurs, boîte, Flexbox, Grid et responsive
summary: Mettre en forme une page : sélecteurs, modèle de boîte, positionnement avec Flexbox et Grid, variables et media queries.
level: debutant
---
## Lier une feuille de style

```html
<link rel="stylesheet" href="style.css">
```

```css
/* sélecteur { propriété: valeur; } */
h1 {
  color: #4f46e5;
  font-size: 2rem;
}
```

## Les sélecteurs

| Sélecteur | Cible |
|---|---|
| `p` | toutes les balises `<p>` |
| `.carte` | les éléments avec `class="carte"` |
| `#menu` | l'élément avec `id="menu"` (unique) |
| `nav a` | les `<a>` **à l'intérieur** d'un `<nav>` |
| `ul > li` | les `<li>` enfants directs |
| `a:hover` | lien survolé |
| `li:nth-child(2n)` | un `li` sur deux |
| `input[type="email"]` | attribut précis |

**Spécificité** : `#id` > `.classe` > `balise`. À spécificité égale, la dernière règle gagne.

## Le modèle de boîte

Chaque élément est une boîte : **contenu** → `padding` (marge intérieure) → `border` → `margin` (marge extérieure).

```css
* { box-sizing: border-box; }   /* width inclut padding et border */

.carte {
  width: 300px;
  padding: 1rem;
  border: 1px solid #ddd;
  border-radius: 12px;
  margin: 0 auto;          /* centre horizontalement un bloc */
}
```

## Unités

| Unité | Relative à |
|---|---|
| `px` | pixels (fixe) |
| `%` | l'élément parent |
| `rem` | la taille de police de la racine (souvent 16px) |
| `em` | la taille de police de l'élément |
| `vw` / `vh` | 1 % de la largeur / hauteur de la fenêtre |

## Flexbox (une dimension)

```css
.menu {
  display: flex;
  justify-content: space-between;  /* axe principal */
  align-items: center;             /* axe secondaire */
  gap: 1rem;
  flex-wrap: wrap;                 /* passe à la ligne si besoin */
}
.menu .logo { margin-right: auto; }
```

Idéal pour : barres de navigation, alignement d'éléments sur une ligne, centrer quelque chose.

```css
.centre {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
}
```

## Grid (deux dimensions)

```css
.galerie {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
  gap: 1.5rem;
}

.page {
  display: grid;
  grid-template-columns: 250px 1fr;
  grid-template-areas:
    "header header"
    "menu   contenu"
    "footer footer";
}
header { grid-area: header; }
```

> **Astuce** : `repeat(auto-fill, minmax(250px, 1fr))` crée une grille responsive **sans aucune media query**.

## Responsive design

On conçoit d'abord pour mobile (*mobile first*), puis on adapte aux grands écrans.

```css
.colonnes { display: grid; gap: 1rem; }

@media (min-width: 768px) {
  .colonnes { grid-template-columns: 1fr 1fr; }
}
@media (min-width: 1100px) {
  .colonnes { grid-template-columns: repeat(3, 1fr); }
}
```

## Variables et thème sombre

```css
:root {
  --primaire: #4f46e5;
  --fond: #ffffff;
  --texte: #111;
}
@media (prefers-color-scheme: dark) {
  :root { --fond: #111; --texte: #eee; }
}
body { background: var(--fond); color: var(--texte); }
.btn { background: var(--primaire); }
```

## Transitions

```css
.btn {
  transition: transform .15s ease, background-color .2s ease;
}
.btn:hover { background: #4338ca; }
.btn:active { transform: scale(.97); }
```

## Exercice

Mets en forme ton portfolio : navigation en Flexbox, grille de projets en Grid (1 colonne sur mobile, 3 sur ordinateur), un thème de couleurs avec des variables CSS et un effet au survol sur les cartes.

## QCM

```qcm
? Quel sélecteur cible les éléments ayant class="carte" ?
- #carte
+ .carte
- carte
- *carte
> Le point cible une classe, le dièse un id.

? Avec box-sizing: border-box, que comprend la largeur (width) ?
- Uniquement le contenu
+ Le contenu, le padding et la bordure
- Le contenu et la marge extérieure
- Uniquement la bordure
> Les tailles des éléments deviennent beaucoup plus faciles à calculer.

? Quelle technique est la plus adaptée pour une mise en page en deux dimensions (lignes et colonnes) ?
- Flexbox
+ Grid
- float
- position: absolute
> Flexbox gère une dimension (ligne OU colonne), Grid les deux.

? Que fait `@media (min-width: 768px) { … }` ?
+ Applique les règles seulement si la fenêtre fait au moins 768 px de large
- Applique les règles seulement sur mobile
- Force la largeur de la page à 768 px
- Charge une autre feuille de style
> C'est le principe du « mobile first » : on ajoute des règles pour les écrans plus grands.

? Quel sélecteur a la plus forte spécificité ?
- p
- .intro
+ #intro
- div p
> id > classe > balise.
```
