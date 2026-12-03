---
title: Le droit face au numérique et à la cybersécurité
summary: Cybercriminalité et sanctions, obligations de sécurité, responsabilité des hébergeurs, preuve et signature électroniques, contrats informatiques et charte informatique.
level: intermediaire
---
## La cybercriminalité

Le Code pénal sanctionne les **atteintes aux systèmes de traitement automatisé de données** (STAD), articles 323-1 et suivants :

| Infraction | Exemple | Peine maximale |
|---|---|---|
| Accès ou maintien frauduleux dans un STAD | se connecter avec le compte d'un autre | 3 ans, 100 000 € |
| … avec suppression ou modification de données | effacer des fichiers | 5 ans, 150 000 € |
| Entrave au fonctionnement | attaque par déni de service (DDoS) | 5 ans, 150 000 € |
| Introduction, modification ou suppression frauduleuse de données | rançongiciel | 5 ans, 150 000 € |
| Détention d'outils de piratage sans motif légitime | | mêmes peines que l'infraction visée |

Les peines sont aggravées si le système attaqué est un système de l'État (jusqu'à 7 ans et 300 000 €) ou si l'acte est commis en bande organisée. Ces montants ont été relevés par la loi du 24 janvier 2023 (LOPMI) : vérifie toujours la version en vigueur sur Légifrance.

> **Attention** : tester la sécurité d'un site **sans autorisation écrite** de son propriétaire, même « pour aider », est une infraction. Les tests d'intrusion se font dans un cadre contractuel (périmètre, dates, autorisation signée) ou sur des plateformes de *bug bounty*.

## Les obligations de sécurité

- **RGPD (article 32)** : le responsable de traitement doit mettre en œuvre des mesures techniques et organisationnelles adaptées (chiffrement, contrôle d'accès, sauvegardes, journalisation). En cas de violation de données : notification à la **CNIL sous 72 heures**, et information des personnes si le risque est élevé.
- **Directive NIS 2** : renforce les obligations de cybersécurité de nombreuses entreprises et administrations jugées essentielles ou importantes (énergie, santé, transport, numérique…), avec une responsabilité des dirigeants.
- L'**ANSSI** (Agence nationale de la sécurité des systèmes d'information) publie des guides de bonnes pratiques ; **cybermalveillance.gouv.fr** aide les victimes.

## La responsabilité des acteurs du numérique

| Acteur | Responsabilité |
|---|---|
| **Éditeur** d'un site | responsable de tout le contenu qu'il publie |
| **Hébergeur** | responsabilité **limitée** : il n'est responsable d'un contenu illicite que s'il ne le retire pas **promptement** après en avoir été informé |
| **Très grandes plateformes** | obligations renforcées par le **DSA** (*Digital Services Act*) : modération, transparence des algorithmes, signalement |

> **Exemple** : SIO Campus, qui permet aux étudiants de publier des cours, a un statut d'**hébergeur** pour les contenus des membres : il doit prévoir un moyen de signaler un contenu et le retirer rapidement s'il est illicite (contrefaçon d'un cours protégé, propos injurieux).

## La preuve et la signature électroniques

- Un écrit électronique a la **même valeur** qu'un écrit papier si l'on peut identifier son auteur et garantir son intégrité (Code civil, art. 1366).
- La **signature électronique** (règlement européen eIDAS) existe en trois niveaux : simple, avancée, qualifiée. Seule la signature **qualifiée** bénéficie d'une présomption de fiabilité équivalente à la signature manuscrite.
- Les **journaux** (logs) d'un système peuvent servir de preuve s'ils sont conservés de façon fiable et horodatés.

## Les contrats informatiques

- **Contrat de développement** : cahier des charges, recette (validation), propriété du code, garantie.
- **Contrat de licence** : droit d'utiliser un logiciel sans en être propriétaire.
- **Contrat SaaS / cloud** : niveau de service (**SLA** : disponibilité garantie, délai d'intervention, pénalités), localisation des données, réversibilité (récupérer ses données en fin de contrat).
- **Contrat de maintenance** : corrective, évolutive, préventive.

Obligations de l'informaticien prestataire : obligation de **conseil** et de **mise en garde** envers un client non spécialiste ; en général une **obligation de moyens** (faire de son mieux), parfois de résultat (si le contrat le prévoit, ex. : livrer à une date fixe).

## La charte informatique

Document annexé au règlement intérieur, elle fixe les règles d'usage des outils numériques par les salariés : mots de passe, usage personnel toléré, interdiction d'installer des logiciels, surveillance possible.

- L'employeur peut **contrôler** l'usage des outils, à condition d'en avoir **informé** les salariés et que le contrôle soit **proportionné**.
- Les fichiers et messages identifiés comme **« personnel »** ne peuvent pas être ouverts hors de la présence du salarié (sauf risque grave).
- Un salarié qui ne respecte pas la charte peut être **sanctionné**, jusqu'au licenciement.

## Méthode : cas pratique juridique

> **Exemple** : un technicien licencié conserve ses identifiants VPN et supprime des données de l'entreprise une semaine après son départ.
> **Qualification** : accès et maintien frauduleux dans un STAD, avec suppression de données.
> **Règle** : art. 323-1 alinéa 2 du Code pénal.
> **Application** : son contrat est rompu, il n'a plus aucune autorisation d'accès ; il a supprimé des données.
> **Conclusion** : il encourt jusqu'à 5 ans d'emprisonnement et 150 000 € d'amende, et l'entreprise peut réclamer des dommages et intérêts. L'entreprise, de son côté, aurait dû désactiver ses accès dès son départ (obligation de sécurité).

## Entraînement

Une PME subit un rançongiciel : les fichiers clients sont chiffrés et une partie a été publiée sur Internet. Quelles sont ses obligations juridiques ? Quels recours a-t-elle contre les attaquants et contre son prestataire informatique qui n'avait pas mis en place de sauvegarde ?

## QCM

```qcm
? Tester la sécurité du site d'une entreprise sans son autorisation est…
- Légal si on ne vole rien
+ Une infraction pénale (accès ou maintien frauduleux dans un STAD)
- Recommandé par l'ANSSI
- Légal pour les étudiants
> Les tests d'intrusion exigent une autorisation écrite et un périmètre défini.

? Quand un hébergeur est-il responsable d'un contenu illicite publié par un utilisateur ?
- Toujours
+ S'il ne le retire pas promptement après en avoir été informé
- Jamais
- Seulement si le contenu est une image
> C'est le régime de responsabilité limitée des hébergeurs.

? Que garantit un SLA dans un contrat cloud ?
+ Un niveau de service (disponibilité, délais d'intervention) et des pénalités
- La propriété du code source
- L'absence totale de panne
- Le prix le plus bas du marché
> Service Level Agreement : par exemple 99,9 % de disponibilité mensuelle.

? Quelle signature électronique bénéficie d'une présomption de fiabilité équivalente à la signature manuscrite ?
- Simple
- Avancée
+ Qualifiée
- Toutes
> C'est le niveau le plus élevé du règlement eIDAS.

? L'employeur peut-il ouvrir un fichier identifié « personnel » sur le poste d'un salarié ?
- Oui, à tout moment
+ Non, sauf en sa présence ou en cas de risque grave
- Oui, si la charte informatique le prévoit
- Seulement le week-end
> Le droit au respect de la vie privée s'applique aussi au travail.
```
