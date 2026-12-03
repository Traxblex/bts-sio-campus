---
title: Supervision, journalisation et sauvegarde
summary: Superviser un parc avec SNMP et Zabbix, centraliser les journaux, définir une politique de sauvegarde (3-2-1, PRA/PCA) et automatiser les sauvegardes.
level: intermediaire
---
## Pourquoi superviser ?

La **supervision** surveille en continu l'état des équipements et services pour **détecter un problème avant les utilisateurs** : serveur arrêté, disque presque plein, lien saturé, certificat qui expire…

Elle s'inscrit dans la gestion des services informatiques (**ITIL**) : gestion des incidents, des problèmes, des changements.

## Que surveiller ?

| Élément | Indicateurs |
|---|---|
| Disponibilité | l'hôte répond-il au ping ? le service (HTTP, SMTP, DNS) répond-il ? |
| Performances | charge CPU, mémoire, espace disque, débit des interfaces |
| Services | processus lancés, temps de réponse d'une page |
| Sécurité | échecs de connexion, expiration des certificats, mises à jour en attente |
| Environnement | température de la salle serveurs, onduleur (UPS) |

Chaque indicateur a des **seuils** : *warning* (avertissement) et *critical* (critique), qui déclenchent des **alertes** (mail, SMS, messagerie).

## SNMP

**SNMP** (*Simple Network Management Protocol*, UDP 161, alertes sur UDP 162) permet d'interroger les équipements réseau.

| Élément | Rôle |
|---|---|
| Manager | le serveur de supervision qui interroge |
| Agent | le logiciel sur l'équipement qui répond |
| MIB | la base décrivant les informations disponibles |
| OID | identifiant d'une information (ex. `1.3.6.1.2.1.1.3.0` = durée de fonctionnement) |
| Trap | alerte envoyée spontanément par l'agent |

```bash
snmpwalk -v2c -c public 192.168.99.11 1.3.6.1.2.1.1     # informations système d'un switch
```

> **Attention** : SNMP v1 et v2c transmettent la « communauté » (le mot de passe) **en clair**. En production, on utilise **SNMPv3** (authentification et chiffrement) et on change la communauté `public`.

## Les outils de supervision

- **Zabbix** : très complet, agents pour Linux/Windows, modèles (*templates*) prêts à l'emploi, tableaux de bord, cartes du réseau.
- **Nagios / Centreon** : historiques, à base de « sondes » (plugins).
- **Prometheus + Grafana** : métriques et graphiques, très utilisé avec les conteneurs.
- **LibreNMS** : orienté réseau (découverte SNMP).

Démarche de mise en place avec Zabbix :

1. Installer le serveur Zabbix (avec sa base de données et son interface web).
2. Installer l'**agent** sur les serveurs (`apt install zabbix-agent2`), en indiquant l'adresse du serveur dans `/etc/zabbix/zabbix_agent2.conf` (`Server=` et `ServerActive=`).
3. Ajouter les hôtes dans l'interface, leur associer un **modèle** (Linux by Zabbix agent, Windows, Cisco SNMP…).
4. Définir les **déclencheurs** (triggers) et les **actions** (notification par mail).
5. Construire un tableau de bord.

## La journalisation centralisée

Chaque système produit des **journaux** (logs). Les centraliser sur un serveur permet de corréler les événements et de les conserver même si une machine est compromise.

- Linux : `journalctl` (systemd) et **rsyslog**. Pour envoyer vers un serveur central : `*.* @@192.168.30.40:514` dans `/etc/rsyslog.d/central.conf`.
- Windows : **Observateur d'événements** (journaux Système, Sécurité, Application) ; transfert d'événements (WEF).
- Analyse : suite **ELK** (Elasticsearch, Logstash, Kibana), **Graylog**, ou un **SIEM** (Wazuh) qui détecte les attaques.

```bash
journalctl -u ssh --since "1 hour ago"
grep "Failed password" /var/log/auth.log | tail
```

> **À retenir** : les horloges doivent être **synchronisées** (protocole **NTP**), sinon impossible de reconstituer la chronologie d'un incident.

## La sauvegarde

### Les types de sauvegarde

