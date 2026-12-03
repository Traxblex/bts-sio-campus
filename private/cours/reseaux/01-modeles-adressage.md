---
title: Modèles OSI / TCP-IP et adressage IP
summary: Les couches réseau, l'encapsulation, les adresses MAC et IP, les classes privées, le découpage en sous-réseaux (VLSM) et les bases d'IPv6.
level: debutant
---
## Pourquoi des modèles en couches ?

Faire communiquer deux machines implique beaucoup de problèmes différents : signal électrique, adressage, fiabilité, format des données… On les découpe en **couches** : chacune rend un service à la couche du dessus et utilise celle du dessous.

## Le modèle OSI et le modèle TCP/IP

| N° | Couche OSI | Rôle | TCP/IP | Exemples | Unité (PDU) | Matériel |
|---|---|---|---|---|---|---|
| 7 | Application | services pour l'utilisateur | Application | HTTP, DNS, SMTP, SSH | données | |
| 6 | Présentation | format, chiffrement | Application | TLS, encodage | données | |
| 5 | Session | dialogue | Application | | données | |
| 4 | Transport | communication de bout en bout, ports | Transport | **TCP**, **UDP** | segment | pare-feu |
| 3 | Réseau | adressage logique, routage | Internet | **IP**, ICMP | paquet | **routeur** |
| 2 | Liaison | adressage physique, trame | Accès réseau | **Ethernet**, Wi-Fi, ARP | trame | **commutateur** |
| 1 | Physique | transmission des bits | Accès réseau | câble, fibre, ondes | bit | concentrateur, câble |

> **Astuce** : moyen mnémotechnique (de 1 à 7) : « **P**our **L**e **R**éseau, **T**out **S**e **P**asse **A**utomatiquement ».

## L'encapsulation

Quand tu envoies une page web, chaque couche ajoute son **en-tête** :

```text
[ Données HTTP ]
[ En-tête TCP | Données HTTP ]                              → segment (ports 49152 → 443)
[ En-tête IP | En-tête TCP | Données ]                       → paquet (IP src → IP dst)
[ En-tête Ethernet | IP | TCP | Données | FCS ]              → trame (MAC src → MAC dst)
```

À la réception, chaque couche retire son en-tête : c'est la **désencapsulation**.

## TCP ou UDP ?

| | TCP | UDP |
|---|---|---|
| Connexion | oui (poignée de main en 3 temps : SYN, SYN-ACK, ACK) | non |
| Fiabilité | accusés de réception, retransmission, ordre garanti | aucune garantie |
| Vitesse | plus lent | plus rapide |
| Usages | web, mail, SSH, transfert de fichiers | DNS, DHCP, VoIP, streaming, jeux |

Ports à connaître : 20/21 FTP, 22 SSH, 23 Telnet, 25 SMTP, 53 DNS, 67/68 DHCP, 80 HTTP, 110 POP3, 143 IMAP, 161 SNMP, 389 LDAP, 443 HTTPS, 445 SMB, 3306 MySQL, 3389 RDP.

## Adresse MAC et adresse IP

- **Adresse MAC** (couche 2) : 48 bits, gravée dans la carte réseau, ex. `00:1A:2B:3C:4D:5E`. Elle sert dans le **réseau local**.
- **Adresse IP** (couche 3) : logique, attribuée selon le réseau. Elle permet d'aller **d'un réseau à un autre**.
- **ARP** fait le lien : « Qui a l'IP 192.168.1.1 ? Réponds à ma MAC. »

## L'adressage IPv4

Une adresse IPv4 = 32 bits = 4 octets. Le **masque** indique la partie réseau (bits à 1) et la partie hôte (bits à 0).

| Notation CIDR | Masque | Hôtes utilisables |
|---|---|---|
| /8 | 255.0.0.0 | 16 777 214 |
| /16 | 255.255.0.0 | 65 534 |
| /24 | 255.255.255.0 | 254 |
| /25 | 255.255.255.128 | 126 |
| /26 | 255.255.255.192 | 62 |
| /27 | 255.255.255.224 | 30 |
| /28 | 255.255.255.240 | 14 |
| /30 | 255.255.255.252 | 2 (liaison entre deux routeurs) |

Formule : nombre d'hôtes = **2^(32 − préfixe) − 2** (on retire l'adresse réseau et l'adresse de diffusion).

**Plages privées** (RFC 1918, non routées sur Internet) : `10.0.0.0/8`, `172.16.0.0/12`, `192.168.0.0/16`. Autres adresses spéciales : `127.0.0.1` (boucle locale), `169.254.x.x` (APIPA : pas de réponse DHCP).

