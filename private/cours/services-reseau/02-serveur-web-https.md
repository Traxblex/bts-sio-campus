---
title: Serveur web, HTTPS et reverse proxy
summary: Installer et configurer Apache et Nginx sous Linux, héberger plusieurs sites, mettre en place HTTPS avec des certificats, et utiliser un reverse proxy.
level: intermediaire
---
## Le protocole HTTP

Le navigateur (client) envoie une **requête**, le serveur renvoie une **réponse** avec un **code de statut**.

```text
GET /index.php HTTP/1.1
Host: intranet.gsb.local
User-Agent: Mozilla/5.0

HTTP/1.1 200 OK
Content-Type: text/html; charset=utf-8
...
```

Codes : 2xx succès (200), 3xx redirection (301, 302), 4xx erreur client (401, 403, 404), 5xx erreur serveur (500, 502, 503).

## Apache sous Debian / Ubuntu

```bash
sudo apt update && sudo apt install apache2 php libapache2-mod-php php-mysql
sudo systemctl enable --now apache2
systemctl status apache2
```

| Élément | Emplacement |
|---|---|
| Racine web par défaut | `/var/www/html` |
| Configuration globale | `/etc/apache2/apache2.conf` |
| Sites disponibles / activés | `/etc/apache2/sites-available/`, `sites-enabled/` |
| Journaux | `/var/log/apache2/access.log`, `error.log` |

### Héberger plusieurs sites : les hôtes virtuels

`/etc/apache2/sites-available/intranet.conf` :

```text
<VirtualHost *:80>
    ServerName intranet.gsb.local
    DocumentRoot /var/www/intranet/public
    <Directory /var/www/intranet/public>
        AllowOverride All
        Require all granted
    </Directory>
    ErrorLog ${APACHE_LOG_DIR}/intranet-error.log
    CustomLog ${APACHE_LOG_DIR}/intranet-access.log combined
</VirtualHost>
```

```bash
sudo mkdir -p /var/www/intranet/public
sudo chown -R www-data:www-data /var/www/intranet
sudo a2ensite intranet.conf
sudo a2enmod rewrite
sudo apache2ctl configtest          # vérifier la syntaxe
sudo systemctl reload apache2
```

Le serveur choisit le site grâce à l'en-tête `Host` de la requête : plusieurs sites partagent ainsi la même adresse IP. Il faut bien sûr un enregistrement DNS pour chaque nom.

## Nginx

Nginx est très utilisé pour sa performance et comme **reverse proxy**. Avec PHP, il passe par **PHP-FPM**.

`/etc/nginx/sites-available/intranet` :

```text
server {
    listen 80;
    server_name intranet.gsb.local;
    root /var/www/intranet/public;
    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }

    location ~ /\. { deny all; }      # bloque .env, .git…
}
```

```bash
sudo ln -s /etc/nginx/sites-available/intranet /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
```

## HTTPS et certificats

**HTTPS** = HTTP dans un tunnel **TLS** (port 443). Il garantit :

- la **confidentialité** (chiffrement) ;
- l'**intégrité** (pas de modification en route) ;
- l'**authentification** du serveur (le certificat prouve son identité).

Un **certificat** contient le nom du site, sa **clé publique**, une date d'expiration, et la **signature** d'une **autorité de certification** (AC) en qui le navigateur a confiance.

