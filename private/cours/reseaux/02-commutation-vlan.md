---
title: Commutation, VLAN et configuration d'un switch
summary: Fonctionnement d'un commutateur, table MAC, VLAN, ports access et trunk (802.1Q), Spanning Tree, agrégation de liens et configuration Cisco.
level: intermediaire
---
## Le commutateur (switch)

Un commutateur relie les équipements d'un même réseau local. Contrairement à l'ancien concentrateur (hub) qui répétait tout sur tous les ports, il envoie chaque trame **uniquement vers le port du destinataire**.

Il apprend grâce à sa **table d'adresses MAC** (table CAM) :

1. une trame arrive sur le port 3 depuis la MAC `AA` → il note « `AA` est derrière le port 3 » ;
2. il cherche la MAC de destination dans sa table : s'il la connaît, il envoie sur le bon port ; sinon il **inonde** tous les ports (sauf celui d'arrivée) ;
3. les trames de diffusion (destination `FF:FF:FF:FF:FF:FF`) sont toujours envoyées à tous.

> **À retenir** : un switch sépare les **domaines de collision** (un par port) mais pas le **domaine de diffusion** : une diffusion atteint toutes les machines… sauf si on crée des VLAN.

## Les VLAN

Un **VLAN** (*Virtual LAN*) découpe **logiquement** un commutateur physique en plusieurs réseaux indépendants.

Avantages :

- **sécurité** : le VLAN Comptabilité ne voit pas le VLAN Invités ;
- **performance** : moins de trafic de diffusion ;
- **souplesse** : un poste change de VLAN par configuration, sans recâblage.

Deux machines dans des VLAN différents ne communiquent **qu'en passant par un routeur** (ou un commutateur de niveau 3), où l'on peut filtrer le trafic.

| VLAN | Nom | Réseau |
|---|---|---|
| 10 | ADMIN | 192.168.10.0/24 |
| 20 | PROD | 192.168.20.0/24 |
| 30 | SERVEURS | 192.168.30.0/24 |
| 99 | GESTION | 192.168.99.0/24 (administration des équipements) |

## Ports access et trunk

- **Port access** : appartient à **un seul VLAN**, relié à un poste, une imprimante.
- **Port trunk** : transporte **plusieurs VLAN** entre deux switchs ou vers un routeur. Les trames sont **étiquetées** (*taggées*) avec le numéro de VLAN selon la norme **IEEE 802.1Q** (étiquette de 4 octets insérée dans la trame).
- Le **VLAN natif** circule sans étiquette sur un trunk (VLAN 1 par défaut, à changer par sécurité).

## Configuration Cisco

```text
Switch> enable
Switch# configure terminal
Switch(config)# hostname SW-ETAGE1

! Création des VLAN
SW-ETAGE1(config)# vlan 10
SW-ETAGE1(config-vlan)# name ADMIN
SW-ETAGE1(config-vlan)# vlan 20
SW-ETAGE1(config-vlan)# name PROD
SW-ETAGE1(config-vlan)# exit

! Ports access (postes)
SW-ETAGE1(config)# interface range fastEthernet 0/1 - 12
SW-ETAGE1(config-if-range)# switchport mode access
SW-ETAGE1(config-if-range)# switchport access vlan 10
SW-ETAGE1(config-if-range)# exit
SW-ETAGE1(config)# interface range fastEthernet 0/13 - 22
SW-ETAGE1(config-if-range)# switchport mode access
SW-ETAGE1(config-if-range)# switchport access vlan 20

! Port trunk vers le cœur de réseau
SW-ETAGE1(config)# interface gigabitEthernet 0/1
SW-ETAGE1(config-if)# switchport mode trunk
SW-ETAGE1(config-if)# switchport trunk allowed vlan 10,20,99
SW-ETAGE1(config-if)# switchport trunk native vlan 999

! Adresse de gestion
SW-ETAGE1(config)# interface vlan 99
SW-ETAGE1(config-if)# ip address 192.168.99.11 255.255.255.0
SW-ETAGE1(config-if)# no shutdown
SW-ETAGE1(config)# ip default-gateway 192.168.99.254

SW-ETAGE1# copy running-config startup-config
```

Vérifications : `show vlan brief`, `show interfaces trunk`, `show mac address-table`, `show running-config`.

