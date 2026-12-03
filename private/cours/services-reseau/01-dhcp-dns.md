---
title: DHCP et DNS : configurer les services d'infrastructure
summary: Fonctionnement et configuration du DHCP (DORA, étendues, réservations, relais) et du DNS (résolution, zones, enregistrements), sous Windows Server et Linux.
level: intermediaire
---
## Le DHCP

Le **DHCP** (*Dynamic Host Configuration Protocol*) attribue automatiquement aux machines : une adresse IP, le masque, la **passerelle** et les **serveurs DNS**, pour une durée limitée (le **bail**).

### Le dialogue DORA (UDP 67 serveur / 68 client)

1. **D**iscover : le client diffuse « Y a-t-il un serveur DHCP ? » (il n'a pas encore d'IP : source 0.0.0.0, destination 255.255.255.255).
2. **O**ffer : le serveur propose une adresse.
3. **R**equest : le client demande officiellement cette adresse.
4. **A**ck : le serveur confirme. Le bail commence.

À la moitié du bail, le client demande un renouvellement.

### Vocabulaire

| Terme | Définition |
|---|---|
| Étendue (scope) | plage d'adresses distribuées pour un réseau |
| Exclusion | adresses de la plage à ne pas distribuer (serveurs, imprimantes en IP fixe) |
| Réservation | une IP toujours attribuée à la même adresse MAC |
| Options | passerelle (option 3), DNS (option 6), nom de domaine (option 15)… |
| Relais DHCP | transmet les requêtes DHCP d'un autre réseau / VLAN vers le serveur |

> **Attention** : les requêtes DHCP sont des **diffusions**, qui ne traversent pas les routeurs. Pour servir plusieurs VLAN avec un seul serveur, il faut un **relais DHCP** sur le routeur (`ip helper-address 192.168.30.10` chez Cisco).

### Configuration sous Linux (ISC Kea ou isc-dhcp-server)

Exemple avec `isc-dhcp-server` (`/etc/dhcp/dhcpd.conf`), encore très répandu en TP :

```text
default-lease-time 86400;
max-lease-time 172800;
authoritative;

subnet 192.168.10.0 netmask 255.255.255.0 {
  range 192.168.10.100 192.168.10.200;
  option routers 192.168.10.254;
  option domain-name-servers 192.168.30.10;
  option domain-name "gsb.local";
}

host imprimante-rh {
  hardware ethernet 00:1a:2b:3c:4d:5e;
  fixed-address 192.168.10.20;
}
```

```bash
sudo systemctl restart isc-dhcp-server
sudo journalctl -u isc-dhcp-server -f      # suivre les attributions
```

### Configuration sous Windows Server (PowerShell)

```powershell
Install-WindowsFeature DHCP -IncludeManagementTools
Add-DhcpServerv4Scope -Name "ADMIN" -StartRange 192.168.10.100 -EndRange 192.168.10.200 -SubnetMask 255.255.255.0
Set-DhcpServerv4OptionValue -ScopeId 192.168.10.0 -Router 192.168.10.254 -DnsServer 192.168.30.10 -DnsDomain "gsb.local"
Add-DhcpServerv4Reservation -ScopeId 192.168.10.0 -IPAddress 192.168.10.20 -ClientId "00-1A-2B-3C-4D-5E" -Name "imprimante-rh"
Add-DhcpServerInDC -DnsName "srv-ad.gsb.local"     # autorisation dans Active Directory
```

## Le DNS

Le **DNS** (*Domain Name System*) traduit les **noms** (`www.gsb.fr`) en **adresses IP**. C'est un annuaire **hiérarchique et distribué** (port 53, UDP et TCP).

### La hiérarchie

```text
                 . (racine)
        ┌────────┼────────┐
       fr       com      org        ← domaines de premier niveau (TLD)
        │
       gsb                          ← domaine
        │
   www   mail   intranet            ← hôtes / sous-domaines
```

### La résolution

1. Le poste demande `www.gsb.fr` à son **résolveur** DNS (celui donné par le DHCP).
2. S'il n'a pas la réponse en cache, le résolveur interroge un **serveur racine**, qui l'oriente vers les serveurs de `.fr`.
3. Les serveurs de `.fr` l'orientent vers les serveurs **faisant autorité** pour `gsb.fr`.
4. Ceux-ci donnent l'adresse IP. Le résolveur la met en cache (durée = **TTL**) et répond au poste.

Requête **récursive** (le poste dit : « trouve-moi la réponse complète ») ; requêtes **itératives** (le résolveur suit les renvois).

### Les enregistrements

