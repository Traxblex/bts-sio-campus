---
title: Virtualisation et conteneurs
summary: Hyperviseurs de type 1 et 2, Proxmox VE, réseau et stockage des machines virtuelles, haute disponibilité, puis conteneurs Docker et Docker Compose.
level: intermediaire
---
## Pourquoi virtualiser ?

La **virtualisation** fait fonctionner plusieurs **machines virtuelles** (VM), chacune avec son propre système d'exploitation, sur un même serveur physique.

| Avantage | Explication |
|---|---|
| Économies | moins de serveurs physiques, d'énergie, de place |
| Souplesse | créer une VM en quelques minutes, à partir d'un **modèle** |
| Sauvegarde | instantanés (*snapshots*) et sauvegarde de la VM entière |
| Disponibilité | migration à chaud d'une VM vers un autre hôte, redémarrage automatique en cas de panne |
| Isolation | une VM compromise ou plantée n'affecte pas les autres |

## Les hyperviseurs

| | Type 1 (« bare metal ») | Type 2 (hébergé) |
|---|---|---|
| S'installe | directement sur le matériel | sur un système d'exploitation existant |
| Usage | production, datacenter | poste de travail, tests, TP |
| Exemples | **Proxmox VE**, VMware ESXi, Hyper-V, XCP-ng | VirtualBox, VMware Workstation, UTM |

Les processeurs doivent supporter la virtualisation matérielle (**Intel VT-x / AMD-V**, à activer dans le BIOS/UEFI).

## Proxmox VE

Proxmox VE est un hyperviseur libre basé sur Debian, très utilisé en BTS SIO et dans les PME. Il gère :

