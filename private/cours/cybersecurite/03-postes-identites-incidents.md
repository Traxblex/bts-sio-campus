---
title: Sécuriser les postes, les identités et gérer un incident
summary: Mots de passe et MFA, gestion des comptes et des droits, durcissement des postes et serveurs, gestion des correctifs, chiffrement, puis réponse à un incident de sécurité.
level: intermediaire
---
## L'identité, nouvelle frontière

La majorité des attaques commencent par un **compte compromis** (mot de passe volé, deviné ou réutilisé). Protéger les identités est donc la priorité.

### Les mots de passe

Recommandations actuelles (ANSSI, CNIL) :

- privilégier la **longueur** : au moins 12 caractères avec plusieurs types de caractères, ou une **phrase de passe** de plusieurs mots ;
- un mot de passe **unique par service** (une fuite ne doit pas en ouvrir d'autres) ;
- un **gestionnaire de mots de passe** (KeePassXC, Bitwarden) ;
- ne plus imposer de changement périodique arbitraire, mais changer **immédiatement** en cas de compromission ;
- **verrouiller** temporairement le compte après plusieurs échecs.

Côté serveur : stocker les mots de passe **hachés avec un algorithme lent et salé** (bcrypt, Argon2), jamais en clair ni en MD5.

### L'authentification multifacteur (MFA)

Combiner au moins deux facteurs de catégories différentes :

| Facteur | Exemples |
|---|---|
| Ce que je **sais** | mot de passe, code PIN |
| Ce que je **possède** | téléphone (application TOTP), clé de sécurité FIDO2, carte à puce |
| Ce que je **suis** | empreinte digitale, reconnaissance faciale |

> **À retenir** : la MFA bloque l'immense majorité des attaques sur les comptes. Les clés **FIDO2 / passkeys** résistent même au phishing, contrairement aux codes SMS.

### La gestion des comptes

- **Arrivée / départ** : procédure formalisée ; un compte est **désactivé le jour du départ**.
- **Revue des droits** régulière (les droits s'accumulent au fil des changements de poste).
- Comptes **administrateurs séparés** des comptes de travail quotidien, sans messagerie ni navigation web.
- Pas de comptes **partagés** ou génériques (impossible de savoir qui a fait quoi).
- Mot de passe **administrateur local unique** sur chaque poste (Windows **LAPS**).

## Durcir les postes et les serveurs

Le **durcissement** (*hardening*) consiste à réduire la **surface d'attaque** :

- désinstaller les logiciels et désactiver les services inutiles ;
- fermer les ports non utilisés (pare-feu local activé) ;
- retirer les droits administrateur aux utilisateurs ;
- **chiffrer les disques** (BitLocker sous Windows, LUKS sous Linux) : un portable volé ne livre pas ses données ;
- bloquer les macros des documents Office venant d'Internet ;
- contrôler les **périphériques USB** ;
- verrouiller automatiquement les sessions ;
- appliquer des configurations de référence (guides ANSSI, benchmarks CIS) par GPO ou par script.

### Les correctifs (patch management)

La plupart des attaques exploitent des **failles connues** pour lesquelles un correctif existe déjà.

1. **Inventorier** le parc (outil comme GLPI + agent).
2. **Suivre** les alertes (CERT-FR, éditeurs).
3. **Tester** les mises à jour sur un groupe pilote.
4. **Déployer** (WSUS / Intune pour Windows, `unattended-upgrades` ou Ansible pour Linux).
5. **Vérifier** que tout est à jour (rapports).

Les systèmes **en fin de support** (plus de correctifs) doivent être remplacés ou isolés.

### Antivirus et EDR

- **Antivirus** : détecte les fichiers malveillants connus (signatures).
- **EDR** (*Endpoint Detection and Response*) : surveille le **comportement** des postes (un processus qui chiffre des centaines de fichiers en une minute…), alerte, isole le poste du réseau à distance et aide à l'enquête.

## Le chiffrement en pratique

| Besoin | Solution |
|---|---|
| Données sur un disque | BitLocker, LUKS, FileVault |
| Fichier sensible à transmettre | archive chiffrée (7-Zip AES-256), mot de passe envoyé par un autre canal |
| Échanges web | HTTPS (TLS) |
| Messagerie | TLS entre serveurs ; S/MIME ou PGP pour chiffrer le contenu |
| Accès distant | SSH, VPN |
| Vérifier l'intégrité | empreinte (hachage SHA-256) |

```bash
sha256sum debian-12.iso        # comparer avec l'empreinte publiée par l'éditeur
```

## La sensibilisation

L'utilisateur est la première ligne de défense : formations courtes et régulières, **campagnes de faux phishing**, procédure rapide pour **signaler** un message suspect, culture du « je préfère vérifier ».

## Réagir à un incident

Un poste affiche une demande de rançon : que faire ?

1. **Isoler** : débrancher le câble réseau / couper le Wi-Fi du poste (ne pas l'éteindre : la mémoire contient des traces utiles à l'enquête).
2. **Alerter** : le responsable informatique / le RSSI, selon la procédure.
3. **Qualifier** : quelle étendue ? quels systèmes et quelles données touchés ?
4. **Contenir** : isoler les autres machines touchées, désactiver les comptes compromis, bloquer les adresses malveillantes sur le pare-feu.
5. **Préserver les preuves** : journaux, copie du disque, captures.
6. **Éradiquer et restaurer** : réinstaller les machines, restaurer depuis des sauvegardes **saines**, changer les mots de passe.
7. **Notifier** : CNIL sous 72 h si des données personnelles sont concernées, dépôt de plainte, information éventuelle des clients.
8. **Retour d'expérience** : comprendre la cause et corriger pour que cela ne se reproduise pas.

> **Piège** : payer la rançon est **déconseillé** par les autorités : aucune garantie de récupérer les données, financement des criminels, et l'entreprise devient une cible identifiée.

Ressources : **cybermalveillance.gouv.fr** (assistance et prestataires labellisés), **CERT-FR**, la plateforme de plainte en ligne pour les escroqueries.

## QCM

```qcm
? Quelles combinaisons constituent une authentification multifacteur ?
+ Mot de passe + code d'une application sur le téléphone
+ Carte à puce + code PIN
- Mot de passe + question secrète
- Deux mots de passe différents
> La MFA combine des facteurs de catégories différentes (savoir, posséder, être). Mot de passe et question secrète sont tous deux « ce que je sais ».

? Quelle méthode de stockage des mots de passe est correcte côté serveur ?
- En clair dans la base de données
- Haché avec MD5
+ Haché avec un algorithme lent et salé comme bcrypt ou Argon2
- Chiffré avec une clé stockée dans le même fichier
> MD5 est beaucoup trop rapide : des milliards d'essais par seconde sont possibles. bcrypt et Argon2 sont conçus pour être lents.

? Un salarié quitte l'entreprise vendredi. Quand faut-il désactiver son compte ?
- Un mois plus tard
+ Le jour de son départ
- Jamais, on le garde pour l'historique
- Quand son successeur arrive
> Un compte actif d'un ancien salarié est une porte d'entrée (vengeance, identifiants réutilisés…).

? Quel est l'intérêt principal de chiffrer le disque d'un ordinateur portable ?
- Accélérer le démarrage
+ Protéger les données en cas de vol ou de perte de l'appareil
- Empêcher les virus
- Remplacer l'antivirus
> Sans la clé, le disque est illisible même si on le branche sur un autre ordinateur.

? Un poste est infecté par un rançongiciel. Quelle est la première action ?
- L'éteindre immédiatement et le réinstaller
+ L'isoler du réseau
- Payer la rançon pour gagner du temps
- Attendre que l'antivirus finisse son analyse
> Isoler empêche la propagation ; garder le poste allumé préserve les traces en mémoire pour l'enquête.

? Que fait un EDR de plus qu'un antivirus classique ?
- Il chiffre les disques
+ Il analyse le comportement des processus et permet d'isoler un poste à distance
- Il remplace le pare-feu réseau
- Il sauvegarde automatiquement les fichiers
> L'EDR détecte des comportements suspects, même d'un logiciel malveillant inconnu, et aide à répondre à l'incident.
```
