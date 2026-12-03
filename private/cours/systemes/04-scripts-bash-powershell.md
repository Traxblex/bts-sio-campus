---
title: Automatiser avec Bash et PowerShell
summary: Écrire des scripts d'administration : variables, conditions, boucles, fonctions, arguments, lecture de fichiers CSV, planification avec cron et le planificateur de tâches.
level: intermediaire
---
## Pourquoi scripter ?

Un administrateur répète souvent les mêmes tâches : créer des comptes, vérifier l'espace disque, sauvegarder, nettoyer des journaux. Un **script** les rend **rapides, fiables et reproductibles**, et il documente la procédure.

## Bash : les bases

```bash
#!/bin/bash
# Mon premier script : bonjour.sh
nom="Léa"
echo "Bonjour $nom, nous sommes le $(date +%d/%m/%Y)"
```

```bash
chmod +x bonjour.sh
./bonjour.sh
```

| Élément | Syntaxe |
|---|---|
| Variable | `nom="valeur"` (pas d'espace autour de `=`), utilisation `"$nom"` |
| Résultat d'une commande | `nb=$(wc -l < /etc/passwd)` |
| Arguments du script | `$1`, `$2`… ; `$#` = nombre d'arguments ; `$@` = tous |
| Code de retour | `$?` (0 = succès) |
| Lecture clavier | `read -p "Nom : " nom` |

> **Astuce** : commence tes scripts par `set -euo pipefail` : le script s'arrête à la première erreur ou variable non définie, au lieu de continuer à l'aveugle.

### Conditions

```bash
if [ "$#" -ne 1 ]; then
    echo "Usage : $0 <utilisateur>" >&2
    exit 1
fi

if id "$1" &>/dev/null; then
    echo "L'utilisateur $1 existe"
else
    echo "L'utilisateur $1 n'existe pas"
fi

if [ -f /etc/nginx/nginx.conf ]; then echo "nginx est configuré"; fi
```

Tests : `-f` fichier existe, `-d` dossier existe, `-z` chaîne vide, `=` / `!=` chaînes, `-eq -ne -lt -le -gt -ge` nombres.

### Boucles et fonctions

```bash
for serveur in srv-web srv-ad1 srv-fic; do
    if ping -c 1 -W 1 "$serveur" &>/dev/null; then
        echo "OK : $serveur répond"
    else
        echo "ECHEC : $serveur ne répond pas"
    fi
done

verifier_disque() {
    local seuil=$1
    df -h --output=pcent,target | tail -n +2 | while read -r pourcent point; do
        valeur=${pourcent%\%}
        if [ "$valeur" -ge "$seuil" ]; then
            echo "ALERTE : $point est plein à $pourcent"
        fi
    done
}
verifier_disque 80
```

### Exemple : créer des comptes depuis un CSV

```bash
#!/bin/bash
# creer_comptes.sh — fichier : prenom;nom;groupe
set -euo pipefail
while IFS=';' read -r prenom nom groupe; do
    login=$(echo "${prenom:0:1}$nom" | tr '[:upper:]' '[:lower:]')
    if id "$login" &>/dev/null; then
        echo "$login existe déjà, ignoré"
        continue
    fi
    getent group "$groupe" >/dev/null || groupadd "$groupe"
    useradd -m -s /bin/bash -G "$groupe" "$login"
    mdp=$(openssl rand -base64 12)
    echo "$login:$mdp" | chpasswd
    chage -d 0 "$login"                     # changement obligatoire à la 1re connexion
    echo "$login;$mdp" >> /root/comptes_crees.csv
done < "$1"
chmod 600 /root/comptes_crees.csv
```

## PowerShell : les bases

PowerShell manipule des **objets** (pas du texte) : on peut filtrer, trier et sélectionner des propriétés.

```powershell
$nom = "Léa"
Write-Output "Bonjour $nom, nous sommes le $(Get-Date -Format 'dd/MM/yyyy')"

Get-Service | Where-Object Status -eq 'Running' | Sort-Object DisplayName | Select-Object -First 5
Get-Process | Sort-Object CPU -Descending | Select-Object -First 3 Name, CPU
Get-ChildItem C:\Logs -Recurse -Filter *.log | Where-Object LastWriteTime -lt (Get-Date).AddDays(-30) | Remove-Item -WhatIf
```

| Élément | Syntaxe |
|---|---|
| Verbe-Nom | `Get-`, `Set-`, `New-`, `Remove-` + nom |
| Aide | `Get-Help Get-Service -Examples`, `Get-Command *ADUser*` |
| Pipeline | la barre verticale (*pipe*) transmet des **objets** d'une commande à la suivante |
| Objet courant | `$_` (ou `$PSItem`) |
| Comparaisons | `-eq -ne -lt -gt -like -match` |
| Tester sans exécuter | `-WhatIf` |

### Conditions, boucles, fonctions

```powershell
param([int]$Seuil = 80)

function Test-Disque {
    param([int]$Seuil)
    Get-Volume | Where-Object DriveLetter | ForEach-Object {
        $pct = [math]::Round(100 - ($_.SizeRemaining / $_.Size * 100))
        if ($pct -ge $Seuil) {
            Write-Warning "Disque $($_.DriveLetter): plein à $pct %"
        } else {
            Write-Host "Disque $($_.DriveLetter): $pct % OK" -ForegroundColor Green
        }
    }
}

$serveurs = "SRV-AD1", "SRV-FIC", "SRV-WEB"
foreach ($s in $serveurs) {
    if (Test-Connection $s -Count 1 -Quiet) { "$s répond" } else { "$s injoignable" }
}

Test-Disque -Seuil $Seuil
```

### Gestion des erreurs

```powershell
try {
    New-ADUser -Name "Test" -SamAccountName "test" -ErrorAction Stop
} catch {
    Write-Error "Création impossible : $($_.Exception.Message)"
}
```

### Exporter un rapport

```powershell
Get-ADUser -Filter * -Properties LastLogonDate |
  Where-Object LastLogonDate -lt (Get-Date).AddDays(-90) |
  Select-Object Name, SamAccountName, LastLogonDate |
  Export-Csv C:\Rapports\comptes_inactifs.csv -NoTypeInformation -Delimiter ";" -Encoding UTF8
```

> **Attention** : par défaut, Windows peut bloquer l'exécution des scripts. `Get-ExecutionPolicy` permet de voir la politique ; en entreprise, on signe les scripts plutôt que de tout autoriser.

## Planifier les scripts

**Linux : cron**

```text
# crontab -e   →   minute heure jour mois jour_semaine commande
0 7 * * 1-5   /usr/local/bin/verif_serveurs.sh >> /var/log/verif.log 2>&1
*/15 * * * *  /usr/local/bin/verif_disque.sh
```

(On peut aussi utiliser les *timers* systemd.)

**Windows : planificateur de tâches**

```powershell
$action  = New-ScheduledTaskAction -Execute "powershell.exe" -Argument "-File C:\Scripts\Test-Disque.ps1"
$trigger = New-ScheduledTaskTrigger -Daily -At 7am
Register-ScheduledTask -TaskName "Verif disques" -Action $action -Trigger $trigger -User "SYSTEM"
```

## Bonnes pratiques

- Commenter et documenter les paramètres attendus.
- Tester sur une machine de test, utiliser `-WhatIf` / `echo` avant les actions destructrices.
- Journaliser ce que fait le script.
- Ne jamais écrire de mot de passe en clair dans un script : coffre-fort, variables d'environnement ou comptes de service.
- Versionner ses scripts avec **Git**.

## QCM

```qcm
? Que contient la variable `$1` dans un script Bash ?
- Le nom du script
+ Le premier argument passé au script
- Le code de retour de la dernière commande
- Le nombre d'arguments
> `$0` est le nom du script, `$#` le nombre d'arguments et `$?` le code de retour.

? Quel est l'intérêt de `set -euo pipefail` au début d'un script Bash ?
+ Arrêter le script dès qu'une commande échoue ou qu'une variable n'est pas définie
- Accélérer l'exécution
- Exécuter le script en tant que root
- Afficher les couleurs
> Sans cela, le script continue après une erreur et peut faire des dégâts (par exemple supprimer au mauvais endroit).

? Quelle particularité distingue PowerShell de Bash ?
- PowerShell ne fonctionne que sous Linux
+ Le pipeline de PowerShell transmet des objets et non du texte
- PowerShell n'a pas de boucles
- PowerShell ne peut pas lire de fichiers CSV
> On filtre donc sur des propriétés (`Where-Object Status -eq 'Running'`) au lieu de découper du texte.

? Que fait le paramètre `-WhatIf` en PowerShell ?
- Il exécute la commande deux fois
+ Il montre ce que la commande ferait, sans rien modifier
- Il demande le mot de passe administrateur
- Il enregistre la commande dans un journal
> Indispensable avant un `Remove-Item` ou une modification en masse.

? Que signifie la ligne cron `0 7 * * 1-5 /script.sh` ?
- Toutes les 7 minutes
+ À 7 h 00 du lundi au vendredi
- Le 7 de chaque mois
- À 0 h 07 tous les jours
> Les champs sont : minute (0), heure (7), jour du mois (*), mois (*), jour de la semaine (1-5 = lundi à vendredi).

? Quelles pratiques sont recommandées pour un script d'administration ?
+ Le versionner avec Git
+ Journaliser ses actions
- Y écrire le mot de passe administrateur en clair
- Le tester directement en production
> Un script se teste, se documente et ne contient jamais de secret en clair.
```
