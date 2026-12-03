---
title: Sécuriser le réseau : pare-feu, DMZ, VPN et Wi-Fi
summary: Filtrage par pare-feu (règles, états), architecture avec DMZ, segmentation, VPN site à site et nomade, sécurisation du Wi-Fi (WPA3, 802.1X) et détection d'intrusion.
level: intermediaire
---
## Le pare-feu

Un **pare-feu** (firewall) filtre le trafic entre plusieurs zones selon des **règles** : source, destination, protocole, port, et action (autoriser / refuser).

| N° | Source | Destination | Service | Action |
|---|---|---|---|---|
| 1 | LAN (192.168.10.0/24) | Internet | HTTP, HTTPS, DNS | Autoriser |
| 2 | Internet | Serveur web DMZ (172.16.0.10) | HTTPS (443) | Autoriser |
| 3 | DMZ | LAN | tout | **Refuser** |
| 4 | LAN admin (192.168.99.0/24) | DMZ | SSH (22) | Autoriser |
| 5 | tout | tout | tout | **Refuser** (règle par défaut) |

> **À retenir** : les règles sont lues **de haut en bas**, la première qui correspond s'applique. La dernière règle est toujours « tout refuser » : on n'autorise que ce qui est nécessaire (**liste blanche**).

**Pare-feu à états** (*stateful*) : il mémorise les connexions établies. Si le LAN ouvre une connexion vers Internet, la réponse est autorisée automatiquement, sans règle dans l'autre sens.

**Pare-feu nouvelle génération** (NGFW) : il analyse aussi les **applications** et le contenu (filtrage web, antivirus, prévention d'intrusion).

Solutions : **pfSense**, **OPNsense** (libres), Stormshield (français), Fortinet, Palo Alto. Sous Linux : `nftables` / `iptables`, `ufw`.

## La DMZ

La **DMZ** (zone démilitarisée) est un réseau intermédiaire qui héberge les serveurs **accessibles depuis Internet** (web, messagerie, reverse proxy).

```text
                  Internet
                     │
              ┌──────┴──────┐
              │  Pare-feu   │
              └──┬───────┬──┘
                 │       │
     ┌───────────┘       └───────────┐
   DMZ (172.16.0.0/24)            LAN (192.168.0.0/16)
   serveur web, reverse proxy     postes, AD, fichiers, base de données
```

Si un serveur de la DMZ est piraté, l'attaquant **ne peut pas rebondir** vers le réseau interne : le pare-feu interdit les connexions DMZ → LAN.

## La segmentation

On découpe le réseau interne en **zones** selon le niveau de sensibilité (VLAN + filtrage entre eux) : utilisateurs, serveurs, administration, invités, téléphonie, objets connectés/caméras. Un poste compromis ne voit alors pas tout le réseau.

Le réseau d'**administration** (accès aux interfaces de gestion des switchs, hyperviseurs, pare-feu) est réservé aux postes des administrateurs.

## Le VPN

Un **VPN** (*Virtual Private Network*) crée un **tunnel chiffré** à travers Internet.

| Type | Usage | Technologies |
|---|---|---|
| **Site à site** | relier deux sites de l'entreprise de façon permanente | **IPsec**, WireGuard |
| **Accès nomade** (client à site) | télétravailleur qui accède au réseau interne | OpenVPN, WireGuard, IPsec IKEv2, VPN SSL |

```text
# Exemple : configuration WireGuard d'un poste nomade (wg0.conf)
[Interface]
PrivateKey = <clé privée du poste>
Address = 10.8.0.2/32
DNS = 192.168.30.10

[Peer]
PublicKey = <clé publique du serveur>
Endpoint = vpn.gsb.fr:51820
AllowedIPs = 192.168.0.0/16        # seul le trafic vers le réseau interne passe dans le tunnel
```

> **Attention** : le VPN donne accès au cœur du réseau : il doit être protégé par une **authentification forte** (MFA, certificats) et les droits des utilisateurs VPN doivent être filtrés.

L'approche **Zero Trust** va plus loin : ne jamais faire confiance par défaut, même à l'intérieur du réseau ; vérifier l'identité, l'état du poste et les droits à **chaque accès**.

## Sécuriser le Wi-Fi

| Protocole | Sécurité |
|---|---|
| WEP | **cassé** en quelques minutes : interdit |
| WPA / WPA2-TKIP | obsolètes |
| **WPA2-AES** | correct avec un mot de passe long |
| **WPA3** | recommandé (protection contre les attaques par dictionnaire hors ligne) |

- **Personnel (PSK)** : une clé partagée par tous — adapté à la maison.
- **Entreprise (802.1X)** : chaque utilisateur s'authentifie avec ses propres identifiants ou un certificat, vérifiés par un serveur **RADIUS** (NPS sous Windows, FreeRADIUS) relié à l'annuaire. Un départ = un compte désactivé, sans changer la clé de tous.
- Un **SSID invités** isolé dans son VLAN, avec accès Internet uniquement.
- Changer les identifiants par défaut des bornes, mettre à jour leur firmware.

## Détecter les intrusions

- **IDS** (système de détection d'intrusion) : analyse le trafic et **alerte** (Suricata, Snort).
- **IPS** (prévention) : détecte et **bloque**.
- **SIEM** : centralise les journaux de toutes les sources et corrèle les événements (Wazuh, Splunk).
- **Honeypot** : leurre destiné à attirer et étudier les attaquants.

## QCM

```qcm
? Dans quel ordre un pare-feu applique-t-il ses règles ?
- De la plus récente à la plus ancienne
+ De haut en bas : la première règle qui correspond s'applique
- Il applique toutes les règles et garde la plus permissive
- Au hasard
> D'où l'importance de placer les règles précises avant les règles générales, et un refus global à la fin.

? Pourquoi placer le serveur web public dans une DMZ ?
- Pour qu'il soit plus rapide
+ Pour qu'un serveur compromis ne permette pas d'accéder au réseau interne
- Parce qu'un serveur web ne peut pas être dans le LAN
- Pour éviter d'acheter un certificat
> Le pare-feu interdit les connexions de la DMZ vers le LAN : l'attaquant reste bloqué dans la DMZ.

? Quelle technologie permet à un télétravailleur d'accéder de façon sécurisée au réseau de l'entreprise ?
- Un VLAN
+ Un VPN
- Un serveur DHCP
- Un switch de niveau 3
> Le VPN crée un tunnel chiffré entre le poste et le réseau de l'entreprise.

? Quel protocole Wi-Fi doit être absolument proscrit ?
+ WEP
- WPA3
- WPA2-AES
- WPA2-Entreprise
> WEP se casse en quelques minutes avec des outils accessibles à tous.

? Quels sont les avantages du Wi-Fi en mode Entreprise (802.1X) ?
+ Chaque utilisateur s'authentifie avec ses propres identifiants
+ On peut retirer l'accès d'une personne sans changer la clé de tout le monde
- Il n'y a plus besoin de chiffrement
- Il fonctionne sans serveur d'authentification
> L'authentification passe par un serveur RADIUS relié à l'annuaire de l'entreprise.

? Quelle est la différence entre un IDS et un IPS ?
- L'IDS chiffre le trafic, l'IPS le déchiffre
+ L'IDS détecte et alerte, l'IPS peut en plus bloquer le trafic malveillant
- Ce sont deux noms du même outil
- L'IPS ne fonctionne que pour le Wi-Fi
> Un IPS placé en coupure peut stopper une attaque en cours ; un IDS se contente d'alerter.
```
