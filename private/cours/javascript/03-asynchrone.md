---
title: JavaScript asynchrone : callbacks, promesses et async/await
summary: Comprendre la boucle d'événements, les promesses, async/await, la gestion des erreurs et l'exécution de requêtes en parallèle.
level: intermediaire
---
## Synchrone ou asynchrone ?

JavaScript n'a qu'**un seul fil d'exécution**. Si une opération longue (requête réseau, minuterie, lecture de fichier) bloquait ce fil, la page se figerait. Ces opérations sont donc **asynchrones** : on les lance, et on traite le résultat **plus tard**.

```javascript
console.log("1");
setTimeout(() => console.log("2"), 0);
console.log("3");
// Affiche : 1, 3, 2
```

Même avec 0 ms, le callback passe **après** le code en cours : il attend dans la file des tâches que la **boucle d'événements** (*event loop*) le prenne en charge.

## Les callbacks

Historiquement, on passait une fonction à appeler à la fin :

```javascript
chargerUtilisateur(1, (user) => {
  chargerCommandes(user.id, (commandes) => {
    chargerDetail(commandes[0].id, (detail) => {
      console.log(detail);     // la "pyramide de l'enfer" (callback hell)
    });
  });
});
```

## Les promesses

Une **Promise** représente une valeur qui sera disponible plus tard. Elle est dans l'un de ces états : **en attente** (pending), **tenue** (fulfilled) ou **rompue** (rejected).

```javascript
function attendre(ms) {
  return new Promise((resolve) => setTimeout(resolve, ms));
}

function lancerDe() {
  return new Promise((resolve, reject) => {
    const n = Math.ceil(Math.random() * 6);
    n === 1 ? reject(new Error("Perdu, c'est un 1")) : resolve(n);
  });
}

lancerDe()
  .then((n) => console.log("Résultat :", n))
  .catch((err) => console.error(err.message))
  .finally(() => console.log("Fin du lancer"));
```

Les `.then()` s'enchaînent : chacun reçoit ce que le précédent a renvoyé.

```javascript
fetch("/api/produits")
  .then((rep) => rep.json())
  .then((produits) => console.log(produits.length))
  .catch((err) => console.error("Erreur réseau", err));
```

## async / await

`async`/`await` permet d'écrire du code asynchrone qui **se lit comme du code synchrone**.

```javascript
async function afficherDetail(idUser) {
  try {
    const user = await chargerUtilisateur(idUser);
    const commandes = await chargerCommandes(user.id);
    const detail = await chargerDetail(commandes[0].id);
    console.log(detail);
  } catch (err) {
    console.error("Impossible de charger :", err.message);
  }
}
```

> **À retenir** : `await` ne peut s'utiliser que dans une fonction `async` (ou au niveau principal d'un module). Une fonction `async` renvoie **toujours** une promesse.

## fetch : gérer correctement les erreurs

> **Piège** : `fetch` ne rejette la promesse qu'en cas de **panne réseau**. Une réponse 404 ou 500 est considérée comme un succès ! Il faut tester `rep.ok`.

```javascript
async function getJSON(url) {
  const rep = await fetch(url);
  if (!rep.ok) {
    throw new Error(`HTTP ${rep.status}`);
  }
  return rep.json();
}
```

Ajouter un délai maximal :

```javascript
const rep = await fetch(url, { signal: AbortSignal.timeout(5000) });   // 5 secondes
```

## En série ou en parallèle ?

```javascript
// En série : 3 requêtes l'une après l'autre (lent : ~3 × la durée)
const a = await getJSON("/api/a");
const b = await getJSON("/api/b");
const c = await getJSON("/api/c");

// En parallèle : les 3 en même temps (~1 × la durée)
const [x, y, z] = await Promise.all([
  getJSON("/api/a"),
  getJSON("/api/b"),
  getJSON("/api/c"),
]);
```

| Méthode | Comportement |
|---|---|
| `Promise.all` | attend tout ; échoue dès qu'une promesse échoue |
| `Promise.allSettled` | attend tout ; donne le statut de chacune |
| `Promise.race` | la première terminée (succès ou échec) |
| `Promise.any` | la première réussie |

## Exemple complet : recherche avec indicateur de chargement

```javascript
const champ = document.querySelector("#recherche");
const zone = document.querySelector("#resultats");
let minuterie;

champ.addEventListener("input", () => {
  clearTimeout(minuterie);
  // "debounce" : on attend 300 ms sans frappe avant d'interroger le serveur
  minuterie = setTimeout(() => rechercher(champ.value), 300);
});

async function rechercher(q) {
  if (q.length < 2) return (zone.textContent = "");
  zone.textContent = "Chargement…";
  try {
    const resultats = await getJSON(`api/recherche.php?q=${encodeURIComponent(q)}`);
    zone.replaceChildren(
      ...resultats.map((r) => {
        const li = document.createElement("li");
        li.textContent = r.titre;
        return li;
      })
    );
  } catch (err) {
    zone.textContent = "Erreur, réessayez.";
  }
}
```

## Exercices

1. Écris une fonction `async` qui affiche « 3… 2… 1… Partez ! » avec une seconde entre chaque message (utilise `attendre`).
2. Charge en parallèle les utilisateurs et les articles de `https://jsonplaceholder.typicode.com` puis affiche pour chaque utilisateur son nombre d'articles.
3. Modifie `getJSON` pour réessayer 3 fois en cas d'erreur réseau avant d'abandonner.

## QCM

```qcm
? Dans quel ordre s'affichent : console.log("A"); setTimeout(() => console.log("B"), 0); console.log("C");
- A B C
+ A C B
- B A C
- C B A
> Même avec 0 ms, le callback attend que le code en cours soit terminé.

? fetch() rejette-t-il la promesse si le serveur répond 404 ?
- Oui, toujours
+ Non, il faut tester rep.ok
- Seulement en HTTPS
- Seulement avec await
> fetch ne rejette qu'en cas de panne réseau ; un 404 ou 500 est une réponse valide.

? Où peut-on utiliser le mot-clé await ?
+ Dans une fonction déclarée async (ou au niveau principal d'un module)
- N'importe où
- Uniquement dans une boucle for
- Uniquement dans un setTimeout
> Une fonction async renvoie toujours une promesse.

? Comment lancer trois requêtes en parallèle et attendre qu'elles soient toutes terminées ?
- Trois await à la suite
+ await Promise.all([…])
- setTimeout trois fois
- Promise.race([…])
> Les trois requêtes partent en même temps : on attend environ la durée de la plus longue.

? À quoi sert le « debounce » sur un champ de recherche ?
+ À n'envoyer la requête qu'après une courte pause de frappe
- À chiffrer la recherche
- À trier les résultats
- À vider le champ
> On évite d'envoyer une requête à chaque lettre tapée.
```
