---
title: Accessibilité, SEO et bonnes pratiques web
summary: Rendre un site utilisable par tous (WCAG, RGAA), bien référencé (SEO) et performant : balises, contrastes, navigation clavier, métadonnées, performance.
level: intermediaire
---
## Pourquoi l'accessibilité ?

Environ **une personne sur cinq** vit avec un handicap (visuel, auditif, moteur, cognitif). Un site accessible est aussi plus agréable pour tous (mobile, soleil sur l'écran, bras cassé…).

En France, le **RGAA** (référentiel général d'amélioration de l'accessibilité, basé sur les normes internationales **WCAG**) s'impose aux services publics et aux grandes entreprises.

## Les 4 principes (POUR)

| Principe | Signification | Exemples |
|---|---|---|
| **P**erceptible | l'information peut être perçue | texte alternatif, sous-titres, contrastes |
| **O**pérable | l'interface est utilisable | navigation au clavier, temps suffisant |
| **U**tilisable / compréhensible | le contenu est clair | langue déclarée, messages d'erreur explicites |
| **R**obuste | compatible avec les technologies d'assistance | HTML valide, sémantique |

## Les bonnes pratiques concrètes

**Images**

```html
<img src="graphique-ventes.png" alt="Ventes 2026 : hausse de 12 % au premier trimestre">
<img src="decoration.svg" alt="">   <!-- image décorative : alt vide -->
```

**Formulaires** : chaque champ a un `label` lié, et les erreurs sont associées au champ.

```html
<label for="mdp">Mot de passe (12 caractères minimum)</label>
<input id="mdp" type="password" aria-describedby="mdp-erreur" aria-invalid="true">
<p id="mdp-erreur" class="erreur">Le mot de passe est trop court.</p>
```

**Navigation au clavier**

- tous les éléments interactifs doivent être atteignables avec `Tab` et activables avec `Entrée` / `Espace` ;
- utilise les éléments natifs `<button>` et `<a href>`, pas des `<div onclick>` ;
- ne supprime jamais le contour de focus sans le remplacer :

```css
:focus-visible { outline: 3px solid #4f46e5; outline-offset: 2px; }
```

- un lien d'évitement en haut de page : `<a href="#contenu" class="skip">Aller au contenu</a>`.

**Contrastes** : au moins **4,5:1** entre le texte et le fond (3:1 pour les grands textes). Ne transmets jamais une information **uniquement par la couleur** (ex. : champ en erreur → couleur **et** message).

**Langue et structure**

```html
<html lang="fr">
<main id="contenu"> … </main>
<h1> → <h2> → <h3>   <!-- hiérarchie sans saut -->
```

**ARIA** : à utiliser seulement quand le HTML natif ne suffit pas (`aria-label`, `aria-expanded`, `role="alert"`). Première règle d'ARIA : ne pas utiliser ARIA si un élément HTML fait déjà le travail.

## Tester l'accessibilité

- Naviguer sur son site **uniquement au clavier**.
- Activer le lecteur d'écran (VoiceOver sur Mac : `Cmd + F5` ; NVDA sur Windows).
- Outils : Lighthouse (onglet de Chrome DevTools), WAVE, axe DevTools.

## Le SEO (référencement naturel)

Objectif : apparaître dans les premiers résultats des moteurs de recherche.

**Balises essentielles**

```html
<head>
  <title>Agence Web Lyon – Création de sites PHP sur mesure</title>
  <meta name="description" content="Création de sites et applications web sur mesure à Lyon : PHP, Symfony, JavaScript. Devis gratuit.">
  <link rel="canonical" href="https://www.exemple.fr/">
  <meta property="og:title" content="Agence Web Lyon">
  <meta property="og:image" content="https://www.exemple.fr/partage.jpg">
</head>
```

| Élément | Bonne pratique |
|---|---|
| `title` | unique par page, environ 60 caractères, mots-clés au début |
| `meta description` | environ 155 caractères, donne envie de cliquer |
| URL | lisibles : `/blog/securiser-formulaire-php` plutôt que `/page.php?id=42` |
| Titres | un seul `h1` contenant le sujet de la page |
| Liens | textes explicites (pas « cliquez ici ») |
| Images | `alt` pertinent, fichiers compressés |
| Fichiers | `robots.txt` et `sitemap.xml` |
| Technique | HTTPS, site responsive, rapide |

## La performance

Un site lent perd des visiteurs et des positions dans Google.

- Compresser les images et utiliser des formats modernes (WebP, AVIF) ; `loading="lazy"` sur les images hors écran.
- Charger les scripts avec `defer`.
- Minifier CSS et JS, activer la compression gzip/brotli sur le serveur.
- Mettre en cache les fichiers statiques.

Les **Core Web Vitals** mesurés par Google : LCP (temps d'affichage du contenu principal), INP (réactivité aux interactions), CLS (stabilité de la mise en page).

## L'éco-conception

Un site plus léger consomme moins d'énergie (réseau, serveurs, terminaux) : moins de requêtes, moins de vidéos en lecture automatique, moins de dépendances JavaScript. C'est le **numérique responsable**, un sujet qui revient aussi en CEJM.

## Exercice

Passe ton portfolio dans **Lighthouse** (DevTools → Lighthouse → Analyser). Corrige au moins 5 problèmes signalés en Accessibilité et SEO, puis note dans un tableau « problème / correction / score avant / score après ».

## QCM

```qcm
? Quel rapport de contraste minimal faut-il entre un texte courant et son fond (WCAG niveau AA) ?
- 2:1
+ 4,5:1
- 10:1
- 1:1
> 3:1 suffit pour les grands textes.

? Comment rendre une image purement décorative transparente pour les lecteurs d'écran ?
- En supprimant l'attribut alt
+ Avec un attribut alt vide (alt="")
- Avec alt="image"
- Avec title=""
> Sans attribut alt, le lecteur d'écran lit le nom du fichier.

? Quelles pratiques améliorent l'accessibilité au clavier ?
+ Utiliser les éléments natifs button et a
+ Garder un contour de focus visible
- Remplacer les boutons par des div cliquables
- Supprimer outline sur tous les éléments
> Les div ne sont ni atteignables au clavier ni annoncées comme des boutons.

? Quelle balise influence le plus le titre affiché dans les résultats de Google ?
+ <title>
- <h6>
- <footer>
- <meta charset>
> Elle doit être unique par page et contenir les mots-clés importants.

? Quel attribut permet de différer le chargement des images hors écran ?
- defer
+ loading="lazy"
- async
- hidden
> Les images ne sont chargées qu'au moment où l'on s'en approche en défilant.
```
