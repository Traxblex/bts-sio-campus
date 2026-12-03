---
title: Administration Linux : les essentiels
summary: Arborescence, commandes de base, utilisateurs et groupes, droits, paquets, services systemd, réseau, SSH par clé et pare-feu.
level: debutant
---
## L'arborescence

Sous Linux, tout part de la racine `/`. Il n'y a pas de lettres de lecteurs.

| Dossier | Contenu |
|---|---|
| `/etc` | fichiers de **configuration** |
| `/home` | dossiers personnels des utilisateurs |
| `/root` | dossier de l'administrateur root |
| `/var` | données variables : journaux (`/var/log`), sites web (`/var/www`) |
| `/usr` | programmes et bibliothèques |
| `/bin`, `/sbin` | commandes essentielles |
| `/tmp` | fichiers temporaires |
| `/dev` | périphériques (`/dev/sda`) |
| `/mnt`, `/media` | points de montage |

## Les commandes de base

| Commande | Rôle |
|---|---|
| `pwd` | dossier courant |
| `ls -la` | lister (y compris fichiers cachés, avec détails) |
| `cd /etc` | changer de dossier (`cd ..` remonte, `cd ~` va au dossier personnel) |
| `mkdir -p a/b` | créer des dossiers |
| `cp -r src dest` / `mv` / `rm -r` | copier / déplacer-renommer / supprimer |
| `cat`, `less`, `head`, `tail -f` | lire un fichier (`tail -f` suit un journal en direct) |
| `nano fichier` | éditer un fichier |
| `grep -ri "erreur" /var/log` | chercher un texte |
| `find / -name "*.conf"` | chercher des fichiers |
| `df -h` / `du -sh dossier` | espace disque / taille d'un dossier |
| `top` / `htop` / `ps aux` | processus |
| `man commande` | manuel |

Redirections et tubes :

```bash
ls /etc > liste.txt          # écrit la sortie dans un fichier (écrase)
echo "ligne" >> liste.txt    # ajoute à la fin
cat /var/log/syslog | grep -i error | wc -l    # nombre de lignes contenant "error"
```

## Utilisateurs et groupes

```bash
sudo adduser alice                  # créer un utilisateur (interactif)
sudo usermod -aG sudo alice         # ajouter au groupe sudo (administrateurs)
sudo groupadd compta
sudo usermod -aG compta alice
id alice                            # voir ses groupes
sudo passwd alice                   # changer son mot de passe
sudo deluser --remove-home bob
```

Les comptes sont dans `/etc/passwd`, les mots de passe hachés dans `/etc/shadow` (lisible par root uniquement), les groupes dans `/etc/group`.

> **À retenir** : on ne travaille pas connecté en `root`. On utilise un compte normal et `sudo` pour les commandes d'administration : c'est tracé et ça limite les erreurs.

## Les droits

```text
-rwxr-x---  1 alice compta  4096 déc. 2 10:00 rapport.sh
│└┬┘└┬┘└┬┘    │     │
│ │  │  │     │     └─ groupe propriétaire
│ │  │  │     └─ utilisateur propriétaire
│ │  │  └─ autres : aucun droit
│ │  └─ groupe : lecture + exécution
│ └─ propriétaire : lecture + écriture + exécution
└─ type : - fichier, d dossier, l lien
```

| Droit | Fichier | Dossier | Valeur |
|---|---|---|---|
| r | lire | lister le contenu | 4 |
| w | modifier | créer/supprimer des fichiers dedans | 2 |
| x | exécuter | entrer dans le dossier | 1 |

```bash
chmod 750 rapport.sh          # rwx r-x ---
chmod u+x script.sh           # ajoute l'exécution au propriétaire
chown alice:compta rapport.sh # change propriétaire et groupe
chmod -R 770 /srv/partage/compta
```

> **Piège** : `chmod 777` (tout le monde peut tout faire) n'est **jamais** une solution, même « pour que ça marche ».

