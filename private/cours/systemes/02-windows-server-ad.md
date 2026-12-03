---
title: Windows Server et Active Directory
summary: Rôles de Windows Server, Active Directory (domaine, contrôleur, OU, utilisateurs, groupes), stratégies de groupe (GPO), partages et droits NTFS, administration en PowerShell.
level: intermediaire
---
## Windows Server et ses rôles

Windows Server fournit des **rôles** que l'on installe selon les besoins : AD DS (annuaire), DNS, DHCP, serveur de fichiers, IIS (web), WSUS (mises à jour), Hyper-V (virtualisation), services de certificats (AD CS), bureau à distance (RDS).

Administration : **Gestionnaire de serveur**, consoles MMC (`dsa.msc`, `gpmc.msc`, `dnsmgmt.msc`), **Windows Admin Center** et surtout **PowerShell**.

## Active Directory : les notions

**Active Directory Domain Services** (AD DS) est l'**annuaire** de l'entreprise : il centralise les comptes, les ordinateurs, les groupes et les règles de sécurité.

| Notion | Définition |
|---|---|
| **Domaine** | ensemble d'objets partageant le même annuaire et les mêmes règles (`gsb.local`) |
| **Contrôleur de domaine** (DC) | serveur qui héberge l'annuaire et authentifie les utilisateurs (il en faut **au moins deux** pour la redondance) |
| **Forêt / arbre** | ensemble de domaines liés par des relations d'approbation |
| **Unité d'organisation** (OU) | dossier de l'annuaire pour organiser les objets et leur appliquer des GPO |
| **Groupe** | ensemble de comptes auxquels on donne des droits |
| **GPO** | stratégie de groupe : paramètres appliqués automatiquement aux utilisateurs ou ordinateurs |

