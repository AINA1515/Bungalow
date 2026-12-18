# Journal de bord individuel

**Nom et prénom :** HERIMAHEFASOA Aina Mbolatiana Nasolo
**Numéro étudiant :** ETU3893
**Binôme avec :** ANDRIANTSEHENO Anja Famentsoa Claudia (ETU4370)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.
 
## Journal

| N° | Date et heure | Niveau / R | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 12h42 | 1 / R2 | Ajout du contrôle de chevauchement et de la première lecture des réservations | `8aa24ab` | Départ et nouvelle arrivée le même jour | Bornes arrivée incluse / départ exclu |
| 2 | 18/12 12h54 | 1 / R2 | Ajout de la lecture des fermetures et du contrôle de disponibilité | `3c17569` | Fermeture Vanille du 01/03 au 08/03/2027 | Une arrivée le 08/03 reste possible |
| 3 | 18/12 13h00 | 1 / R2 | Appel des contrôles dans la route `/devis` | `b41b537` | Baobab et Vanille avec périodes réservées ou fermées | Filtrage par bungalow ajouté |
| 4 | 18/12 14h33 | 2 / R8 | Calcul de la remise longue durée | `b3f4085` | 7 nuits : 10 %, 14 nuits : 15 % | La remise est appliquée au prix de test |
| 5 | 18/12 14h44 | 2 / R9 | Calcul de la remise fidélité | `2de06b2` | Client avec 2 ou 5 séjours terminés | La haute saison désactive la remise fidélité |
| 6 | 18/12 14h53 | 2 / R11 | Ajout de la taxe de séjour pour les adultes | `04bec05` | Taxe sur les 7 premières nuits | Les enfants sont exonérés |
| 7 | 18/12 15h15 | 2 / R12 | Calcul de l'acompte, du sous-total, du net et du total dans `/devis` | `43ac0b5` | Acompte de 30 %, arrondi au millier, et net entier à moins de 7 jours | L'acompte ne dépasse pas le net ; la taxe est ajoutée au total |
| 8 | 18/12 15h35 | 2 / R5-R12 | Regroupement de la tarification et des remises dans `Tarification.php` après fusion des deux projets | `e412f29` | Vérification de la route `/devis` après fusion | Suppression des doublons et correction des imports |
| 9 | 18/12 16h01 | 3 / R15 | Ajout de l'enregistrement sécurisé d'une réservation dans une transaction `BEGIN IMMEDIATE` | `81d8a65` | Vérification du chevauchement avant insertion et réservation confirmée | Contrôle, insertion, `COMMIT` et `ROLLBACK` regroupés dans `FunctionBase` |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `7f3cc26` | Relecture des validations du niveau 1 et vérification des jeux d'essai (dates, durée, adultes et capacité). | Regroupement des contrôles des deux membres dans `Validation.php` et intégration dans la route `/devis` (`56aab66`). |
| 2 | `642dddf` | Relecture de l'intégration de la durée minimale et des calculs de tarification du niveau 2 ; vérification de la cohérence avec les remises, la taxe et l'acompte. | Regroupement des deux projets et résolution des différences de tarification dans `index.php` et `Tarification.php` (`e412f29`). |
| 3 | `063b654` | Relecture de l'annulation du niveau 3 : pénalité selon le délai, haute saison et remboursement. | Intégration de l'annulation du binôme dans la branche `dev` après ajustement de R13 (`df5f46d`). |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` |9f10634|
| 2 | `niveau-2` |96265d8|
| 3 | `niveau-3` |66168c6|