- des **VM** avec KVM (n'importe quel système) ;
- des **conteneurs LXC** (des Linux légers partageant le noyau de l'hôte) ;
- une interface web (`https://IP:8006`), les sauvegardes, les clusters et la haute disponibilité.

## Le réseau des VM

L'hyperviseur crée des **commutateurs virtuels** (des *bridges* sous Linux : `vmbr0`).

| Mode (vocabulaire VirtualBox) | Comportement |
|---|---|
| **Accès par pont** (bridge) | la VM est sur le réseau physique, comme un poste physique |
| **NAT** | la VM sort par l'IP de l'hôte, mais n'est pas joignable depuis le réseau |
| **Réseau interne** | les VM communiquent entre elles uniquement (idéal pour un labo isolé) |
| **Réseau privé hôte** | VM ↔ hôte uniquement |

En production, on associe chaque carte virtuelle à un **VLAN** (*VLAN tag* sur l'interface de la VM, bridge « VLAN aware »).

> **Exemple** de labo SISR : une VM **pfSense** avec deux cartes (WAN en pont, LAN en réseau interne) qui sert de routeur/pare-feu à des VM Windows Server et Debian placées sur le réseau interne.

## Le stockage

- Disques virtuels : fichiers `qcow2` (Proxmox/KVM), `vmdk` (VMware), `vhdx` (Hyper-V), `vdi` (VirtualBox).
- **Provisionnement dynamique** (*thin*) : le fichier grossit au fur et à mesure ; **fixe** (*thick*) : l'espace est réservé dès le départ.
- Stockage **partagé** (NAS/SAN via NFS, iSCSI, ou Ceph) : indispensable pour la migration à chaud et la haute disponibilité.
- **RAID** pour la tolérance aux pannes de disques : RAID 1 (miroir), RAID 5 (parité, une panne tolérée), RAID 10 (miroir + agrégat).

> **Piège** : un **snapshot n'est pas une sauvegarde** : il dépend du disque d'origine et disparaît avec lui. On l'utilise avant une mise à jour risquée, puis on le supprime.

## La haute disponibilité

Un **cluster** de plusieurs hyperviseurs avec un stockage partagé permet :

- la **migration à chaud** (*live migration*) d'une VM d'un hôte à l'autre sans interruption ;
- le **redémarrage automatique** des VM d'un hôte en panne sur les autres hôtes (HA) ;
- un **quorum** (nombre minimal de nœuds d'accord) pour éviter que deux moitiés du cluster démarrent la même VM : d'où un nombre impair de nœuds (3 au minimum).

## Les conteneurs

Un **conteneur** isole une **application** et ses dépendances, mais **partage le noyau** du système hôte.

| | Machine virtuelle | Conteneur |
|---|---|---|
| Contient | un OS complet | l'application et ses bibliothèques |
| Démarrage | dizaines de secondes | une seconde |
| Taille | plusieurs Go | quelques dizaines de Mo |
| Isolation | forte (noyau séparé) | plus légère (noyau partagé) |
| Usage | serveurs, systèmes différents | microservices, déploiement d'applications, CI/CD |

## Docker

```bash
docker run -d --name web -p 8080:80 nginx       # lance un conteneur nginx, port 8080 de l'hôte → 80
docker ps                                        # conteneurs en cours
docker logs -f web
docker exec -it web bash                         # ouvrir un shell dans le conteneur
docker stop web && docker rm web
docker images
```

- **Image** : modèle en lecture seule (ex. `php:8.3-apache`), téléchargé depuis un registre (Docker Hub).
- **Conteneur** : instance en cours d'exécution d'une image.
- **Volume** : stockage persistant (les données d'un conteneur disparaissent avec lui sinon).

### Construire sa propre image

```text
# Dockerfile
FROM php:8.3-apache
RUN docker-php-ext-install pdo_mysql
COPY . /var/www/html/
EXPOSE 80
```

```bash
docker build -t gsb-app:1.0 .
```

### Docker Compose : une application complète

```yaml
# compose.yaml
services:
  app:
    build: .
    ports:
      - "8080:80"
    environment:
      DB_HOST: db
    depends_on:
      - db
  db:
    image: mysql:8.4
    environment:
      MYSQL_DATABASE: gsb
      MYSQL_ROOT_PASSWORD: ${DB_ROOT_PASSWORD}
    volumes:
      - db_data:/var/lib/mysql
volumes:
  db_data:
```

```bash
docker compose up -d
docker compose logs -f
docker compose down
```

Les conteneurs d'un même fichier Compose se joignent par leur **nom de service** (`db`), grâce au DNS interne de Docker.

> **Attention** : ne mets jamais de mot de passe en clair dans une image ou dans un dépôt Git ; utilise des variables d'environnement (fichier `.env` non versionné) ou des secrets.

## QCM

```qcm
? Quel hyperviseur est de type 1 ?
- VirtualBox
+ Proxmox VE
- VMware Workstation
- UTM
> Un hyperviseur de type 1 s'installe directement sur le matériel. VirtualBox et Workstation fonctionnent au-dessus d'un OS.

? Dans quel mode réseau une VM est-elle visible sur le réseau physique comme un poste physique ?
- NAT
+ Accès par pont (bridge)
- Réseau interne
- Réseau privé hôte
> En pont, la VM obtient une adresse du réseau physique (par exemple via le DHCP de l'entreprise).

? Pourquoi un snapshot ne remplace-t-il pas une sauvegarde ?
- Il est trop volumineux
+ Il dépend du disque d'origine et disparaît s'il est perdu
- Il ne fonctionne qu'avec Windows
- Il ne peut pas être restauré
> Le snapshot enregistre les différences par rapport au disque : si le stockage tombe, tout est perdu.

? Quelle différence principale existe entre un conteneur et une machine virtuelle ?
+ Le conteneur partage le noyau du système hôte
- Le conteneur contient un système d'exploitation complet
- La VM démarre plus vite qu'un conteneur
- Un conteneur ne peut pas utiliser le réseau
> C'est ce qui rend les conteneurs légers et rapides, mais avec une isolation moins forte.

? Que fait la commande `docker run -d -p 8080:80 nginx` ?
- Elle construit une image nginx
+ Elle lance un conteneur nginx en arrière-plan, accessible sur le port 8080 de l'hôte
- Elle ouvre le port 80 du pare-feu
- Elle supprime le conteneur nginx
> -d = détaché (arrière-plan), -p hôte:conteneur = publication de port.

? Que faut-il pour migrer une VM à chaud d'un hôte à l'autre dans un cluster ?
+ Un stockage partagé (ou répliqué) entre les hôtes
+ Un réseau reliant les hôtes du cluster
- Éteindre la VM
- Réinstaller le système invité
> La mémoire de la VM est copiée par le réseau ; ses disques doivent être accessibles depuis le nouvel hôte.
```
