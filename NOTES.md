# Notes du binôme

**Binôme :**  ANDRIANTSEHENO Anja Famenontsoa Claudia (A) et  HERIMAHEFASOA Aina Mbolatiana Nasolo (B)
**Groupe / classe :** group A /Prom 18

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | R1-R3-R4| R2|
| 2 | R5-R6-R7| R8-R9-R10-R11-R12 |
| 3 | R13-R14| R15|

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

- `Base` : ouvre la base SQLite du projet et prépare la base en mémoire.
- `Dates` : lit et manipule les dates au format `AAAA-MM-JJ` et calcule les nuits d’un séjour.
- `FunctionBase` : lit les données utiles en base et enregistre une réservation après vérification des conflits dans une transaction verrouillée.
- `Annulation` : vérifie et traite une annulation, puis enregistre le statut annulé et les montants correspondants sans supprimer la réservation.
- `Tarification` : calcule les coefficients saisonniers et week-end, les prix par nuit, les remises et les montants de taxe et d’acompte.
- `Validation` : vérifie les dates, la capacité, les règles de séjour et les conflits de réservation ou de fermeture.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Date impossible `2027-02-30` | Refuser la demande avec le message de date invalide | `curl` en POST sur `/devis` |
| 2 | R2 | Nouvelle arrivée le jour du départ de la réservation précédente | Accepter : le départ est exclu de la période occupée | Jeu d’essai de disponibilité de niveau 1 |
| 3 | R3 | 2 adultes et 5 enfants pour un bungalow de 4 places | Refuser : `2 + plafond(5/2) = 5` places nécessaires | `curl` sur `/devis` |
| 4 | R7 | Séjour de 3 nuits du 24 au 27 décembre | Refuser : 5 nuits minimum sont exigées | `curl` sur `/devis` |
| 5 | R13-R14 | Annulation 13 jours avant une arrivée le 14 juillet, puis le 15 juillet | Appliquer 30 % hors haute saison et 70 % si la nuit d’arrivée est en haute saison | Vérification des seuils avec `php -r` |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 jours ou plus | 0 % | 0 % à partir de 28 jours |
| 7 à 13 jours | 30 % | 30 % de 14 à 27 jours |
| 2 à 6 jours | 70 % | 70 % de 4 à 13 jours |
| 0 ou 1 jour, ou arrivée dépassée | 100 % | 100 % de 0 à 3 jours, ou arrivée dépassée |

## Réponses aux questions

1. Deux séjours se chevauchent si `arrivee1 < depart2` et `arrivee2 < depart1`. Les comparaisons sont strictes : si le premier départ est le même jour que la deuxième arrivée, il n’y a pas de nuit commune.
2. Un séjour occupe les nuits de la date d’arrivée incluse jusqu’à la date de départ exclue. Ainsi, une arrivée le jour du départ précédent ne partage aucune nuit avec lui. Exemple : un client quitte le bungalow le matin du 14 janvier et le client suivant arrive l’après-midi du 14 janvier ; le bungalow peut être loué aux deux clients.
3. « Non cumulable » (R10) signifie que plusieurs remises applicables ne s’additionnent pas : dans l’exemple C, la remise longue durée de 10 % est plus forte que la fidélité de 8 %, donc seule la première est retenue. « Non applicable » (R9) signifie qu’aucune remise fidélité ne peut être accordée : dans l’exemple E, la haute saison la désactive.
4. La taxe est de 2 000 Ar par adulte et par nuit, mais seulement pour les sept premières nuits. Dans l’exemple F, il y a deux adultes : `2 000 × 2 × 7 = 28 000 Ar`; les sept nuits suivantes ne sont pas taxées.
5. Le 14 juillet, l’arrivée est en saison moyenne : les seuils normaux s’appliquent et 13 jours avant l’arrivée correspondent à 30 %. Le 15 juillet, l’arrivée est en haute saison : les seuils sont doublés. À 13 jours, on est dans la tranche de 4 à 13 jours du barème doublé, donc la pénalité est de 70 %. Seule la saison de la nuit d’arrivée détermine ce barème.
6. Un `DELETE` effacerait la trace de la réservation. La gérante perdrait notamment l’identité et les coordonnées du client, ainsi que l’historique financier (montant net, taxe et somme versée). Le statut d’annulation conserve cette trace pour le suivi.
7. Sans verrou : le client A vérifie la disponibilité → A voit le bungalow libre → le client B vérifie aussi avant l’insertion de A → B voit également le bungalow libre → A insère → B insère : double réservation. Avec `BEGIN IMMEDIATE`, A prend le verrou d’écriture avant son contrôle. B doit attendre la fin de cette transaction. Après le `COMMIT` de A, B reprend son contrôle, voit la réservation de A et est refusé. Si A échoue, son `ROLLBACK` libère le verrou sans enregistrer de réservation.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
