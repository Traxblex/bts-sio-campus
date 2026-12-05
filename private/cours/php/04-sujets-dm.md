---
title: Sujets de DM et projets
summary: Trois sujets d'entraînement donnés en devoir maison, un site d'e-enseignement en groupe, une boutique en ligne avec un CMS et l'installation de GLPI, avec les attendus et une méthode pour s'organiser.
level: intermediaire
---
## Comment utiliser ces sujets

Ces sujets sont des devoirs maison réels de la formation. Ils n'ont pas de corrigé unique : ils servent à s'entraîner sur un projet complet, de la gestion de projet à la présentation finale. Chaque sujet indique le travail attendu et les outils à utiliser.

## Sujet 1 : un site d'e-enseignement (groupe de trois)

### Contexte

L'école souhaite un site d'enseignement pour ses étudiants, avec les cours de développement et de bases de données.

### Organisation

- Groupes de trois avec un responsable.
- Gestion de projet en méthode agile avec Trello : le responsable crée l'espace, y invite son groupe et le professeur.

### Contenu du site

- Une rubrique de présentation du groupe, avec le CV de chacun.
- Une rubrique de présentation de l'école.
- Une rubrique Cours avec Algorithmique, Langage C, PHP, HTML et CSS, Modélisation Merise et MySQL.
- Pour chaque cours : les éléments de cours et des exercices corrigés.
- Pour le C : un compilateur en ligne intégré pour exécuter les programmes.
- Pour le PHP : la possibilité d'exécuter les exercices en ligne.
- Une barre de navigation et un pied de page communs à toutes les pages.

### Les cartes Trello à prévoir

1. Rédaction du contexte.
2. Description du groupe et de ses compétences.
3. Description de l'école (texte, photo du bâtiment, vidéo).
4. Maquette du site sur Figma.
5. Charte graphique (couleurs et polices) sur Canva.
6. Plan du site (architecture des pages) sur XMind.
7. Barre de navigation et pied de page.
8. Développement des pages en HTML et CSS.
9. Intégration des exercices.
10. Présentation PowerPoint du travail.

> **Méthode** : la barre de navigation et le pied de page se répètent sur toutes les pages. En PHP, écris-les une seule fois dans `header.php` et `footer.php`, puis inclus-les avec `require_once` dans chaque page.

## Sujet 2 : une boutique en ligne avec un CMS

Réaliser un site de commerce en ligne avec le CMS Shopify.

### Étapes

1. **Le contexte** : les articles à vendre, leurs catégories, leurs photos et leurs prix.
2. **La gestion de projet** : Trello, diagramme de Gantt, diagramme PERT, Git et GitHub.
3. **La conception** : maquette sur Figma, charte graphique sur Canva, architecture du site sur XMind.
4. **Le développement** :
   - gestion des utilisateurs ;
   - gestion des catégories et des articles ;
   - recherche avec des critères ;
   - paiement via PayPal ;
   - facturation ;
   - lettre d'information ;
   - statistiques.
5. **Le livrable** : une présentation de 30 diapositives.

> **Astuce** : pour le paiement, utilise le mode test (sandbox) de PayPal. Il permet de simuler des achats avec des comptes fictifs, sans argent réel.

## Sujet 3 : installer et configurer GLPI (individuel)

GLPI est un logiciel libre de gestion de parc informatique et d'assistance (tickets).

### Travail demandé

1. Installer une machine virtuelle Linux.
2. Installer une pile LAMP sur la VM : Linux, Apache, MySQL ou MariaDB, PHP.
3. Installer GLPI.
4. Configurer GLPI et simuler un échange de tickets entre un administrateur et un utilisateur sur un problème donné.
5. Rédiger un tutoriel d'environ 15 pages sur GLPI, illustré de captures d'écran.

> **Méthode** : prends une capture d'écran à chaque étape au moment où tu la fais. Refaire une installation à la fin uniquement pour les captures prend beaucoup plus de temps.

## Les attendus communs

| Attendu | Pourquoi |
|---|---|
| Un tableau Trello à jour | Montrer la répartition des tâches et l'avancement |
| Un diagramme de Gantt | Planifier les tâches dans le temps |
| Le code sur GitHub | Versionner, travailler à plusieurs, montrer son travail |
| Une présentation | S'entraîner à l'oral de l'épreuve E5 |
| L'ajout au portfolio | Garder une trace des compétences du référentiel |

## QCM

```qcm
? À quoi sert un tableau Trello dans un projet de groupe ?
+ À répartir les tâches et suivre leur avancement
- À héberger le code
- À dessiner la maquette
- À compiler le C en ligne
> Chaque carte est une tâche, déplacée de colonne en colonne selon son état.

? Quel outil sert à dessiner la maquette du site ?
- Trello
+ Figma
- GLPI
- GitHub
> Canva sert à la charte graphique, XMind au plan du site.

? Que montre un diagramme de Gantt ?
- Les tables de la base de données
+ Le planning des tâches dans le temps
- L'architecture des pages
- Les tickets d'assistance
> Chaque tâche est une barre sur une ligne de temps.

? Que signifie LAMP ?
- Local, Apache, MySQL, Python
+ Linux, Apache, MySQL ou MariaDB, PHP
- Linux, Access, MongoDB, PHP
- Laravel, Apache, MySQL, PHP
> C'est la pile logicielle nécessaire pour faire tourner GLPI.

? Comment éviter de recopier la barre de navigation dans chaque page PHP ?
- En la dessinant dans Figma
+ En l'écrivant dans un fichier inclus avec require_once
- En utilisant une image
- C'est impossible
> Une modification du menu se fait alors à un seul endroit.

? Comment tester un paiement PayPal sans argent réel ?
- En payant 0 euro
+ Avec le mode test (sandbox) et des comptes fictifs
- En désactivant le paiement
- En utilisant sa propre carte
> Le sandbox simule toute la transaction.
```
