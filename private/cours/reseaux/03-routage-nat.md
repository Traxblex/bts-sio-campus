---
title: Routage, NAT et accès à Internet
summary: Table de routage, routes statiques et par défaut, routage dynamique (RIP, OSPF), NAT/PAT, redirection de ports et configuration Cisco.
level: intermediaire
---
## Le rôle du routeur

Un routeur relie **plusieurs réseaux IP** et choisit, pour chaque paquet, l'interface de sortie grâce à sa **table de routage**. Chaque interface du routeur appartient à un réseau différent.

Pour une machine, la **passerelle par défaut** est l'adresse du routeur à qui envoyer tout ce qui n'est pas dans son propre réseau.

## La table de routage

| Réseau de destination | Masque | Passerelle (next hop) | Interface | Origine |
|---|---|---|---|---|
| 192.168.10.0 | /24 | – | G0/0 | directement connecté (C) |
| 10.0.0.0 | /30 | – | S0/0 | directement connecté (C) |
| 192.168.50.0 | /24 | 10.0.0.2 | S0/0 | statique (S) |
| 0.0.0.0 | /0 | 10.0.0.2 | S0/0 | route par défaut (S*) |

Règle de choix : la route dont le **préfixe correspond le plus longuement** à la destination (*longest prefix match*). La route par défaut `0.0.0.0/0` correspond à tout et sert de dernier recours.

## Routes statiques

```text
R1(config)# ip route 192.168.50.0 255.255.255.0 10.0.0.2
R1(config)# ip route 0.0.0.0 0.0.0.0 203.0.113.1        ! route par défaut vers le FAI
R1# show ip route
```

Sous Linux :

```bash
ip route add 192.168.50.0/24 via 10.0.0.2
ip route add default via 192.168.1.254
```

Sous Windows : `route add 192.168.50.0 mask 255.255.255.0 10.0.0.2 -p`.

> **Attention** : le routage doit fonctionner **dans les deux sens**. Si R1 connaît le chemin vers le réseau de R2 mais pas l'inverse, le ping échoue (la réponse ne revient pas).

## Le routage dynamique

Les routeurs **échangent automatiquement** leurs routes et s'adaptent aux pannes.

| | RIP v2 | OSPF |
|---|---|---|
| Type | à vecteur de distance | à état de liens |
| Métrique | nombre de sauts (max 15) | coût (selon la bande passante) |
| Convergence | lente | rapide |
| Usage | petits réseaux, pédagogie | entreprises |
| Algorithme | Bellman-Ford | **Dijkstra** (plus court chemin) |

Configuration OSPF de base :

```text
R1(config)# router ospf 1
R1(config-router)# router-id 1.1.1.1
R1(config-router)# network 192.168.10.0 0.0.0.255 area 0
R1(config-router)# network 10.0.0.0 0.0.0.3 area 0
R1(config-router)# passive-interface g0/0      ! pas d'annonces OSPF vers les postes
```

Le `0.0.0.255` est un **masque générique** (wildcard) : l'inverse du masque de sous-réseau.

La **distance administrative** départage deux sources de routes pour un même réseau : connectée 0, statique 1, OSPF 110, RIP 120 (la plus petite gagne).

## Le NAT

Les adresses privées ne sont pas routées sur Internet. Le **NAT** (*Network Address Translation*) remplace l'adresse source privée par l'adresse publique du routeur.

- **NAT statique** : une adresse privée ↔ une adresse publique (pour un serveur).
- **PAT / NAT surchargé** (le plus courant, celui de ta box) : toutes les machines partagent **une seule IP publique** ; le routeur les distingue grâce aux **ports**.

```text
Table PAT
Interne             →  Externe
192.168.1.10:51000  →  203.0.113.5:62001
192.168.1.11:51000  →  203.0.113.5:62002
```

Configuration PAT sur Cisco :

```text
R1(config)# access-list 1 permit 192.168.0.0 0.0.255.255
R1(config)# interface g0/0
R1(config-if)# ip nat inside
R1(config)# interface g0/1
R1(config-if)# ip nat outside
R1(config)# ip nat inside source list 1 interface g0/1 overload
R1# show ip nat translations
```

## Redirection de ports (NAT de destination)

Pour rendre un serveur interne accessible depuis Internet, on redirige un port de l'IP publique vers lui :

```text
R1(config)# ip nat inside source static tcp 192.168.30.10 443 203.0.113.5 443
```

> **À retenir** : le serveur exposé devrait être placé dans une **DMZ** (zone isolée du réseau interne) : voir le cours de cybersécurité réseau.

## Les listes de contrôle d'accès (ACL)

Une ACL filtre les paquets sur un routeur :

```text
! Interdire au réseau invités (VLAN 40) d'accéder aux serveurs, autoriser le reste
R1(config)# ip access-list extended INVITES
R1(config-ext-nacl)# deny ip 192.168.40.0 0.0.0.255 192.168.30.0 0.0.0.255
R1(config-ext-nacl)# permit ip any any
R1(config)# interface g0/0.40
R1(config-subif)# ip access-group INVITES in
```

Les règles sont lues **dans l'ordre** ; la première qui correspond s'applique. Il y a un **refus implicite** à la fin de toute ACL.

## Méthode de dépannage

1. `show ip interface brief` : les interfaces sont-elles **up/up** et bien adressées ?
2. `show ip route` : la route vers la destination existe-t-elle ? Et la route retour sur l'autre routeur ?
3. `ping` et `traceroute` depuis le routeur : jusqu'où ça passe ?
4. ACL ou NAT qui bloquerait ? `show access-lists`, `show ip nat translations`.

## QCM

```qcm
? Quelle route est utilisée quand aucune autre ne correspond à la destination ?
- La route connectée
+ La route par défaut 0.0.0.0/0
- La route OSPF
- La route vers 127.0.0.1
> La route par défaut correspond à toutes les destinations, mais avec le préfixe le plus court : elle ne sert qu'en dernier recours.

? Un routeur a une route vers 10.1.0.0/16 et une vers 10.1.5.0/24. Pour joindre 10.1.5.20, laquelle utilise-t-il ?
- 10.1.0.0/16
+ 10.1.5.0/24
- Les deux, en alternance
- Aucune
> Règle du préfixe le plus long : /24 est plus précis que /16.

? Quel protocole de routage utilise l'algorithme de Dijkstra ?
- RIP
+ OSPF
- ARP
- STP
> OSPF est un protocole à état de liens : chaque routeur connaît la topologie et calcule les plus courts chemins avec Dijkstra.

? Que permet le PAT (NAT surchargé) ?
- Attribuer automatiquement des adresses IP
+ Partager une seule adresse publique entre plusieurs machines grâce aux ports
- Chiffrer le trafic vers Internet
- Relier deux VLAN
> Le routeur réécrit l'adresse et le port source, et garde la correspondance dans sa table de traduction.

? Quel est le masque générique (wildcard) correspondant à 255.255.255.252 ?
- 255.255.255.0
+ 0.0.0.3
- 0.0.0.252
- 0.0.0.255
> Le wildcard est l'inverse du masque : 255 − 252 = 3.

? Le ping de PC1 vers PC2 (deux réseaux différents) échoue alors que R1 a une route vers le réseau de PC2. Quelles causes sont possibles ?
+ R2 n'a pas de route retour vers le réseau de PC1
+ PC2 n'a pas de passerelle par défaut configurée
- PC1 et PC2 n'ont pas la même adresse MAC
- Le serveur DNS est arrêté
> Le paquet aller arrive, mais la réponse ne sait pas revenir. Un ping vers une adresse IP n'utilise pas le DNS.
```
