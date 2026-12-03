---
title: Triggers — exercices corrigés type examen
summary: Huit exercices progressifs sur les triggers dans un contexte d'entreprise (gestion de frais, stock, location, audit), avec corrections commentées.
level: avance
---
## Le contexte

Une entreprise utilise une application de **gestion des notes de frais** et de **réservation de matériel**. Voici le schéma (simplifié) :

```sql
CREATE TABLE service (
  id_service INT AUTO_INCREMENT PRIMARY KEY,
  libelle VARCHAR(50) NOT NULL,
  budget_annuel DECIMAL(10,2) NOT NULL,
  budget_consomme DECIMAL(10,2) NOT NULL DEFAULT 0
);

CREATE TABLE employe (
  id_employe INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(50) NOT NULL,
  prenom VARCHAR(50) NOT NULL,
  login VARCHAR(30) UNIQUE,
  date_embauche DATE NOT NULL,
  salaire DECIMAL(8,2) NOT NULL,
  id_service INT NOT NULL,
  FOREIGN KEY (id_service) REFERENCES service(id_service)
);

CREATE TABLE note_frais (
  id_note INT AUTO_INCREMENT PRIMARY KEY,
  id_employe INT NOT NULL,
  date_frais DATE NOT NULL,
  montant DECIMAL(8,2) NOT NULL,
  etat ENUM('saisie', 'validee', 'refusee', 'remboursee') NOT NULL DEFAULT 'saisie',
  date_etat DATETIME,
  FOREIGN KEY (id_employe) REFERENCES employe(id_employe)
);

CREATE TABLE materiel (
  id_materiel INT AUTO_INCREMENT PRIMARY KEY,
  designation VARCHAR(80) NOT NULL,
  disponible BOOLEAN NOT NULL DEFAULT TRUE
);

CREATE TABLE reservation (
  id_reservation INT AUTO_INCREMENT PRIMARY KEY,
  id_materiel INT NOT NULL,
  id_employe INT NOT NULL,
  date_debut DATE NOT NULL,
  date_fin DATE NOT NULL,
  FOREIGN KEY (id_materiel) REFERENCES materiel(id_materiel),
  FOREIGN KEY (id_employe) REFERENCES employe(id_employe)
);

CREATE TABLE audit_salaire (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_employe INT NOT NULL,
  ancien DECIMAL(8,2),
  nouveau DECIMAL(8,2),
  modifie_par VARCHAR(100),
  modifie_le DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

> **Méthode** : pour chaque exercice, pose-toi trois questions. **Quelle table** déclenche ? **Quel événement** (INSERT, UPDATE, DELETE) ? **BEFORE ou AFTER** (je corrige / refuse → BEFORE ; j'agis ailleurs → AFTER) ?

## Exercice 1 — Générer le login

**Énoncé** : à l'insertion d'un employé, si aucun login n'est fourni, le générer automatiquement : première lettre du prénom + nom, en minuscules (Léa Martin → `lmartin`).

**Correction**

Table `employe`, événement `INSERT`, moment **BEFORE** (on modifie la ligne en cours).

```sql
DELIMITER //
CREATE TRIGGER trg_employe_before_insert
BEFORE INSERT ON employe
FOR EACH ROW
BEGIN
    IF NEW.login IS NULL OR NEW.login = '' THEN
        SET NEW.login = LOWER(CONCAT(LEFT(NEW.prenom, 1), REPLACE(NEW.nom, ' ', '')));
    END IF;
END //
DELIMITER ;
```

> **Piège** : un trigger AFTER ne pourrait pas faire `SET NEW.login` (erreur « Updating of NEW row is not allowed in after trigger »), et un `UPDATE employe` dans un trigger sur `employe` est interdit.

## Exercice 2 — Date d'embauche cohérente

**Énoncé** : refuser l'insertion ou la modification d'un employé dont la date d'embauche est dans le futur.

**Correction**

Deux triggers sont nécessaires (un pour INSERT, un pour UPDATE). Une contrainte `CHECK (date_embauche <= CURDATE())` est **impossible** car `CHECK` n'accepte pas les fonctions non déterministes.

```sql
DELIMITER //
CREATE TRIGGER trg_employe_before_insert_date
BEFORE INSERT ON employe
FOR EACH ROW
BEGIN
    IF NEW.date_embauche > CURDATE() THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Date d''embauche dans le futur';
    END IF;
END //

CREATE TRIGGER trg_employe_before_update
BEFORE UPDATE ON employe
FOR EACH ROW
BEGIN
    IF NEW.date_embauche > CURDATE() THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Date d''embauche dans le futur';
    END IF;
END //
DELIMITER ;
```

Remarques : dans une chaîne SQL, l'apostrophe se double (`d''embauche`). Comme `trg_employe_before_insert` existe déjà (exercice 1), MySQL accepte un second trigger BEFORE INSERT ; on peut aussi tout regrouper dans un seul trigger.

## Exercice 3 — Interdire la baisse de salaire

**Énoncé** : un salaire ne peut jamais diminuer.

**Correction**

```sql
DELIMITER //
DROP TRIGGER IF EXISTS trg_employe_before_update //
CREATE TRIGGER trg_employe_before_update
BEFORE UPDATE ON employe
FOR EACH ROW
BEGIN
    IF NEW.date_embauche > CURDATE() THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Date d''embauche dans le futur';
    END IF;
    IF NEW.salaire < OLD.salaire THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Un salaire ne peut pas diminuer';
    END IF;
