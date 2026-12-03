---
title: Le droit : contrats, responsabilité et numérique
summary: Sources du droit, formation et exécution du contrat, responsabilité, contrat de travail, RGPD et propriété intellectuelle des logiciels.
level: intermediaire
---
## Les sources du droit

Hiérarchie des normes (de la plus forte à la plus faible) :

1. Constitution
2. Traités internationaux et droit européen (règlements, directives)
3. Lois (votées par le Parlement)
4. Règlements (décrets, arrêtés)
5. Contrats, conventions collectives

S'y ajoutent la **jurisprudence** (décisions des tribunaux) et la doctrine.

## Le contrat

Un contrat est un accord de volontés qui crée des obligations. Conditions de **validité** (art. 1128 du Code civil) :

| Condition | Exemple de problème |
|---|---|
| Consentement libre et éclairé | erreur, dol (tromperie), violence |
| Capacité à contracter | mineur, majeur protégé |
| Contenu licite et certain | vente de données obtenues illégalement |

Sanction d'un contrat non valide : la **nullité** (le contrat est censé n'avoir jamais existé).

## Inexécution du contrat

Si une partie ne respecte pas ses obligations (retard de livraison d'un logiciel, bug bloquant…), le créancier peut :

- refuser d'exécuter sa propre obligation (exception d'inexécution) ;
- demander l'exécution forcée ;
- réduire le prix ;
- demander la résolution (fin) du contrat ;
- demander des dommages et intérêts.

> **À retenir** : la **force majeure** (événement imprévisible, irrésistible et extérieur) exonère le débiteur.

## La responsabilité civile

Obligation de réparer le dommage causé à autrui.

- **Contractuelle** : dommage dû à l'inexécution d'un contrat.
- **Extracontractuelle** : en dehors de tout contrat (faute, fait des choses, fait d'autrui — ex. l'employeur responsable de ses salariés).

Trois conditions : un **fait générateur**, un **dommage**, un **lien de causalité**.

## Le contrat de travail

Trois critères : une **prestation de travail**, une **rémunération** et un **lien de subordination** (l'employeur donne des ordres, contrôle et sanctionne).

- CDI = forme normale ; CDD et intérim = exceptions encadrées.
- Clauses particulières : non-concurrence (limitée et rémunérée), confidentialité, mobilité.
- La charte informatique encadre l'usage des outils numériques par les salariés.

## Le RGPD

Le **Règlement général sur la protection des données** (2018) s'applique à tout traitement de **données personnelles** (nom, e-mail, IP, photo…) de personnes situées dans l'UE.

Principes :

- finalité déterminée et légitime ;
- minimisation (seulement les données nécessaires) ;
- durée de conservation limitée ;
- sécurité et confidentialité ;
- base légale (consentement, contrat, obligation légale, intérêt légitime…).

Droits des personnes : accès, rectification, effacement, opposition, portabilité.

Obligations : registre des traitements, notification des violations de données à la **CNIL** sous 72 h, éventuellement un DPO. Sanctions : jusqu'à 20 M€ ou 4 % du chiffre d'affaires mondial.

> **Exemple** : dans ton projet PHP, hacher les mots de passe et ne collecter que les champs utiles, c'est appliquer le RGPD (*privacy by design*).

## Propriété intellectuelle et logiciel

- Un logiciel est protégé par le **droit d'auteur** dès sa création, sans formalité.
- Le code créé par un salarié dans ses fonctions appartient à **l'employeur** (droits patrimoniaux).
- Licences : propriétaire, libre (GPL : les versions modifiées doivent rester libres), permissive (MIT).

## Méthode : le raisonnement juridique (syllogisme)

1. **Faits** qualifiés juridiquement.
2. **Problème juridique** sous forme de question.
3. **Règle de droit** (majeure).
4. **Application** aux faits (mineure).
5. **Conclusion** qui répond à la question.

## Entraînement

Une start-up collecte les adresses e-mail de ses visiteurs pour un jeu concours, puis les revend à un partenaire sans les prévenir. Analyse la situation au regard du RGPD.

## QCM

```qcm
? Quelles sont les conditions de validité d'un contrat ?
+ Le consentement des parties
+ La capacité à contracter
+ Un contenu licite et certain
- La signature devant notaire
> Article 1128 du Code civil ; la plupart des contrats n'exigent aucune forme particulière.

? Quels sont les trois critères du contrat de travail ?
+ Prestation de travail, rémunération, lien de subordination
- CDI, CDD, intérim
- Salaire, horaires, congés
- Employeur, salarié, syndicat
> Le lien de subordination est le critère décisif.

? Dans quel délai faut-il notifier une violation de données personnelles à la CNIL ?
- 24 heures
+ 72 heures
- 1 mois
- Aucune obligation
> Article 33 du RGPD.

? À qui appartiennent les droits patrimoniaux sur un logiciel créé par un salarié dans ses fonctions ?
- Au salarié
+ À l'employeur
- À l'État
- Au client final
> C'est une règle spécifique aux logiciels dans le Code de la propriété intellectuelle.

? Quel est l'ordre du raisonnement juridique (syllogisme) ?
+ Faits qualifiés, problème juridique, règle de droit, application, conclusion
- Conclusion, faits, règle
- Règle, opinion personnelle, conclusion
- Problème, solution, exemple
> La majeure (règle) s'applique à la mineure (les faits) pour aboutir à la conclusion.
```
