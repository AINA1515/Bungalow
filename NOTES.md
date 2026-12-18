# Notes du binôme

**Binôme :**  ANDRIANTSEHENO Anja Famenontsoa Claudia (A) et  HERIMAHEFASOA Aina Mbolatiana Nasolo (B)
**Groupe / classe :** group A /Prom 18

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | R1-R3-R4| R2|
| 2 | | |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

- `Base` : ouvre la base SQLite du projet et prépare la base en mémoire.
- `Dates` : lit et manipule les dates au format `AAAA-MM-JJ` et calcule les nuits d’un séjour.
- `FunctionBase` : lit dans la base les réservations, les fermetures, les capacités, les prix de base et les séjours terminés des clients.
- `Tarification` : calcule les coefficients saisonniers et week-end, les prix par nuit, les remises et les montants de taxe et d’acompte.
- `Validation` : vérifie les dates, la capacité, les règles de séjour et les conflits de réservation ou de fermeture.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. Deux séjours se chevauchent si `arrivee1 < depart2` et `arrivee2 < depart1`. Les comparaisons sont strictes : si le premier départ est le même jour que la deuxième arrivée, il n’y a pas de nuit commune.
2. Un séjour occupe les nuits de la date d’arrivée incluse jusqu’à la date de départ exclue. Ainsi, une arrivée le jour du départ précédent ne partage aucune nuit avec lui. Exemple : un client quitte le bungalow le matin du 14 janvier et le client suivant arrive l’après-midi du 14 janvier ; le bungalow peut être loué aux deux clients.
3. « Non cumulable » (R10) signifie que plusieurs remises applicables ne s’additionnent pas : dans l’exemple C, la remise longue durée de 10 % est plus forte que la fidélité de 8 %, donc seule la première est retenue. « Non applicable » (R9) signifie qu’aucune remise fidélité ne peut être accordée : dans l’exemple E, la haute saison la désactive.
4. La taxe est de 2 000 Ar par adulte et par nuit, mais seulement pour les sept premières nuits. Dans l’exemple F, il y a deux adultes : `2 000 × 2 × 7 = 28 000 Ar`; les sept nuits suivantes ne sont pas taxées.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
