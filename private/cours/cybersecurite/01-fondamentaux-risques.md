---
title: Les fondamentaux de la cybersécurité et l'analyse de risques
summary: Critères DICP, menaces et vulnérabilités, types d'attaques, analyse de risques (EBIOS RM), défense en profondeur et cadre réglementaire.
level: debutant
---
## Les critères de sécurité : DICP

La sécurité d'un système d'information vise à protéger quatre propriétés :

| Critère | Question | Exemple d'atteinte | Mesures |
|---|---|---|---|
| **D**isponibilité | l'information est-elle accessible quand on en a besoin ? | attaque DDoS, panne de serveur | redondance, sauvegardes, supervision |
| **I**ntégrité | l'information est-elle exacte et non modifiée ? | modification frauduleuse d'un IBAN | contrôle d'accès, hachage, signature |
| **C**onfidentialité | seules les personnes autorisées y accèdent-elles ? | fuite de données clients | chiffrement, droits d'accès, MFA |
| **P**reuve / traçabilité | peut-on savoir qui a fait quoi ? | action impossible à attribuer | journalisation, horodatage, signature |

> **À retenir** : selon le contexte, un critère est plus important qu'un autre. Pour un site de vente : la disponibilité. Pour un dossier médical : la confidentialité. Pour une transaction bancaire : l'intégrité.

## Vocabulaire du risque

| Terme | Définition | Exemple |
|---|---|---|
| **Actif** (bien support / valeur métier) | ce qui a de la valeur | base clients, serveur de fichiers |
| **Vulnérabilité** | faiblesse | logiciel non mis à jour, mot de passe faible |
| **Menace** | cause potentielle d'un incident | cybercriminel, employé malveillant, incendie |
| **Risque** | possibilité qu'une menace exploite une vulnérabilité | vol de la base clients via une faille non corrigée |

**Risque = Vraisemblance × Gravité (impact)**

## Les principales attaques

| Attaque | Principe | Parade |
|---|---|---|
| **Hameçonnage** (phishing) | faux mail/site pour voler des identifiants | sensibilisation, MFA, filtrage |
| **Rançongiciel** (ransomware) | chiffre les données et exige une rançon | sauvegardes hors ligne, mises à jour, EDR |
| **Force brute / bourrage d'identifiants** | essayer des mots de passe en masse ou réutiliser des fuites | mots de passe longs et uniques, verrouillage, MFA |
| **Déni de service** (DoS / DDoS) | saturer un service | protection anti-DDoS, répartition de charge |
| **Homme du milieu** (MITM) | intercepter les échanges | chiffrement (HTTPS, VPN), certificats |
| **Ingénierie sociale** | manipuler une personne (faux technicien, faux président) | procédures de vérification, sensibilisation |
| **Injection SQL, XSS** | exploiter une faille d'application web | développement sécurisé (cours dédié) |
| **Logiciel malveillant** (virus, cheval de Troie) | code qui s'installe à l'insu | antivirus/EDR, droits limités |

Les attaquants : cybercriminels (gain financier), hacktivistes (idéologie), États (espionnage, sabotage), concurrents, initiés (employés mécontents ou négligents).

## L'analyse de risques

Démarche simplifiée inspirée de la méthode **EBIOS Risk Manager** (ANSSI) :

1. **Identifier** les valeurs métier et les biens supports (applications, serveurs, données).
2. **Évaluer** les besoins de sécurité (DICP) et les impacts en cas d'atteinte.
3. **Identifier** les sources de risques et les scénarios (qui ? comment ?).
4. **Évaluer** chaque risque : vraisemblance × gravité, dans une **matrice des risques**.
5. **Traiter** chaque risque.

| Vraisemblance ↓ / Gravité → | Mineure | Significative | Grave | Critique |
|---|---|---|---|---|
| Très forte | moyen | élevé | critique | critique |
| Forte | faible | moyen | élevé | critique |
| Moyenne | faible | moyen | moyen | élevé |
| Faible | faible | faible | moyen | moyen |

Les quatre façons de **traiter** un risque :

- **réduire** : mettre en place des mesures (le plus courant) ;
- **transférer** : assurance cyber, sous-traitance ;
- **éviter** : renoncer à l'activité risquée ;
- **accepter** : risque résiduel faible, validé par la direction.

## La défense en profondeur

On empile **plusieurs couches de protection** indépendantes : si l'une cède, les autres tiennent.

```text
Utilisateurs     → sensibilisation, MFA, charte
Données          → chiffrement, sauvegardes, droits minimaux
Applications     → développement sécurisé, mises à jour
Postes/serveurs  → durcissement, antivirus/EDR, correctifs
Réseau interne   → segmentation (VLAN), filtrage
Périmètre        → pare-feu, DMZ, VPN
Physique         → badges, salle serveurs fermée
```

Principes associés :

- **moindre privilège** : chacun n'a que les droits nécessaires ;
- **cloisonnement** : séparer les réseaux et les rôles ;
- **sécurité par défaut** : tout est interdit sauf ce qui est autorisé.

## Le cadre réglementaire et les acteurs

- **RGPD** : protection des données personnelles, notification des violations à la CNIL sous 72 h.
- **Directive NIS 2** : obligations de cybersécurité pour les entités essentielles et importantes.
- **Code pénal** : sanctions des atteintes aux systèmes informatiques.
- **ANSSI** : autorité nationale, guides (« guide d'hygiène informatique » : 42 mesures).
- **cybermalveillance.gouv.fr** : assistance aux victimes.
- **CERT-FR** : alertes et avis de sécurité.
- **CVE** / **CVSS** : identifiants et scores de gravité des vulnérabilités publiques.

## QCM

```qcm
? Que signifie le « I » de DICP ?
- Identification
+ Intégrité
- Interopérabilité
- Isolation
> Intégrité : l'information n'a pas été modifiée de façon non autorisée.

? Une attaque DDoS rend un site marchand inaccessible. Quel critère est atteint ?
+ La disponibilité
- La confidentialité
- L'intégrité
- La preuve
> Les données ne sont ni volées ni modifiées, mais le service n'est plus accessible.

? Comment calcule-t-on généralement le niveau d'un risque ?
- Menace + vulnérabilité
+ Vraisemblance × gravité
- Nombre de serveurs × nombre d'utilisateurs
- Coût de la mesure − coût de l'incident
> On positionne ensuite chaque risque dans une matrice pour prioriser les actions.

? Souscrire une assurance cyber correspond à quel traitement du risque ?
- Réduire
+ Transférer
- Éviter
- Accepter
> L'impact financier est transféré à l'assureur, mais l'incident peut toujours se produire.

? Quelles mesures relèvent du principe de moindre privilège ?
+ Ne pas donner les droits administrateur aux utilisateurs
+ Utiliser un compte d'administration distinct du compte de travail quotidien
- Donner à tous l'accès à tous les partages pour simplifier
- Partager un compte unique entre les techniciens
> Chacun n'a que les droits strictement nécessaires à sa mission, et les actions restent attribuables.

? Un employé reçoit un mail imitant sa banque lui demandant ses identifiants. De quelle attaque s'agit-il ?
- Déni de service
+ Hameçonnage (phishing)
- Injection SQL
- Force brute
> Le phishing exploite la confiance de l'utilisateur ; la sensibilisation et la MFA sont les meilleures parades.
```