> **Attention** : sans `copy running-config startup-config` (ou `write memory`), la configuration est **perdue au redémarrage**.

## Le routage inter-VLAN

**Router-on-a-stick** : un seul lien trunk vers le routeur, découpé en sous-interfaces.

```text
Router(config)# interface gigabitEthernet 0/0.10
Router(config-subif)# encapsulation dot1Q 10
Router(config-subif)# ip address 192.168.10.254 255.255.255.0
Router(config)# interface gigabitEthernet 0/0.20
Router(config-subif)# encapsulation dot1Q 20
Router(config-subif)# ip address 192.168.20.254 255.255.255.0
Router(config)# interface gigabitEthernet 0/0
Router(config-if)# no shutdown
```

Dans les réseaux plus importants, on utilise un **commutateur de niveau 3** avec des interfaces virtuelles (SVI : `interface vlan 10` + `ip routing`).

## Spanning Tree (STP)

Pour la **redondance**, on relie les switchs par plusieurs chemins… ce qui crée des **boucles** : une trame de diffusion tournerait à l'infini (tempête de diffusion) et paralyserait le réseau.

Le protocole **Spanning Tree** (802.1D, et sa version rapide **RSTP** 802.1w) :

1. élit un **pont racine** (le switch de plus petite priorité/MAC) ;
2. calcule le meilleur chemin de chaque switch vers la racine ;
3. **bloque** les ports redondants, qui se réactivent si un lien tombe.

Bonne pratique : choisir soi-même la racine (`spanning-tree vlan 10 priority 4096`) et activer `portfast` + `bpduguard` sur les ports des postes.

## Agrégation de liens

L'**agrégation** (EtherChannel chez Cisco, protocole LACP 802.3ad) regroupe plusieurs liens physiques en un lien logique : plus de **débit** et une **tolérance aux pannes**, sans boucle.

## Sécuriser les ports

- **Port security** : limiter le nombre d'adresses MAC par port (`switchport port-security maximum 2`).
- Désactiver les ports inutilisés (`shutdown`) et les placer dans un VLAN « poubelle ».
- **802.1X** : authentifier l'équipement avant de lui ouvrir le port (avec un serveur RADIUS).
- Administration par **SSH** uniquement, pas Telnet.

## QCM

```qcm
? Que fait un switch lorsqu'il ne connaît pas encore l'adresse MAC de destination ?
- Il détruit la trame
+ Il envoie la trame sur tous les ports sauf celui d'arrivée
- Il la renvoie à l'expéditeur
- Il demande l'adresse au serveur DNS
> C'est l'inondation (flooding). Quand le destinataire répondra, le switch apprendra sur quel port il se trouve.

? Quelle norme permet d'étiqueter les trames sur un lien trunk ?
- 802.11
+ 802.1Q
- 802.3af
- 802.1X
> 802.1Q insère une étiquette contenant le numéro de VLAN. 802.11 est le Wi-Fi, 802.1X l'authentification des ports, 802.3af l'alimentation électrique (PoE).

? Deux postes sont dans des VLAN différents sur le même switch. Que faut-il pour qu'ils communiquent ?
- Rien, ils sont sur le même switch
- Un câble croisé
+ Un routeur ou un commutateur de niveau 3
- Désactiver le Spanning Tree
> Chaque VLAN est un réseau IP distinct : il faut une fonction de routage pour passer de l'un à l'autre.

? Quel est le rôle du protocole Spanning Tree ?
- Chiffrer les trames
+ Éviter les boucles en bloquant des liens redondants
- Attribuer les adresses IP
- Augmenter le débit en agrégeant des liens
> STP détecte les boucles et bloque certains ports, qui se réactivent en cas de panne d'un lien.

? Quelles commandes permettent de vérifier la configuration des VLAN sur un switch Cisco ?
+ show vlan brief
+ show interfaces trunk
- ipconfig /all
- show ip dhcp binding
> `show vlan brief` liste les VLAN et leurs ports access ; `show interfaces trunk` montre les trunks et les VLAN autorisés.

? Que se passe-t-il au redémarrage si on oublie `copy running-config startup-config` ?
- Rien, la configuration est sauvegardée automatiquement
+ Les modifications sont perdues
- Le switch refuse de redémarrer
- Seuls les VLAN sont perdus
> La running-config est en mémoire vive ; seule la startup-config (en NVRAM) est relue au démarrage.
```