## Les paquets (Debian / Ubuntu)

```bash
sudo apt update                 # met à jour la liste des paquets
sudo apt upgrade                # installe les mises à jour
sudo apt install nginx          # installe un paquet
sudo apt remove --purge nginx   # désinstalle (avec la configuration)
apt search php                  # chercher
```

Sur Red Hat / Rocky Linux : `dnf install`, `dnf update`.

## Les services avec systemd

```bash
sudo systemctl status ssh       # état
sudo systemctl start|stop|restart|reload ssh
sudo systemctl enable ssh       # démarrage automatique au boot
journalctl -u ssh -f            # journaux du service en direct
systemctl list-units --type=service --state=running
```

## La configuration réseau

```bash
ip a                            # adresses
ip route                        # routes
cat /etc/resolv.conf            # serveurs DNS
hostnamectl set-hostname srv-web
```

Adresse fixe sur Debian (`/etc/network/interfaces`) :

```text
auto ens18
iface ens18 inet static
    address 192.168.30.20/24
    gateway 192.168.30.254
    dns-nameservers 192.168.30.10
```

Sur Ubuntu, c'est **Netplan** (`/etc/netplan/*.yaml`, puis `sudo netplan apply`).

## SSH et authentification par clé

```bash
# Sur le poste de l'administrateur
ssh-keygen -t ed25519 -C "admin@gsb"
ssh-copy-id alice@192.168.30.20
ssh alice@192.168.30.20
```

Durcissement dans `/etc/ssh/sshd_config` :

```text
PermitRootLogin no
PasswordAuthentication no      # clés uniquement (après avoir vérifié que la clé fonctionne !)
AllowUsers alice
```

```bash
sudo systemctl reload ssh
```

## Le pare-feu local

```bash
sudo apt install ufw
sudo ufw default deny incoming
sudo ufw allow 22/tcp
sudo ufw allow 80,443/tcp
sudo ufw enable
sudo ufw status verbose
```

> **Attention** : sur un serveur distant, autorise SSH **avant** d'activer le pare-feu, sinon tu perds l'accès.

## QCM

```qcm
? Dans quel dossier se trouvent les fichiers de configuration du système ?
- /var
+ /etc
- /home
- /usr/bin
> /etc contient la configuration (réseau, services, utilisateurs…). Les journaux sont dans /var/log.

? Quels droits donne `chmod 640 fichier` ?
- Propriétaire rwx, groupe r, autres rien
+ Propriétaire rw-, groupe r--, autres ---
- Propriétaire r--, groupe rw-, autres ---
- Tout le monde en lecture
> 6 = 4 + 2 (lecture + écriture), 4 = lecture, 0 = aucun droit.

? Quelle commande active le démarrage automatique d'un service au boot ?
- systemctl start nginx
+ systemctl enable nginx
- service nginx boot
- apt enable nginx
> `start` le lance maintenant ; `enable` le lance automatiquement aux prochains démarrages (`enable --now` fait les deux).

? Où sont stockés les mots de passe hachés des utilisateurs ?
- /etc/passwd
+ /etc/shadow
- /etc/group
- /home/utilisateur/.password
> /etc/passwd est lisible par tous et ne contient plus les hachés, qui sont dans /etc/shadow (root uniquement).

? Quelles bonnes pratiques renforcent la sécurité de SSH ?
+ Interdire la connexion directe de root
+ Utiliser l'authentification par clé
- Utiliser Telnet à la place
- Donner le droit 777 au dossier .ssh
> PermitRootLogin no et PasswordAuthentication no (avec des clés) bloquent la plupart des attaques par force brute.

? Quelle commande suit en direct les nouvelles lignes d'un journal ?
- cat -live /var/log/syslog
+ tail -f /var/log/syslog
- head -n /var/log/syslog
- grep -f /var/log/syslog
> `tail -f` (follow) affiche les nouvelles lignes au fur et à mesure. Avec systemd : `journalctl -f`.
```