END //
DELIMITER ;
```

On a **recréé** le trigger de l'exercice 2 en y ajoutant la règle : il n'y a pas de `ALTER TRIGGER`.

## Exercice 4 — Auditer les salaires

**Énoncé** : toute modification de salaire doit être enregistrée dans `audit_salaire` avec l'utilisateur MySQL qui l'a faite.

**Correction**

Table `employe`, `UPDATE`, **AFTER** (on écrit dans une autre table, une fois la modification réussie).

```sql
DELIMITER //
CREATE TRIGGER trg_employe_after_update
AFTER UPDATE ON employe
FOR EACH ROW
BEGIN
    IF NEW.salaire <> OLD.salaire THEN
        INSERT INTO audit_salaire (id_employe, ancien, nouveau, modifie_par)
        VALUES (NEW.id_employe, OLD.salaire, NEW.salaire, CURRENT_USER());
    END IF;
END //
DELIMITER ;
```

Question bonus : pourquoi pas BEFORE ? Si un autre trigger BEFORE refusait ensuite la modification, on aurait une ligne d'audit… sauf que l'instruction est annulée en entier (transaction InnoDB), audit compris. AFTER reste plus logique et plus lisible : on n'audite que ce qui a réellement été fait.

## Exercice 5 — Plafond des notes de frais

**Énoncé** : une note de frais ne peut pas dépasser 500 €, et sa date ne peut pas être antérieure de plus de 3 mois.

**Correction**

```sql
DELIMITER //
CREATE TRIGGER trg_note_before_insert
BEFORE INSERT ON note_frais
FOR EACH ROW
BEGIN
    IF NEW.montant <= 0 OR NEW.montant > 500 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Montant de la note invalide (0 à 500 €)';
    END IF;
    IF NEW.date_frais < CURDATE() - INTERVAL 3 MONTH THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Frais de plus de 3 mois : non remboursables';
    END IF;
    SET NEW.etat = 'saisie';
    SET NEW.date_etat = NOW();
END //
DELIMITER ;
```

## Exercice 6 — Cycle de vie et budget du service

**Énoncé** :

1. Les changements d'état autorisés sont : saisie → validee ou refusee ; validee → remboursee. Tout autre changement est refusé.
2. La date de changement d'état est mise à jour automatiquement.
3. Quand une note passe à « validee », son montant s'ajoute au budget consommé du service de l'employé. Si le budget annuel est dépassé, la validation est refusée.

**Correction**

Le contrôle et la mise à jour de `date_etat` se font en **BEFORE UPDATE** ; la mise à jour du budget concerne une **autre table** (`service`), mais on doit **refuser** si le budget est dépassé : on fait donc la vérification en BEFORE, et la mise à jour en AFTER.

```sql
DELIMITER //
CREATE TRIGGER trg_note_before_update
BEFORE UPDATE ON note_frais
FOR EACH ROW
BEGIN
    DECLARE v_reste DECIMAL(10,2);

    IF NEW.etat <> OLD.etat THEN
        IF NOT (
            (OLD.etat = 'saisie'  AND NEW.etat IN ('validee', 'refusee')) OR
            (OLD.etat = 'validee' AND NEW.etat = 'remboursee')
        ) THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Changement d''état interdit';
        END IF;

        SET NEW.date_etat = NOW();

        IF NEW.etat = 'validee' THEN
            SELECT s.budget_annuel - s.budget_consomme INTO v_reste
            FROM service s JOIN employe e ON e.id_service = s.id_service
            WHERE e.id_employe = NEW.id_employe;

            IF NEW.montant > v_reste THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Budget du service dépassé';
            END IF;
        END IF;
    END IF;
END //

CREATE TRIGGER trg_note_after_update
AFTER UPDATE ON note_frais
FOR EACH ROW
BEGIN
    IF NEW.etat = 'validee' AND OLD.etat <> 'validee' THEN
        UPDATE service s
        JOIN employe e ON e.id_service = s.id_service
        SET s.budget_consomme = s.budget_consomme + NEW.montant
        WHERE e.id_employe = NEW.id_employe;
    END IF;
END //
DELIMITER ;
```

Test :

```sql
INSERT INTO service (libelle, budget_annuel) VALUES ('Informatique', 1000);
INSERT INTO employe (nom, prenom, date_embauche, salaire, id_service)
VALUES ('Martin', 'Léa', '2024-09-01', 2200, 1);
INSERT INTO note_frais (id_employe, date_frais, montant) VALUES (1, CURDATE(), 450);