| Type | Contenu | Restauration |
|---|---|---|
| **Complète** | toutes les données | rapide : une seule sauvegarde à restaurer |
| **Incrémentale** | ce qui a changé depuis la **dernière sauvegarde** (quelle qu'elle soit) | complète + **toutes** les incrémentales |
| **Différentielle** | ce qui a changé depuis la **dernière complète** | complète + la **dernière** différentielle |

### La règle 3-2-1

- **3** copies des données (l'original + 2 sauvegardes) ;
- sur **2** supports différents ;
- dont **1** hors site (autre bâtiment, cloud).

On y ajoute souvent « **1** copie hors ligne ou immuable » et « **0** erreur à la restauration » (3-2-1-1-0) : c'est la meilleure protection contre les **rançongiciels**, qui chiffrent aussi les sauvegardes accessibles en réseau.

### RPO et RTO

- **RPO** (*Recovery Point Objective*) : la **perte de données maximale** acceptable. Une sauvegarde par nuit → RPO de 24 h.
- **RTO** (*Recovery Time Objective*) : la **durée d'interruption maximale** acceptable avant le redémarrage du service.

Ces objectifs, fixés avec les métiers, déterminent la fréquence des sauvegardes et la solution technique.

- **PCA** (plan de continuité d'activité) : continuer à fonctionner malgré l'incident (redondance, réplication, site de secours).
- **PRA** (plan de reprise d'activité) : redémarrer après l'incident (restauration).

### Automatiser une sauvegarde sous Linux

```bash
#!/bin/bash
# /usr/local/bin/sauvegarde.sh — sauvegarde de la base et des fichiers du site
set -euo pipefail
DATE=$(date +%F)
DEST=/srv/sauvegardes
mkdir -p "$DEST"

mysqldump --single-transaction --routines --triggers gsb | gzip > "$DEST/gsb-$DATE.sql.gz"
tar -czf "$DEST/www-$DATE.tar.gz" /var/www/intranet

# copie hors site par SSH
rsync -a "$DEST/" sauvegarde@192.168.200.5:/backups/srv-web/

# rotation : on garde 14 jours
find "$DEST" -type f -mtime +14 -delete
```

Planification avec **cron** (`sudo crontab -e`) :

```text
# min heure jour mois jour_semaine  commande
30 2 * * * /usr/local/bin/sauvegarde.sh >> /var/log/sauvegarde.log 2>&1
```

> **Piège** : une sauvegarde qui n'a **jamais été restaurée** n'est pas une sauvegarde fiable. Planifie des **tests de restauration** réguliers et documente la procédure.

Outils : Veeam (machines virtuelles), Bacula, BorgBackup, Proxmox Backup Server, sauvegarde Windows Server.

## QCM

```qcm
? Quel protocole est utilisé pour interroger l'état d'un switch ou d'un routeur ?
- SMTP
+ SNMP
- SSH uniquement
- DHCP
> SNMP permet au serveur de supervision de lire les compteurs (interfaces, CPU…) de l'équipement.

? Pourquoi préférer SNMPv3 ?
- Il est plus rapide
+ Il apporte l'authentification et le chiffrement
- Il fonctionne sans agent
- Il remplace le ping
> Les versions 1 et 2c transmettent la communauté en clair sur le réseau.

? Pour restaurer après une sauvegarde différentielle, que faut-il ?
- Toutes les sauvegardes différentielles
+ La dernière complète et la dernière différentielle
- Seulement la dernière différentielle
- La première incrémentale
> La différentielle contient tout ce qui a changé depuis la dernière complète.

? Que signifie la règle 3-2-1 ?
+ 3 copies, sur 2 supports différents, dont 1 hors site
- 3 sauvegardes par jour, 2 par semaine, 1 par mois
- 3 serveurs, 2 disques, 1 onduleur
- 3 administrateurs, 2 mots de passe, 1 coffre-fort
> C'est la règle de base d'une stratégie de sauvegarde résiliente.

? Une entreprise accepte de perdre au maximum 4 heures de données. De quel indicateur s'agit-il ?
+ RPO
- RTO
- SLA
- TTL
> Le RPO est la perte de données maximale admissible ; le RTO est la durée d'interruption maximale.

? Pourquoi synchroniser les horloges des serveurs avec NTP ?
- Pour accélérer le réseau
+ Pour pouvoir corréler les journaux dans le bon ordre chronologique
- Pour que le DHCP fonctionne
- Pour chiffrer les sauvegardes
> Sans horloges synchronisées, impossible de reconstituer la chronologie d'un incident (et Kerberos échoue en Active Directory).

? Quelles mesures protègent le mieux les sauvegardes contre un rançongiciel ?
+ Une copie hors ligne ou immuable
+ Des tests de restauration réguliers
- Un partage réseau accessible à tous les utilisateurs
- Garder une seule sauvegarde sur le même serveur
> Un rançongiciel chiffre tout ce qu'il peut atteindre ; une copie déconnectée ou non modifiable reste saine.
```