## Le découpage en sous-réseaux (VLSM)

**Énoncé type** : l'entreprise dispose de `192.168.10.0/24` et veut trois sous-réseaux : Production (100 postes), Administration (50 postes), Serveurs (10 postes).

**Méthode** : on traite les sous-réseaux du **plus grand au plus petit**.

| Sous-réseau | Besoin | Préfixe | Adresse réseau | 1ʳᵉ – dernière utilisable | Diffusion |
|---|---|---|---|---|---|
| Production | 100 | /25 (126) | 192.168.10.0 | .1 – .126 | 192.168.10.127 |
| Administration | 50 | /26 (62) | 192.168.10.128 | .129 – .190 | 192.168.10.191 |
| Serveurs | 10 | /28 (14) | 192.168.10.192 | .193 – .206 | 192.168.10.207 |

Il reste `192.168.10.208/28` et suivants pour de futurs besoins.

> **À retenir** : la **passerelle** par défaut est généralement la première (ou la dernière) adresse utilisable du sous-réseau, attribuée au routeur.

## IPv6 en bref

- 128 bits, écrits en 8 groupes hexadécimaux : `2001:0db8:0000:0000:0000:ff00:0042:8329` → abrégé `2001:db8::ff00:42:8329` (on supprime les zéros de tête et une seule suite de groupes nuls avec `::`).
- Préfixe habituel d'un réseau : **/64**.
- Types : `fe80::/10` lien local (automatique), `2000::/3` globales, `fc00::/7` uniques locales, `::1` boucle locale.
- Plus de diffusion (broadcast) : remplacée par le multicast. Configuration automatique possible (SLAAC).

## Les commandes de diagnostic

| Windows | Linux | Rôle |
|---|---|---|
| `ipconfig /all` | `ip a` | configuration IP |
| `ping 8.8.8.8` | `ping -c 4 8.8.8.8` | tester la joignabilité (ICMP) |
| `tracert` | `traceroute` | routeurs traversés |
| `nslookup` | `dig` | interroger le DNS |
| `arp -a` | `ip neigh` | table ARP |
| `netstat -an` | `ss -tulpn` | connexions et ports ouverts |
| `route print` | `ip route` | table de routage |

> **Méthode** : diagnostiquer de bas en haut : câble/lien → IP et masque → ping passerelle → ping IP externe → résolution DNS.

## QCM

```qcm
? À quelle couche du modèle OSI travaille un routeur ?
- Couche 2 – Liaison
+ Couche 3 – Réseau
- Couche 4 – Transport
- Couche 7 – Application
> Le routeur lit l'adresse IP (couche 3) pour choisir le chemin du paquet. Le commutateur, lui, travaille en couche 2 avec les adresses MAC.

? Combien d'hôtes peut-on adresser dans un réseau /26 ?
- 64
+ 62
- 30
- 126
> 2^(32−26) − 2 = 64 − 2 = 62 : on retire l'adresse réseau et l'adresse de diffusion.

? Quels protocoles utilisent principalement UDP ?
+ DNS (requêtes classiques)
+ DHCP
- SSH
- HTTPS
> SSH et HTTPS ont besoin d'une connexion fiable (TCP). DNS et DHCP privilégient la rapidité avec UDP.

? Quelle est l'adresse de diffusion du réseau 192.168.10.128/26 ?
- 192.168.10.255
+ 192.168.10.191
- 192.168.10.192
- 192.168.10.127
> Un /26 contient 64 adresses : de .128 à .191. La dernière (.191) est l'adresse de diffusion.

? Un poste obtient l'adresse 169.254.12.7. Que peut-on en déduire ?
- Il est correctement configuré par le DHCP
+ Il n'a pas reçu de réponse d'un serveur DHCP
- Il est connecté directement à Internet
- C'est une adresse IPv6
> 169.254.0.0/16 est la plage APIPA, attribuée automatiquement quand aucun serveur DHCP ne répond.

? Quelle adresse appartient à une plage privée ?
- 172.32.5.1
+ 172.20.5.1
- 192.169.1.1
- 11.0.0.1
> La plage privée 172.16.0.0/12 va de 172.16.0.0 à 172.31.255.255.

? Quel protocole fait la correspondance entre une adresse IP et une adresse MAC ?
- DNS
- DHCP
+ ARP
- ICMP
> ARP (Address Resolution Protocol) demande « qui a cette IP ? » sur le réseau local et obtient l'adresse MAC correspondante.
```
