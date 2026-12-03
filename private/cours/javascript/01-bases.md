---
title: Les bases de JavaScript
summary: Variables, types, fonctions, tableaux, objets, conditions et boucles en JavaScript moderne (ES6+).
level: debutant
---
## Où s'exécute JavaScript ?

JavaScript s'exécute **dans le navigateur** (côté client) : il rend les pages interactives sans recharger. Il peut aussi tourner côté serveur avec **Node.js**.

```html
<script src="app.js" defer></script>
```

> **Astuce** : `defer` exécute le script une fois le HTML chargé. Ouvre la console du navigateur (F12) pour voir les `console.log()` et les erreurs.

## Variables

```javascript
const nom = "Léa";      // constante : ne peut pas être réaffectée
let age = 19;           // variable modifiable
age = 20;
// var : ancienne syntaxe, à éviter
```

Types : `string`, `number`, `boolean`, `null`, `undefined`, `object` (tableaux, objets), `function`.

```javascript
typeof 42;          // "number"
"5" + 3;            // "53"  (concaténation !)
"5" - 3;            // 2
Number("5") + 3;    // 8
`Bonjour ${nom}, tu as ${age} ans`;   // template literal
```

> **Piège** : utilise toujours `===` (strict) au lieu de `==`. `0 == ""` vaut `true`, `0 === ""` vaut `false`.

## Conditions et boucles

```javascript
const note = 14;
if (note >= 10) {
  console.log("Admis");
} else {
  console.log("Ajourné");
}

const statut = note >= 10 ? "admis" : "ajourné";   // ternaire

for (let i = 0; i < 3; i++) console.log(i);

const langages = ["PHP", "Java", "JS"];
for (const l of langages) console.log(l);
```

## Fonctions

```javascript
function carre(x) {
  return x * x;
}

const cube = (x) => x * x * x;          // fonction fléchée
const saluer = (nom = "inconnu") => `Salut ${nom}`;  // valeur par défaut
```

## Tableaux

```javascript
const notes = [12, 8, 15, 17];
notes.push(10);                          // ajoute à la fin
notes.length;                            // 5

const admis = notes.filter(n => n >= 10);          // [12, 15, 17, 10]
const bonus = notes.map(n => Math.min(n + 1, 20)); // +1 point
const somme = notes.reduce((acc, n) => acc + n, 0);
const premiereBonne = notes.find(n => n > 14);     // 15
notes.includes(8);                                 // true
[...notes].sort((a, b) => a - b);                  // tri numérique (copie)
```

## Objets

```javascript
const etudiant = {
  nom: "Karim",
  option: "SISR",
  notes: [14, 12],
  moyenne() {
    return this.notes.reduce((a, b) => a + b, 0) / this.notes.length;
  },
};

etudiant.nom;                 // "Karim"
etudiant["option"];           // "SISR"
etudiant.moyenne();           // 13

const { nom, option } = etudiant;     // déstructuration
const copie = { ...etudiant, option: "SLAM" };   // spread

JSON.stringify(etudiant);     // objet → texte JSON
JSON.parse('{"a":1}');        // texte JSON → objet
```

## Classes

```javascript
class Produit {
  constructor(libelle, prix) {
    this.libelle = libelle;
    this.prix = prix;
  }
  prixTTC() {
    return (this.prix * 1.2).toFixed(2);
  }
}
const p = new Produit("Clavier", 25);
p.prixTTC();   // "30.00"
```

## Exercices

1. Écris une fonction `estPalindrome(mot)` (ex. : « radar »).
2. À partir d'un tableau d'objets `{nom, note}`, affiche la liste des admis triée par note décroissante.
3. Compte le nombre d'occurrences de chaque lettre d'une phrase (résultat dans un objet).

## QCM

```qcm
? Quelle déclaration crée une variable qui ne peut pas être réaffectée ?
+ const
- let
- var
- static
> On utilise const par défaut, let quand la valeur doit changer.

? Que vaut "5" + 3 en JavaScript ?
- 8
+ "53"
- NaN
- Une erreur
> Avec une chaîne, + concatène. En revanche "5" - 3 vaut 2.

? Quelle méthode de tableau renvoie un nouveau tableau ne contenant que les éléments qui respectent une condition ?
- map
+ filter
- reduce
- forEach
> `notes.filter(n => n >= 10)` garde les notes admises.

? Comment écrire une chaîne contenant une variable de façon lisible ?
+ `Bonjour ${nom}` (template literal)
- "Bonjour $nom"
- 'Bonjour {nom}'
- "Bonjour" & nom
> Les template literals utilisent les accents graves et ${…}.

? Quelle fonction transforme un objet en texte JSON ?
- JSON.parse()
+ JSON.stringify()
- Object.toText()
- toJSON.string()
> JSON.parse() fait l'inverse : texte JSON → objet.
```