AD repose sur le **DNS** (les postes trouvent le DC grâce aux enregistrements SRV), sur **LDAP** (interrogation de l'annuaire, port 389) et sur **Kerberos** (authentification par tickets, port 88).

> **À retenir** : un poste doit avoir le **DC comme serveur DNS** pour pouvoir rejoindre le domaine. C'est l'erreur n°1 en TP.

## Installer un domaine (PowerShell)

```powershell
# Sur le futur contrôleur de domaine, avec une IP fixe
Rename-Computer -NewName "SRV-AD1" -Restart
Install-WindowsFeature AD-Domain-Services -IncludeManagementTools
Install-ADDSForest -DomainName "gsb.local" -DomainNetbiosName "GSB" -InstallDns
# Le serveur redémarre en tant que contrôleur de domaine
```

Joindre un poste au domaine :

```powershell
Add-Computer -DomainName "gsb.local" -Credential GSB\Administrateur -Restart
```

## Organiser l'annuaire

Une organisation classique par **site** puis **service** :

```text
gsb.local
└── GSB
    ├── Utilisateurs
    │   ├── Direction
    │   ├── Comptabilite
    │   └── Informatique
    ├── Ordinateurs
    │   ├── Postes
    │   └── Portables
    ├── Serveurs
    └── Groupes
```

```powershell
New-ADOrganizationalUnit -Name "GSB" -Path "DC=gsb,DC=local"
New-ADOrganizationalUnit -Name "Comptabilite" -Path "OU=Utilisateurs,OU=GSB,DC=gsb,DC=local"

New-ADUser -Name "Léa Martin" -GivenName "Léa" -Surname "Martin" -SamAccountName "lmartin" `
  -UserPrincipalName "lmartin@gsb.local" -Path "OU=Comptabilite,OU=Utilisateurs,OU=GSB,DC=gsb,DC=local" `
  -AccountPassword (Read-Host -AsSecureString "Mot de passe") -ChangePasswordAtLogon $true -Enabled $true

New-ADGroup -Name "GG_Compta" -GroupScope Global -Path "OU=Groupes,OU=GSB,DC=gsb,DC=local"
Add-ADGroupMember -Identity "GG_Compta" -Members "lmartin"

Get-ADUser -Filter * -SearchBase "OU=GSB,DC=gsb,DC=local" | Select-Object Name, SamAccountName
```

### Création en masse depuis un CSV

```powershell
# utilisateurs.csv : Prenom;Nom;Service
Import-Csv .\utilisateurs.csv -Delimiter ";" | ForEach-Object {
    $login = ($_.Prenom.Substring(0,1) + $_.Nom).ToLower()
    New-ADUser -Name "$($_.Prenom) $($_.Nom)" -SamAccountName $login `
      -UserPrincipalName "$login@gsb.local" `
      -Path "OU=$($_.Service),OU=Utilisateurs,OU=GSB,DC=gsb,DC=local" `
      -AccountPassword (ConvertTo-SecureString "Bienvenue-2026!" -AsPlainText -Force) `
      -ChangePasswordAtLogon $true -Enabled $true
}
```

## Les groupes et la méthode AGDLP

| Étendue | Usage |
|---|---|
| **Globale** (GG) | regrouper des utilisateurs d'un même domaine (par service, par fonction) |
| **Locale de domaine** (DL) | porter des **droits** sur une ressource |
| **Universelle** | groupes utilisés dans plusieurs domaines de la forêt |

**AGDLP** : les **A**ccounts (comptes) vont dans des groupes **G**lobaux, qui vont dans des groupes **D**omaine **L**ocal, qui reçoivent les **P**ermissions.

> **Exemple** : `lmartin` ∈ `GG_Compta` ∈ `DL_Partage_Compta_Modification`, et c'est ce dernier groupe qui a le droit « Modification » sur le dossier `D:\Partages\Compta`. Si demain la direction doit aussi y accéder, on ajoute `GG_Direction` au groupe DL, sans toucher aux droits du dossier.

## Les partages et les droits NTFS

Deux niveaux de droits se cumulent sur un dossier partagé :

- **droits de partage** (accès par le réseau) : souvent « Tout le monde : contrôle total » ou « Utilisateurs authentifiés : modifier » ;
- **droits NTFS** (sur le disque) : c'est là qu'on règle finement.

Le droit effectif est le **plus restrictif** des deux. Un **refus explicite** l'emporte sur une autorisation.

```powershell
New-SmbShare -Name "Compta" -Path "D:\Partages\Compta" -ChangeAccess "GSB\DL_Partage_Compta_Modification"
```

## Les stratégies de groupe (GPO)

Une **GPO** applique automatiquement des paramètres aux utilisateurs ou ordinateurs d'une OU. Exemples :

- mapper le lecteur réseau `S:` vers `\\SRV-FIC\Compta` ;
- définir le fond d'écran, la page d'accueil du navigateur ;
- interdire l'accès au panneau de configuration ou aux clés USB ;
- déployer un logiciel, un certificat, des paramètres de pare-feu ;
- verrouiller la session après 10 minutes d'inactivité.

Ordre d'application : **L**ocal → **S**ite → **D**omaine → **O**U (LSDOU) ; la dernière appliquée l'emporte en cas de conflit.

```powershell
gpupdate /force            # sur le poste : appliquer immédiatement
gpresult /r                # voir les GPO appliquées
```

La **stratégie de mot de passe** du domaine (longueur, complexité, verrouillage après N échecs) se règle dans la **Default Domain Policy**.

## QCM

```qcm
? Quel est le rôle d'un contrôleur de domaine ?
- Distribuer les adresses IP
+ Héberger l'annuaire Active Directory et authentifier les utilisateurs
- Servir les pages web de l'intranet
- Sauvegarder les postes clients
> Le DC contient la base AD et valide les connexions (Kerberos). On en installe au moins deux.

? Un poste n'arrive pas à rejoindre le domaine gsb.local. Quelle vérification faire en premier ?
- La version de son navigateur
+ Que son serveur DNS est bien le contrôleur de domaine
- Qu'il a une adresse MAC paire
- Que le DHCP est désactivé
> Le poste localise le domaine grâce aux enregistrements SRV du DNS d'Active Directory.

? Dans la méthode AGDLP, à quel groupe attribue-t-on les permissions sur une ressource ?
- Au groupe global
+ Au groupe de domaine local
- Directement aux comptes utilisateurs
- Au groupe universel uniquement
> Comptes → groupes Globaux → groupes Domaine Local → Permissions.

? Un utilisateur a « Contrôle total » en droits de partage et « Lecture » en NTFS. Quel est son droit effectif par le réseau ?
- Contrôle total
+ Lecture
- Aucun
- Modification
> Le droit effectif est le plus restrictif des deux.

? Quelle commande force l'application immédiate des GPO sur un poste ?
- ipconfig /renew
+ gpupdate /force
- gpresult /r
- Restart-Service gpo
> `gpresult /r` permet ensuite de vérifier quelles GPO ont été appliquées.

? Sur quels protocoles repose Active Directory ?
+ DNS
+ LDAP
+ Kerberos
- FTP
> DNS pour localiser les services, LDAP pour interroger l'annuaire, Kerberos pour l'authentification.
```
