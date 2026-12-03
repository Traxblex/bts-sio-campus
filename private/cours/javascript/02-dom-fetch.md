---
title: DOM, événements et fetch
summary: Sélectionner et modifier des éléments, réagir aux clics et aux formulaires, et appeler une API avec fetch et async/await.
level: intermediaire
---
## Le DOM

Le **DOM** (*Document Object Model*) est la représentation de la page HTML sous forme d'arbre d'objets, que JavaScript peut lire et modifier.

```javascript
const titre = document.querySelector("h1");          // premier élément correspondant
const cartes = document.querySelectorAll(".carte");   // tous (NodeList)
const form = document.getElementById("contact");
```

## Modifier la page

```javascript
titre.textContent = "Nouveau titre";
titre.classList.add("actif");
titre.classList.toggle("cache");
titre.style.color = "crimson";
titre.setAttribute("title", "Bonjour");

const li = document.createElement("li");
li.textContent = "Nouvel élément";
document.querySelector("ul").append(li);

li.remove();
```

> **Attention** : `element.innerHTML = saisieUtilisateur` ouvre une faille **XSS**. Pour du texte, utilise toujours `textContent`.

## Les événements

```javascript
const bouton = document.querySelector("#compteur");
let clics = 0;

bouton.addEventListener("click", () => {
  clics++;
  bouton.textContent = `Cliqué ${clics} fois`;
});

document.addEventListener("keydown", (e) => {
  if (e.key === "Escape") fermerModale();
});
```

Événements courants : `click`, `input`, `change`, `submit`, `keydown`, `mouseover`, `DOMContentLoaded`.

## Valider un formulaire

```javascript
const form = document.querySelector("#inscription");
form.addEventListener("submit", (e) => {
  const mdp = form.querySelector("[name=mdp]").value;
  if (mdp.length < 8) {
    e.preventDefault();                          // bloque l'envoi
    form.querySelector(".erreur").textContent = "8 caractères minimum";
  }
});
```

## Délégation d'événements

Plutôt qu'un écouteur par élément, on en met un seul sur le parent :

```javascript
document.querySelector("#liste").addEventListener("click", (e) => {
  const btn = e.target.closest("button.supprimer");
  if (btn) btn.closest("li").remove();
});
```

## Asynchrone : fetch et async/await

`fetch` envoie une requête HTTP **sans recharger la page** (technique AJAX). Il renvoie une **Promise**.

```javascript
async function chargerUtilisateurs() {
  try {
    const reponse = await fetch("https://jsonplaceholder.typicode.com/users");
    if (!reponse.ok) throw new Error(`Erreur HTTP ${reponse.status}`);
    const users = await reponse.json();

    const ul = document.querySelector("#users");
    for (const u of users) {
      const li = document.createElement("li");
      li.textContent = `${u.name} — ${u.email}`;
      ul.append(li);
    }
  } catch (err) {
    console.error(err);
  }
}
chargerUtilisateurs();
```

## Envoyer des données à un script PHP

```javascript
const data = new FormData(document.querySelector("form"));
const rep = await fetch("api/ajouter.php", { method: "POST", body: data });
const resultat = await rep.json();
```

```php
<?php
// api/ajouter.php
header('Content-Type: application/json');
$nom = trim($_POST['nom'] ?? '');
echo json_encode(['ok' => $nom !== '', 'message' => "Ajouté : $nom"]);
```

## localStorage

```javascript
localStorage.setItem("theme", "sombre");
localStorage.getItem("theme");             // "sombre"
localStorage.setItem("panier", JSON.stringify([1, 2]));
JSON.parse(localStorage.getItem("panier"));
```

## Exercice

Réalise une **todo-list** : un champ + un bouton pour ajouter une tâche, un clic sur une tâche pour la barrer, un bouton pour la supprimer, et la sauvegarde dans `localStorage` pour la retrouver après rechargement.

## QCM

```qcm
? Quelle méthode sélectionne TOUS les éléments correspondant à un sélecteur CSS ?
- querySelector
+ querySelectorAll
- getElementById
- getElement
> querySelector ne renvoie que le premier élément trouvé.

? Pourquoi préférer textContent à innerHTML pour afficher une saisie utilisateur ?
- C'est plus rapide à écrire
+ innerHTML peut exécuter du code injecté (XSS)
- textContent garde la mise en forme
- innerHTML ne fonctionne pas sur les div
> textContent insère du texte brut, jamais interprété comme du HTML.

? Comment empêcher l'envoi d'un formulaire dans un écouteur submit ?
+ e.preventDefault()
- e.stop()
- return true
- form.cancel = true
> Utile pour valider le formulaire ou l'envoyer avec fetch.

? Que renvoie fetch() ?
- Directement les données JSON
+ Une promesse (Promise) de réponse
- Un tableau
- Un élément HTML
> On attend la réponse avec await, puis on lit le corps avec `await rep.json()`.

? Quel est l'intérêt de la délégation d'événements ?
+ Un seul écouteur sur le parent gère aussi les éléments ajoutés plus tard
- Elle rend les clics plus rapides
- Elle empêche les erreurs JavaScript
- Elle remplace le CSS
> On utilise e.target.closest(…) pour retrouver l'élément cliqué.
```