| Type de certificat | Usage |
|---|---|
| Autosigné | tests uniquement : alerte dans le navigateur |
| AC interne (PKI de l'entreprise, ex. AD CS) | sites internes ; l'AC est déployée sur les postes par GPO |
| Let's Encrypt (gratuit, automatisé) | sites publics |
| AC commerciale | sites publics, validations étendues |

### Certificat Let's Encrypt (site public)

```bash
sudo apt install certbot python3-certbot-apache
sudo certbot --apache -d www.gsb.fr          # obtient, installe et renouvelle automatiquement
```

### Certificat autosigné pour un TP

```bash
sudo openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
  -keyout /etc/ssl/private/intranet.key -out /etc/ssl/certs/intranet.crt \
  -subj "/CN=intranet.gsb.local"
```

```text
<VirtualHost *:443>
    ServerName intranet.gsb.local
    DocumentRoot /var/www/intranet/public
    SSLEngine on
    SSLCertificateFile /etc/ssl/certs/intranet.crt
    SSLCertificateKeyFile /etc/ssl/private/intranet.key
</VirtualHost>

<VirtualHost *:80>
    ServerName intranet.gsb.local
    Redirect permanent / https://intranet.gsb.local/
</VirtualHost>
```

```bash
sudo a2enmod ssl && sudo systemctl reload apache2
```

> **Attention** : la **clé privée** ne doit jamais quitter le serveur ni être lisible par d'autres utilisateurs (`chmod 600`).

## Durcir le serveur web

- Masquer la version : `ServerTokens Prod` et `ServerSignature Off` (Apache), `server_tokens off;` (Nginx).
- Désactiver le listage des répertoires (`Options -Indexes`).
- Activer les en-têtes de sécurité : `Strict-Transport-Security` (HSTS), `X-Content-Type-Options: nosniff`, `Content-Security-Policy`.
- Ne servir que le dossier `public/` d'une application.
- Mettre à jour régulièrement (`apt upgrade`) et surveiller les journaux.

## Le reverse proxy

Un **reverse proxy** reçoit les requêtes des clients et les transmet à un ou plusieurs serveurs internes.

Intérêts : un point d'entrée unique, la gestion centralisée de HTTPS, la **répartition de charge**, le cache, la protection des serveurs internes (qui ne sont pas exposés).

```text
upstream app_gsb {
    server 192.168.30.21:8080;
    server 192.168.30.22:8080;          # répartition de charge entre deux serveurs
}

server {
    listen 443 ssl;
    server_name app.gsb.fr;
    ssl_certificate     /etc/letsencrypt/live/app.gsb.fr/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/app.gsb.fr/privkey.pem;

    location / {
        proxy_pass http://app_gsb;
        proxy_set_header Host $host;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto https;
    }
}
```

> **À retenir** : **proxy** (direct) = au service des **clients** internes qui sortent vers Internet (filtrage, cache) ; **reverse proxy** = au service des **serveurs**, devant eux.

## QCM

```qcm
? Comment Apache sait-il quel site afficher quand plusieurs hôtes virtuels partagent la même IP ?
- Grâce au port source du client
+ Grâce à l'en-tête Host de la requête HTTP
- Grâce à l'adresse MAC du client
- C'est impossible, il faut une IP par site
> Le navigateur envoie le nom demandé dans l'en-tête Host ; Apache le compare aux ServerName.

? Quelles garanties apporte HTTPS ?
+ La confidentialité des échanges
+ L'authentification du serveur
+ L'intégrité des données
- L'absence de faille dans l'application web
> TLS protège le transport, mais une injection SQL dans l'application reste possible même en HTTPS.

? Quelle commande vérifie la syntaxe de la configuration Nginx avant de la recharger ?
- nginx --check
+ nginx -t
- systemctl test nginx
- apache2ctl configtest
> `nginx -t` teste la configuration ; `apache2ctl configtest` est l'équivalent pour Apache.

? Que se passe-t-il avec un certificat autosigné ?
- Le site n'est pas chiffré
+ Le navigateur affiche une alerte car aucune autorité de confiance ne l'a signé
- Le certificat expire au bout d'une heure
- Le site n'est accessible qu'en HTTP
> Le chiffrement fonctionne, mais l'identité du serveur n'est garantie par personne.

? Quel est le rôle d'un reverse proxy ?
- Permettre aux postes internes de sortir sur Internet
+ Recevoir les requêtes des clients et les transmettre aux serveurs internes
- Attribuer les noms DNS
- Remplacer le pare-feu
> Il se place devant les serveurs : point d'entrée unique, HTTPS centralisé, répartition de charge.

? Dans quel fichier trouver les erreurs PHP ou Apache d'un site sous Debian ?
- /etc/apache2/apache2.conf
+ /var/log/apache2/error.log
- /var/www/html/index.php
- /etc/hosts
> Les journaux d'Apache sont dans /var/log/apache2/ (ou dans le fichier défini par ErrorLog du VirtualHost).
```