UPDATE note_frais SET etat = 'remboursee' WHERE id_note = 1;  -- refusé : saisie → remboursee
UPDATE note_frais SET etat = 'validee' WHERE id_note = 1;     -- OK
SELECT budget_consomme FROM service WHERE id_service = 1;      -- 450.00
```

## Exercice 7 — Réservations qui se chevauchent

**Énoncé** : un matériel ne peut pas être réservé deux fois sur des périodes qui se chevauchent, et la date de fin doit être postérieure ou égale à la date de début.

**Correction**

Deux périodes [d1, f1] et [d2, f2] se chevauchent si **d1 ≤ f2 ET d2 ≤ f1**.

```sql
DELIMITER //
CREATE TRIGGER trg_reservation_before_insert
BEFORE INSERT ON reservation
FOR EACH ROW
BEGIN
    IF NEW.date_fin < NEW.date_debut THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La date de fin précède la date de début';
    END IF;

    IF EXISTS (
        SELECT 1 FROM reservation r
        WHERE r.id_materiel = NEW.id_materiel
          AND r.date_debut <= NEW.date_fin
          AND NEW.date_debut <= r.date_fin
    ) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Matériel déjà réservé sur cette période';
    END IF;
END //
DELIMITER ;
```

Remarque : **lire** la table sur laquelle le trigger est posé (`SELECT … FROM reservation`) est autorisé ; c'est la **modifier** (`INSERT/UPDATE/DELETE reservation`) qui est interdit. Pour l'`UPDATE`, il faudrait le même trigger en excluant la réservation elle-même (`AND r.id_reservation <> NEW.id_reservation`).

## Exercice 8 — Suppression d'un employé

**Énoncé** : on veut pouvoir supprimer un employé. Ses réservations futures doivent être supprimées automatiquement, mais s'il a des notes de frais non remboursées, la suppression est refusée.

**Correction**

```sql
DELIMITER //
CREATE TRIGGER trg_employe_before_delete
BEFORE DELETE ON employe
FOR EACH ROW
BEGIN
    IF EXISTS (SELECT 1 FROM note_frais
               WHERE id_employe = OLD.id_employe AND etat <> 'remboursee') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Notes de frais en cours : suppression impossible';
    END IF;

    DELETE FROM reservation WHERE id_employe = OLD.id_employe;
END //
DELIMITER ;
```

Pourquoi **BEFORE** ? Parce que la clé étrangère de `reservation` (et de `note_frais`) bloquerait la suppression de l'employé : il faut supprimer les réservations **avant**. Il reste les notes remboursées : il faudrait aussi les supprimer ou les archiver dans ce trigger, sinon la clé étrangère de `note_frais` refusera la suppression.

> **À retenir** : c'est aussi la solution au problème du cours précédent. Les `ON DELETE CASCADE` ne déclenchent pas les triggers des tables enfants ; un trigger `BEFORE DELETE` sur la table parent qui supprime lui-même les enfants **déclenche**, lui, leurs triggers DELETE.

## Questions de cours (avec réponses)

1. **Différence entre un trigger et une procédure stockée ?** La procédure est appelée explicitement (`CALL`) ; le trigger est déclenché automatiquement par un événement sur une table et ne prend pas de paramètres.
2. **Peut-on modifier NEW dans un trigger AFTER ?** Non, uniquement en BEFORE.
3. **Que contient OLD dans un trigger INSERT ?** Rien : OLD n'existe pas pour un INSERT.
4. **Comment empêcher une opération dans un trigger ?** Avec `SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = '…'`.
5. **Un UPDATE modifiant 10 lignes déclenche combien de fois un trigger FOR EACH ROW ?** 10 fois.
6. **Pourquoi ne pas tout vérifier en PHP ?** Parce qu'une autre application, un script ou un administrateur pourrait modifier la base sans passer par le code PHP : le trigger garantit la règle **dans tous les cas**.

## QCM

```qcm
? Pour générer automatiquement un login à l'insertion d'un employé, quel trigger utiliser ?
+ BEFORE INSERT ON employe, avec SET NEW.login = …
- AFTER INSERT ON employe, avec UPDATE employe
- BEFORE DELETE ON employe
- AFTER UPDATE ON service
> Un UPDATE de la même table dans son propre trigger est interdit (erreur 1442).

? Pour enregistrer chaque changement de salaire dans une table d'audit, quel moment choisir ?
- BEFORE INSERT
+ AFTER UPDATE
- BEFORE DELETE
- AFTER INSERT
> On trace la modification une fois qu'elle a réellement eu lieu.

? Deux périodes [d1, f1] et [d2, f2] se chevauchent si…
- d1 = d2
+ d1 ≤ f2 ET d2 ≤ f1
- f1 < d2
- d1 > f2 OU d2 > f1
> La dernière proposition est justement la condition de NON-chevauchement.

? Un trigger sur la table reservation peut-il faire un SELECT sur reservation ?
+ Oui, lire la table est autorisé
- Non, c'est toujours interdit
- Seulement en AFTER
- Seulement si la table est vide
> C'est la modifier (INSERT/UPDATE/DELETE) qui est interdit.

? Comment écrire une apostrophe dans un message SIGNAL ?
- Avec \'
+ En la doublant : 'Date d''embauche'
- Avec des guillemets doubles obligatoirement
- C'est impossible
> Dans une chaîne SQL, deux apostrophes consécutives représentent une apostrophe.
```