| Type | Rôle | Exemple |
|---|---|---|
| **A** | nom → IPv4 | `www  A  203.0.113.10` |
| **AAAA** | nom → IPv6 | `www  AAAA  2001:db8::10` |
| **CNAME** | alias vers un autre nom | `intranet  CNAME  srv-web` |
| **MX** | serveur de messagerie du domaine (avec priorité) | `@  MX  10 mail` |
| **NS** | serveur faisant autorité pour la zone | `@  NS  ns1` |
| **PTR** | IP → nom (zone inverse) | `10  PTR  www.gsb.fr.` |
| **TXT** | texte libre (SPF, vérification de domaine) | `@  TXT  "v=spf1 mx -all"` |
| **SOA** | informations d'autorité de la zone (serveur principal, numéro de série) | |
| **SRV** | localise un service (utilisé par Active Directory) | `_ldap._tcp` |

### Une zone sous Linux (BIND 9)

`/etc/bind/named.conf.local` :

```text
zone "gsb.local" {
    type master;
    file "/etc/bind/db.gsb.local";
};
```

`/etc/bind/db.gsb.local` :

```text
$TTL 86400
@   IN  SOA  ns1.gsb.local. admin.gsb.local. (
            2026120201 ; numéro de série (à incrémenter à chaque modification)
            3600       ; refresh
            900        ; retry
            604800     ; expire
            86400 )    ; TTL négatif
@         IN  NS     ns1.gsb.local.
ns1       IN  A      192.168.30.10
srv-web   IN  A      192.168.30.20
intranet  IN  CNAME  srv-web
@         IN  MX 10  mail.gsb.local.
mail      IN  A      192.168.30.25
```

```bash
sudo named-checkzone gsb.local /etc/bind/db.gsb.local
sudo systemctl reload bind9
dig @192.168.30.10 intranet.gsb.local
```

> **Piège** : dans un fichier de zone, un nom **sans point final** est complété par le nom de la zone (`mail` → `mail.gsb.local.`). Un nom complet **doit finir par un point**, sinon on obtient `mail.gsb.local.gsb.local.`

### Sous Windows Server

```powershell
Add-DnsServerPrimaryZone -Name "gsb.local" -ReplicationScope "Domain"
Add-DnsServerResourceRecordA -ZoneName "gsb.local" -Name "srv-web" -IPv4Address 192.168.30.20
Add-DnsServerResourceRecordCName -ZoneName "gsb.local" -Name "intranet" -HostNameAlias "srv-web.gsb.local"
Resolve-DnsName intranet.gsb.local
```

## Diagnostic

| Problème | Commande |
|---|---|
| Ai-je reçu une adresse ? | `ipconfig /all`, `ip a` |
| Renouveler le bail | `ipconfig /release` puis `/renew` ; `sudo dhclient -r && sudo dhclient` |
| Le nom se résout-il ? | `nslookup intranet.gsb.local`, `dig intranet.gsb.local` |
| Vider le cache DNS | `ipconfig /flushdns` ; `resolvectl flush-caches` |

> **Méthode** : si `ping 192.168.30.20` fonctionne mais pas `ping srv-web.gsb.local`, le problème vient du **DNS**, pas du réseau.

## QCM

```qcm
? Dans quel ordre se déroulent les échanges DHCP ?
- Request, Offer, Discover, Ack
+ Discover, Offer, Request, Ack
- Discover, Request, Offer, Ack
- Offer, Discover, Ack, Request
> On retient DORA : Discover, Offer, Request, Acknowledge.

? Pourquoi faut-il un relais DHCP pour servir plusieurs VLAN avec un seul serveur ?
- Parce que le DHCP utilise TCP
+ Parce que les requêtes DHCP sont des diffusions, qui ne traversent pas les routeurs
- Parce qu'un serveur ne peut gérer qu'une étendue
- Parce que les VLAN bloquent le port 53
> Le relais (ip helper-address) reçoit la diffusion et la transmet en unicast au serveur DHCP.

? Comment garantir qu'une imprimante reçoive toujours la même adresse IP par DHCP ?
- Une exclusion
+ Une réservation basée sur son adresse MAC
- Un bail très court
- Un enregistrement CNAME
> La réservation associe une adresse MAC à une adresse IP précise de l'étendue.

? Quel enregistrement DNS indique le serveur de messagerie d'un domaine ?
- A
- CNAME
+ MX
- PTR
> MX (Mail eXchanger) pointe vers le serveur qui reçoit le courrier du domaine, avec une priorité.

? Quels enregistrements traduisent un nom en adresse IP ?
+ A
+ AAAA
- PTR
- NS
> A pour IPv4, AAAA pour IPv6. PTR fait l'inverse (adresse vers nom) et NS désigne un serveur DNS.

? Le ping par adresse IP fonctionne, mais pas le ping par nom. Quelle est la cause la plus probable ?
- Câble débranché
+ Problème de résolution DNS
- Mauvaise passerelle
- Bail DHCP expiré
> Si l'IP répond, la couche réseau fonctionne : c'est la traduction nom → IP qui échoue.

? Que faut-il faire après chaque modification d'un fichier de zone BIND ?
+ Incrémenter le numéro de série du SOA
+ Recharger le service (reload)
- Redémarrer tous les postes clients
- Supprimer le cache du serveur racine
> Le numéro de série permet aux serveurs secondaires de détecter la modification ; le reload fait relire la zone.
```
