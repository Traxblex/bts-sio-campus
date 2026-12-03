---
title: Node.js, npm et une première API avec Express
summary: Exécuter JavaScript côté serveur avec Node.js, gérer les dépendances avec npm, utiliser les modules et créer une API REST avec Express.
level: avance
---
## Node.js

**Node.js** exécute du JavaScript **en dehors du navigateur**, sur un serveur ou ton ordinateur. Il est très utilisé pour les API, les outils de développement (Vite, ESLint) et les applications temps réel.

```bash
node --version
node app.js
```

```javascript
// app.js
const os = require("node:os");
console.log(`Bonjour depuis ${os.hostname()}, ${os.cpus().length} processeurs`);
```

Pas de `document` ni de `window` côté serveur, mais un accès aux fichiers, au réseau, au système.

## npm et package.json

**npm** est le gestionnaire de paquets de Node.

```bash
mkdir mon-api && cd mon-api
npm init -y                 # crée package.json
npm install express         # dépendance de production
npm install -D nodemon      # dépendance de développement
```

```json
{
  "name": "mon-api",
  "type": "module",
  "scripts": {
    "start": "node server.js",
    "dev": "nodemon server.js"
  },
  "dependencies": { "express": "^5.1.0" },
  "devDependencies": { "nodemon": "^3.1.0" }
}
```

- `node_modules/` contient les paquets installés : on ne le versionne **jamais** (`.gitignore`).
- `package-lock.json` fige les versions exactes : on le versionne.
- `npm run dev` lance un script.

> **Attention** : chaque paquet installé est du code d'un tiers qui s'exécute chez toi. Vérifie sa popularité et sa maintenance, et lance régulièrement `npm audit`.

## Les modules

Avec `"type": "module"`, on utilise la syntaxe ES `import` / `export` :

```javascript
// utils/prix.js
export const TVA = 0.2;
export function ttc(ht) {
  return Math.round(ht * (1 + TVA) * 100) / 100;
}
```

```javascript
// server.js
import { ttc } from "./utils/prix.js";
console.log(ttc(100));   // 120
```

## Une API REST avec Express

```javascript
// server.js
import express from "express";

const app = express();
app.use(express.json());          // lit le corps JSON des requêtes

let produits = [
  { id: 1, libelle: "Clavier", prix: 79.9 },
  { id: 2, libelle: "Souris", prix: 24.5 },
];

app.get("/api/produits", (req, res) => {
  res.json(produits);
});

app.get("/api/produits/:id", (req, res) => {
  const p = produits.find((x) => x.id === Number(req.params.id));
  if (!p) return res.status(404).json({ erreur: "Produit introuvable" });
  res.json(p);
});

app.post("/api/produits", (req, res) => {
  const { libelle, prix } = req.body;
  if (!libelle || typeof prix !== "number" || prix < 0) {
    return res.status(400).json({ erreur: "Données invalides" });
  }
  const nouveau = { id: Date.now(), libelle, prix };
  produits.push(nouveau);
  res.status(201).json(nouveau);
});

app.delete("/api/produits/:id", (req, res) => {
  const avant = produits.length;
  produits = produits.filter((x) => x.id !== Number(req.params.id));
  res.sendStatus(produits.length < avant ? 204 : 404);
});

app.listen(3000, () => console.log("API sur http://localhost:3000"));
```

```bash
npm run dev
curl http://localhost:3000/api/produits
```

## Middleware

Un **middleware** est une fonction exécutée avant les routes : journalisation, authentification, gestion des erreurs…

```javascript
app.use((req, res, next) => {
  console.log(new Date().toISOString(), req.method, req.url);
  next();                       // passe à la suite
});

function exigerJeton(req, res, next) {
  if (req.get("Authorization") !== `Bearer ${process.env.API_TOKEN}`) {
    return res.status(401).json({ erreur: "Non autorisé" });
  }
  next();
}
app.delete("/api/produits/:id", exigerJeton, (req, res) => { /* … */ });
```

## Variables d'environnement

Les secrets (mots de passe, clés) ne sont jamais écrits dans le code mais dans l'environnement :

```bash
API_TOKEN=un-secret-long DB_PASSWORD=xxx node server.js
```

```javascript
const port = process.env.PORT ?? 3000;
```

On peut aussi les mettre dans un fichier `.env` (chargé avec `node --env-file=.env server.js`) qui ne doit **jamais** être versionné.

## Et la base de données ?

On utilise un pilote comme `mysql2` :

```javascript
import mysql from "mysql2/promise";

const db = await mysql.createPool({
  host: "localhost", port: 8889, user: "root",
  password: process.env.DB_PASSWORD, database: "boutique",
});

const [lignes] = await db.execute("SELECT * FROM produit WHERE prix < ?", [50]);
```

Les `?` sont, comme en PHP, des **requêtes préparées** qui protègent des injections SQL.

## Exercice

Transforme l'API ci-dessus pour qu'elle utilise ta base MySQL `boutique` (table `produit`), ajoute la route `PUT /api/produits/:id`, et protège les routes d'écriture avec le middleware `exigerJeton`.

## QCM

```qcm
? Qu'est-ce que Node.js ?
- Un framework CSS
+ Un environnement qui exécute du JavaScript côté serveur
- Un navigateur
- Une base de données
> Il permet de créer des API, des outils en ligne de commande, des serveurs temps réel.

? Quel dossier ne doit jamais être versionné dans Git ?
- src/
+ node_modules/
- package.json
- package-lock.json
> Il se réinstalle avec `npm install` ; package-lock.json, lui, doit être versionné.

? Dans Express, comment récupérer le paramètre :id de la route /api/produits/:id ?
+ req.params.id
- req.query.id
- req.body.id
- req.id
> req.query contient les paramètres après le ?, req.body le corps de la requête.

? Qu'est-ce qu'un middleware dans Express ?
+ Une fonction exécutée avant les routes, qui appelle next() pour continuer
- Un type de base de données
- Un fichier de configuration
- Un module CSS
> Exemples : journalisation, authentification, lecture du JSON.

? Où stocker un mot de passe de base de données pour une application Node.js ?
- Dans le code source
+ Dans une variable d'environnement (fichier .env non versionné)
- Dans package.json
- Dans le README
> process.env.DB_PASSWORD le lit sans qu'il apparaisse dans le dépôt Git.
```
