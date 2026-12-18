# Journal de bord individuel

**Nom et prénom :** ANDRIANTSEHENO Anja Famenontsoa Claudia
**Numéro étudiant :** ETU4370
**Binôme avec :**  HERIMAHEFASOA Aina Mbolatiana Nasolo (ETU3893)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 11h50 | 1 | Validation des dates (R1) | `11bead8` | `2027-02-30` : refus date invalide | Vérifié avec un POST `/devis` |
| 2 | 18/12 11h55 | 1 | Route de devis pour la validation R1 | `c6018cf` | `curl` avec `2027-02-30` : refus affiché | Affichage du refus dans la page |
| 3 | 18/12 12h14 | 1 | Fonction de validation de capacité (R3) | `03c5022` | Non exécuté | Fonction prête à être appelée par la route |
| 4 | 18/12 12h19 | 1 | Route et lecture de capacité pour R3 | `988139e` |  Vanille 2 adultes/4 enfants accepté ; 2 adultes/5 enfants refusé | Cas prévus, résultat à confirmer avec `curl` |
| 5 | 18/12 12h43 | 1 | Fonction de validation R4 et déplacement de `capaciteDuBungalow()` | `75f911e` | Non exécuté | Fonction R4 prête ; méthode déplacée dans `FunctionAcc.php` |
| 6 | 18/12 12h58 | 1 | Branchement de la validation R4 dans `/devis` | `fdeb57f` | `curl` : Ylang, 31 nuits, 0 adulte/5 enfants → refus durée, adulte et capacité (3 places nécessaires pour 2) | Vérifié avec la commande `curl` |
| 7 | 18/12 14h11 | 2 | Coefficient saisonnier par nuit (R5) | `470579c` | Non exécuté | Méthode `Tarification::coefficientSaison()` renvoie 100, 120 ou 150 |
| 8 | 18/12 14h17 | 2 | Coefficient saisonnier pour chaque nuit du séjour (R5) | `e3813ee` | Non exécuté | Méthode `Tarification::coefficientsParNuit()` utilise `Dates::nuits()` |
| 9 | 18/12 14h24 | 2 | Affichage des coefficients R5 dans `/devis` | `36e1a37` | `curl` du 14 au 16 juillet : libellés des nuits visibles, pourcentages non capturés | Résultat partiel ; relancer avec `grep -A1` |
| 10 | 18/12 14h38 | 2 | Coefficient week-end (R6) | `20eeed6` | Non exécuté | Retourne 120 le vendredi/samedi et 100 les autres nuits |
| 11 | 18/12 14h43 | 2 | Fonction de lecture du prix de base du bungalow (R6) | `f9063e1` | Non exécuté | Lecture de `prix_base` avec une requête préparée |
| 12 | 18/12 14h50 | 2 | Calcul et affichage du prix de chaque nuit (R6) | `2d103f9` | `curl` Ylang du 14 au 19 juillet : 144 000, 180 000, 216 000, 216 000 et 180 000 Ar ; `php -r` : 1,5 Ar arrondi à 2 Ar | Saison, vendredi/samedi et arrondi demi-supérieur vérifiés |
| 13 | 18/12 15h00 | 2 | Fonction de calcul du séjour minimal (R7) | `5a82291` | Non exécuté | Renvoie 5 nuits pour Noël, sinon 3 en haute saison, sinon 1 |
| 14 | 18/12 15h09 | 2 | Intégration du minimum de séjour R7 dans `/devis` | `642dddf` | `curl` : Vanille, 24–27 décembre 2027 (3 nuits) → refus, 5 nuits minimum | Vérifié avec la commande `curl` |
| 15 | 18/12 15h48 | 3 | Fonction de choix du taux de pénalité R13 selon le délai et la haute saison à l'arrivée | `a480318` | `php -r` : vérification des seuils normaux et haute saison, y compris arrivée dépassée | Seuils R13/R14 vérifiés |
| 16 | 18/12 15h52 | 3 | Calcul de la pénalité, du remboursement et du reste dû (R13) | `873115b` | `php -r` : pénalité 70 000 Ar, remboursement 0, reste dû 20 000 Ar ; cas 30 % ; 1,5 Ar arrondi à 2 Ar | Formules et arrondi demi-supérieur vérifiés |
| 17 | 18/12 16h02 | 3 | Route d’annulation avec calcul R13/R14 et suppression logique | `6a1f52a` | Méthodes de calcul vérifiées avec `php -r` ; route non testée sur la base | Vérifie existence, statut et date, puis enregistre l’annulation logique |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `c9c4dc5` | À transmettre à Aina : `/devis` appelle `Dates::chevauchement()` et `Dates::fermetureDisponible()`, qui n'existent plus dans `Dates.php`; ces méthodes sont dans `Validation.php`. Le contrôle charge aussi les réservations et les filtre en PHP, alors que l'énoncé demande une requête SQL paramétrée qui compte les conflits. | Regroupement des contrôles des deux membres dans `Validation.php` et intégration dans la route `/devis` (`56aab66`). |
| 2 | `d616436` | À transmettre à Aina : `Tarification::$base = 180000` est déclarée mais n'est pas utilisée ; le devis récupère le prix de base depuis la base de données. Supprimer cette propriété ou clarifier son rôle pour éviter deux sources de prix. | À compléter après retour |
| 3 | `81d8a65` | À transmettre à Aina : la vérification des conflits et l'insertion sont bien protégées par `BEGIN IMMEDIATE`, avec `COMMIT` ou `ROLLBACK`. En revanche, `/reserver` reprend `net`, `taxe` et `acompte` depuis les données POST sans recalculer le devis côté serveur, contrairement à la consigne du niveau 3. Recalculer ces montants avant l'enregistrement pour éviter qu'une modification du formulaire change le prix. | À compléter après correction |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `9f10634` |
| 2 | `niveau-2` | `2ee15ce` |
| 3 | `niveau-3` | `66168c6`|
